<?php

namespace Classes;

class User
{
    public static function getById(int $id): ?array
    {
        return Database::selectOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function create(string $email, string $passwordHash, string $username): int
    {
        return Database::query(
            "INSERT INTO users (email, password, username) VALUES (?, ?, ?)",
            [$email, $passwordHash, $username]
        );
    }

    public static function getByEmail(string $email): ?array
    {
        return Database::selectOne("SELECT * FROM users WHERE email = ?", [$email]);
    }
}
