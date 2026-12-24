<?php
/**
 * AF Lucky 3 Limited Co. - Admin User Model
 * Handles staff authentication, authorization, and administrative security
 */

require_once __DIR__ . '/db.php';

class AdminUserModel {
    private static $table;

    // Default password hash for 'aflucky3#2026'
    private static function getTable() {
        if (!self::$table) {
            $defaultHash = hash('sha256', 'aflucky3#2026');
            $defaultUsers = [
                [
                    'id' => 'admin-super-01',
                    'username' => 'admin',
                    'password_hash' => $defaultHash,
                    'name' => 'Logistics Operations Lead',
                    'role' => 'Administrator',
                    'email' => 'admin@aflucky3.com',
                    'last_login' => date('c')
                ]
            ];
            self::$table = new JsonTable('admin_users', $defaultUsers);
        }
        return self::$table;
    }

    public static function hashPassword($password) {
        return hash('sha256', $password);
    }

    public static function findByUsername($username) {
        $list = self::getTable()->findAll();
        $target = strtolower(trim($username));
        foreach ($list as $u) {
            if (isset($u['username']) && strtolower($u['username']) === $target) {
                return $u;
            }
        }
        return null;
    }

    public static function authenticate($username, $password) {
        $user = self::findByUsername($username);
        if (!$user) return null;

        $inputHash = self::hashPassword($password);
        if ($inputHash === $user['password_hash']) {
            self::getTable()->update($user['id'], ['last_login' => date('c')]);
            $token = base64_encode("{$user['id']}:{$user['username']}:" . time());
            return [
                'id' => $user['id'],
                'username' => $user['username'],
                'name' => $user['name'],
                'role' => $user['role'],
                'email' => $user['email'],
                'token' => $token
            ];
        }
        return null;
    }

    public static function verifyToken($token) {
        try {
            if (empty($token)) return null;
            $decoded = base64_decode($token);
            $parts = explode(':', $decoded);
            if (count($parts) < 3) return null;

            $id = $parts[0];
            $username = $parts[1];
            $user = self::getTable()->findById($id);

            if ($user && $user['username'] === $username) {
                return [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'name' => $user['name'],
                    'role' => $user['role']
                ];
            }
            return null;
        } catch (Exception $e) {
            return null;
        }
    }
}
