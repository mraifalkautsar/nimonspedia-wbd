<?php
namespace Modules\User;

use PDO;
use PDOException;
use Exception;
use Modules\User\User;

class UserService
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

    public function findByEmail(string $email): ?User
    {
        return User::findByEmail($email);
    }

    public function authenticate(string $email, string $password): ?User
    {
        $user = $this->findByEmail($email);
        if (!$user) {
            return null;
        }
        if (!password_verify($password, $user->password)) {
            return null;
        }
        // Optional: rehash password if algorithm/options changed
        if (password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            User::updatePassword($user->user_id, $newHash);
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

        if (empty($name)) $errors['name'] = 'Nama wajib diisi.';
        if (empty($email)) $errors['email'] = 'Email wajib diisi.';
        if (empty($password)) $errors['password'] = 'Password wajib diisi.';
        if (empty($confirm)) $errors['confirm_password'] = 'Konfirmasi password wajib diisi.';
        if (empty($address)) $errors['address'] = 'Alamat wajib diisi.';

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (!empty($password)) {
            $pwErr = self::validatePasswordPolicy($password);
            if ($pwErr) {
                $errors['password'] = $pwErr;
            }
        }
        if ($password !== $confirm) {
            $errors['confirm_password'] = 'Kata sandi dan konfirmasi tidak cocok.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $user = User::create([
                'email' => $email,
                'password' => $hash,
                'role' => 'BUYER',
                'name' => $name,
                'address' => $address,
            ]);
            
            $stmt = $this->pdo->prepare('INSERT INTO push_preferences (user_id) VALUES (?)');
            $stmt->execute([$user->user_id]);
            
            return ['success' => true, 'user' => $user];
        } catch (PDOException $e) {
            if ($e->getCode() === '23505') {
                return ['success' => false, 'errors' => ['email' => 'Email sudah terdaftar.']];
            }
            error_log('registerBuyer DB error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['form' => ['Terjadi kesalahan pada server. Silakan coba lagi nanti.']]];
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

        if (empty($store_name)) $errors['store_name'] = 'Nama toko wajib diisi.';
        if (empty($store_description)) $errors['store_description'] = 'Deskripsi toko wajib diisi.';
        if (empty($email)) $errors['email'] = 'Email wajib diisi.';
        if (empty($password)) $errors['password'] = 'Password wajib diisi.';
        if (empty($confirm)) $errors['confirm_password'] = 'Konfirmasi password wajib diisi.';

        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        }
        if (!empty($password)) {
            $pwErr = self::validatePasswordPolicy($password);
            if ($pwErr) {
                $errors['password'] = $pwErr;
            }
        }
        if ($password !== $confirm) {
            $errors['confirm_password'] = 'Kata sandi dan konfirmasi tidak cocok.';
        }
        if (mb_strlen($store_name) > 100) {
            $errors['store_name'] = 'Nama toko maksimal 100 karakter.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $this->pdo->beginTransaction();

            $user = User::create([
                'email' => $email,
                'password' => $hash,
                'role' => 'SELLER',
                'name' => $name,
                'address' => null, // Address is not required for sellers
            ]);
            
            $stmt = $this->pdo->prepare('INSERT INTO push_preferences (user_id) VALUES (?)');
            $stmt->execute([$user->user_id]);

            $logoPath = null;
            if ($file && isset($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
                $logoPath = $this->saveUploadedFile($file);
            }

            $allowed = '<p><br><strong><em><ul><li><ol>';
            $safeDescription = strip_tags($store_description, $allowed);

            $stmt2 = $this->pdo->prepare('INSERT INTO stores (user_id, store_name, store_description, store_logo_path) VALUES (:user_id, :store_name, :store_description, :logo) RETURNING store_id, store_name, store_logo_path');
            $stmt2->execute([
                'user_id' => $user->user_id,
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
                $errors['email'] = 'Email sudah terdaftar.';
                return ['success' => false, 'errors' => $errors];
            }
            error_log('registerSeller DB error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['form' => ['Terjadi kesalahan pada server. Silakan coba lagi nanti.']]];
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log('registerSeller error: ' . $e->getMessage());
            return ['success' => false, 'errors' => ['logo' => [$e->getMessage()]]];
        }
    }

    public function changePassword(int $userId, string $oldPassword, string $newPassword): array
    {
        $user = User::findById($userId);
        if (!$user) {
            return ['success' => false, 'errors' => ['User tidak ditemukan.']];
        }
        if (!password_verify($oldPassword, $user->password)) {
            return ['success' => false, 'errors' => ['Password lama tidak cocok.']];
        }
        $pwErr = self::validatePasswordPolicy($newPassword);
        if ($pwErr) {
            return ['success' => false, 'errors' => [$pwErr]];
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        try {
            User::updatePassword($userId, $hash);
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
        $path = $this->uploadDir . '//images/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $path)) {
            throw new Exception('Gagal menyimpan file uploaded.');
        }

        @chmod($path, 0644);

        // return web-accessible path (ensure uploads dir is served at /uploads/images)
        return '/uploads/' . $filename;
    }
}
