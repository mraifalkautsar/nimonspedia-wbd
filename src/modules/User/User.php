<?php
namespace Modules\User;

use Core\Database;
use PDO;

class User
{
    public int $user_id;
    public string $email;
    public string $password;
    public string $role;
    public string $name;
    public ?string $address;
    public int $balance;
    public string $created_at;
    public string $updated_at;

    public function __construct(array $data)
    {
        $this->user_id = $data["user_id"];
        $this->email = $data["email"];
        $this->password = $data["password"];
        $this->role = $data["role"];
        $this->name = $data["name"];
        $this->address = $data["address"] ?? null;
        $this->balance = (int) $data["balance"];
        $this->created_at = $data["created_at"];
        $this->updated_at = $data["updated_at"];
    }

    public static function findById(int $userId): ?User
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
        $stmt->execute(["user_id" => $userId]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new self($data);
    }

    public static function findByEmail(string $email): ?User
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(["email" => $email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            return null;
        }

        return new self($data);
    }

    public static function getBalance(int $userId): int
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "SELECT balance FROM users WHERE user_id = :user_id",
        );
        $stmt->execute(["user_id" => $userId]);
        $balance = $stmt->fetchColumn();

        return $balance !== false ? (int) $balance : 0;
    }

    public static function updateBalance(int $userId, int $newBalance): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "UPDATE users SET balance = :balance, updated_at = NOW() WHERE user_id = :user_id",
        );
        return $stmt->execute([
            "balance" => $newBalance,
            "user_id" => $userId,
        ]);
    }

    public static function updateProfile(int $userId, string $name, string $address): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "UPDATE users SET name = :name, address = :address, updated_at = NOW() WHERE user_id = :user_id",
        );
        return $stmt->execute([
            "name" => $name,
            "address" => $address,
            "user_id" => $userId,
        ]);
    }

    public static function create(array $data): ?User
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            'INSERT INTO users (email, password, role, name, address) VALUES (:email, :password, :role, :name, :address) RETURNING *'
        );
        $stmt->execute([
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'name' => $data['name'],
            'address' => $data['address'],
        ]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return null;
        }

        return new self($user);
    }

    public static function updatePassword(int $userId, string $newPassword): bool
    {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare(
            "UPDATE users SET password = :password, updated_at = NOW() WHERE user_id = :user_id"
        );
        return $stmt->execute([
            "password" => $newPassword,
            "user_id" => $userId,
        ]);
    }
}
