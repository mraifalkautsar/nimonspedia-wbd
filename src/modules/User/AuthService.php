<?php
namespace Modules\User;

use PDO;
use PDOException;
use Exception;

class AuthService
{
    private PDO $pdo;
    private string $uploadDir;

    public function __construct(PDO $pdo, string $uploadDir = __DIR__ . '/../../../public/uploads')
    {
        $this->pdo = $pdo;
        $this->uploadDir = rtrim($uploadDir, '/');
        if (!is_dir($this->uploadDir)) {
            @mkdir($this->uploadDir, 0755, true);
        }
    }

    public function findByEmail(string $email): ?array
    {
        $email = mb_strtolower(trim($email));
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if (!$user) {
            return null;
        }
        if (!password_verify($password, $user['password'])) {
            return null;
        }
        // Optional: rehash password if algorithm/options changed
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            try {
                $stmt = $this->pdo->prepare('UPDATE users SET password = :hash WHERE user_id = :id');
                $stmt->execute(['hash' => $newHash, 'id' => $user['user_id']]);
            } catch (PDOException $e) {
                error_log('Password rehash failed: ' . $e->getMessage());
            }
        }
        return $user;
    }

    // Password policy check
    public static function validatePasswordPolicy(string $password): ?string
    {
        if (strlen($password) < 8) {
            return 'Password harus terdiri dari minimal 8 karakter.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            return 'Password harus mengandung setidaknya 1 huruf besar.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            return 'Password harus mengandung setidaknya 1 huruf kecil.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            return 'Password harus mengandung setidaknya 1 angka.';
        }
        if (!preg_match('/[\\W_]/', $password)) {
            return 'Password harus mengandung setidaknya 1 simbol (mis. !@#).';
        }
        return null;
    }

    public function registerBuyer(array $data): array
    {
        $errors = [];
        $name = trim($data['name'] ?? '');
        $email = mb_strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $confirm = $data['confirm_password'] ?? '';
        $address = trim($data['address'] ?? '');

        if ($name === '' || $email === '' || $password === '' || $confirm === '' || $address === '') {
            $errors[] = 'Semua field wajib diisi.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        $pwErr = self::validatePasswordPolicy($password);
        if ($pwErr) {
            $errors[] = $pwErr;
        }
        if ($password !== $confirm) {
            $errors[] = 'Kata sandi dan konfirmasi tidak cocok.';
        }

        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $this->pdo->prepare('INSERT INTO users (email, password, role, name, address) VALUES (:email, :password, :role, :name, :address) RETURNING user_id, email, role, name, address, created_at');
            $stmt->execute([
                'email' => $email,
                'password' => $hash,
                'role' => 'BUYER',
                'name' => $name,
                'address' => $address,
            ]);
            $user = $stmt->fetch();
            return ['success' => true, 'user' => $user];
        } catch (PDOException $e) {
            // Postgres unique_violation
            if ($e->getCode() === '23505') {
                return ['success' => false, 'errors' => ['Email sudah terdaftar.']];
            }
            error_log('registerBuyer DB error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['Terjadi kesalahan pada server. Silakan coba lagi nanti.']];
        }
    }

    public function registerSeller(array $data, ?array $file = null): array
    {
        $errors = [];
        $store_name = trim($data['store_name'] ?? '');
        $store_description = trim($data['store_description'] ?? '');
        $email = mb_strtolower(trim($data['email'] ?? $data['store_email'] ?? ''));
        $password = $data['password'] ?? '';
        $confirm = $data['confirm_password'] ?? '';
        $name = trim($data['name'] ?? $store_name);

        if ($store_name === '' || $store_description === '' || $email === '' || $password === '' || $confirm === '') {
            $errors[] = 'Semua field wajib diisi.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid.';
        }
        $pwErr = self::validatePasswordPolicy($password);
        if ($pwErr) {
            $errors[] = $pwErr;
        }
        if ($password !== $confirm) {
            $errors[] = 'Kata sandi dan konfirmasi tidak cocok.';
        }
        if (mb_strlen($store_name) > 100) {
            $errors[] = 'Nama toko maksimal 100 karakter.';
        }

        if ($errors) {
            return ['success' => false, 'errors' => $errors];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare('INSERT INTO users (email, password, role, name) VALUES (:email, :password, :role, :name) RETURNING user_id, email, role, name, created_at');
            $stmt->execute([
                'email' => $email,
                'password' => $hash,
                'role' => 'SELLER',
                'name' => $name,
            ]);
            $user = $stmt->fetch();
            $userId = $user['user_id'];

            $logoPath = null;
            if ($file && isset($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
                $logoPath = $this->saveUploadedFile($file);
            }

            // sanitize description (allow a few tags)
            $allowed = '<p><br><strong><em><ul><li><ol>';
            $safeDescription = strip_tags($store_description, $allowed);

            $stmt2 = $this->pdo->prepare('INSERT INTO stores (user_id, store_name, store_description, store_logo_path) VALUES (:user_id, :store_name, :store_description, :logo) RETURNING store_id, store_name, store_logo_path');
            $stmt2->execute([
                'user_id' => $userId,
                'store_name' => $store_name,
                'store_description' => $safeDescription,
                'logo' => $logoPath,
            ]);
            $store = $stmt2->fetch();

            $this->pdo->commit();

            return ['success' => true, 'user' => $user, 'store' => $store];
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            if ($e->getCode() === '23505') {
                return ['success' => false, 'errors' => ['Email sudah terdaftar.']];
            }
            error_log('registerSeller DB error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['Terjadi kesalahan pada server. Silakan coba lagi nanti.']];
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log('registerSeller error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['Terjadi kesalahan pada server. Silakan coba lagi nanti.']];
        }
    }

    public function changePassword(int $userId, string $oldPassword, string $newPassword): array
    {
        // fetch current password
        $stmt = $this->pdo->prepare('SELECT password FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $userId]);
        $row = $stmt->fetch();
        if (!$row) {
            return ['success' => false, 'errors' => ['User tidak ditemukan.']];
        }
        if (!password_verify($oldPassword, $row['password'])) {
            return ['success' => false, 'errors' => ['Password lama tidak cocok.']];
        }
        $pwErr = self::validatePasswordPolicy($newPassword);
        if ($pwErr) {
            return ['success' => false, 'errors' => [$pwErr]];
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        try {
            $stmt = $this->pdo->prepare('UPDATE users SET password = :hash WHERE user_id = :id');
            $stmt->execute(['hash' => $hash, 'id' => $userId]);
            return ['success' => true];
        } catch (PDOException $e) {
            error_log('changePassword DB error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['Terjadi kesalahan pada server. Silakan coba lagi nanti.']];
        }
    }

    private function saveUploadedFile(array $file): ?string
    {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }

        $maxSize = 5 * 1024 * 1024; // 5MB
        if (!empty($file['size']) && $file['size'] > $maxSize) {
            throw new Exception('File terlalu besar (max 5MB).');
        }

        // basic image check
        $imgInfo = @getimagesize($file['tmp_name']);
        if ($imgInfo === false) {
            throw new Exception('File bukan gambar yang valid.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'])) {
            throw new Exception('Tipe file tidak diizinkan.');
        }

        $ext = match ($mime) {
            'image/png' => 'png',
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/webp' => 'webp',
            default => 'bin',
        };

        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $path = $this->uploadDir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $path)) {
            throw new Exception('Gagal menyimpan file uploaded.');
        }

        @chmod($path, 0644);

        // return web-accessible path (ensure uploads dir is served at /uploads)
        return '/uploads/' . $filename;
    }
}
