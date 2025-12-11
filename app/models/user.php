<?php

namespace Classes\Models;

use Classes\Models\Database;

class User
{
    public static function getById(int $id): ?array
    {
        return Database::selectOne("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public static function create(string $login, string $passwordHash): int
    {
        return Database::query(
            "INSERT INTO users (login, password) VALUES (?, ?)",
            [$login, $passwordHash]
        );
    }

    public static function getByLogin(string $login): ?array
    {
        return Database::selectOne("SELECT * FROM users WHERE login = ?", [$login]);
    }
}
