<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static string $primaryKey = 'id';

    public static function createUser(string $name, string $email, string $password, string $role = 'user'): int|string
    {
        return self::create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function findByEmail(string $email): ?array
    {
        return self::findBy('email', $email);
    }
}
