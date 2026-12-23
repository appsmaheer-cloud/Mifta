<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{
    public static function create(string $name, string $email, string $password, string $role = 'learner', string $tier = 'free'): ?int
    {
        $pdo = Database::getConnection();
        
        // Check if email already exists
        if (self::findByEmail($email)) {
            return null;
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password_hash, role, tier)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, strtolower(trim($email)), $passwordHash, $role, $tier]);
        
        return (int)$pdo->lastInsertId();
    }

    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([strtolower(trim($email))]);
        $user = $stmt->fetch();
        
        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $user = $stmt->fetch();
        
        return $user ?: null;
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function updateTier(int $id, string $tier): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE users SET tier = ? WHERE id = ?");
        return $stmt->execute([$tier, $id]);
    }

    public static function getAllUsers(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT id, name, email, role, tier, created_at FROM users ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public static function getInitials(string $name): string
    {
        $words = preg_split('/\s+/', trim($name));
        $initials = '';
        if (!empty($words[0])) {
            $initials .= strtoupper(mb_substr($words[0], 0, 1));
        }
        if (count($words) > 1 && !empty($words[count($words) - 1])) {
            $initials .= strtoupper(mb_substr($words[count($words) - 1], 0, 1));
        }
        return $initials ?: 'LL';
    }

    public static function getCurrentUser(): array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user_id'])) {
            $user = self::findById((int)$_SESSION['user_id']);
            if ($user) {
                $tier = $user['tier'] ?? 'free';
                $role = $user['role'] ?? 'learner';
                
                $permissions = ['learning.view', 'catalog.view', 'progress.view'];
                if ($tier === 'pro' || $role === 'admin') {
                    $permissions[] = 'pro.access';
                    $permissions[] = 'syllabus.download';
                }
                if ($role === 'admin') {
                    $permissions[] = 'admin.manage';
                }

                return [
                    'id' => (int)$user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => ($role === 'admin') ? 'Administrator' : (($tier === 'pro') ? 'PRO Member' : 'Free Member'),
                    'raw_role' => $role,
                    'tier' => $tier,
                    'initials' => self::getInitials($user['name']),
                    'permissions' => $permissions,
                    'is_logged_in' => true,
                ];
            }
        }

        // Guest / Unregistered Visitor
        return [
            'id' => 0,
            'name' => 'Tamu Pengunjung',
            'email' => '',
            'role' => 'Tamu (Belum Masuk)',
            'raw_role' => 'guest',
            'tier' => 'free',
            'initials' => 'TM',
            'permissions' => ['learning.view', 'catalog.view'],
            'is_logged_in' => false,
        ];
    }
}
