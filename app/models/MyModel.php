<?php

namespace Classes\Models;

use Classes\Models\Database;

class MyModel
{
    public static function getAllArticles(): array
    {
        return Database::select("SELECT * FROM articles ORDER BY id DESC");
    }

    public static function getArticle(int $id): ?array
    {
        return Database::selectOne("SELECT * FROM articles WHERE id = ?", [$id]);
    }

    public static function createArticle(string $title, string $content): bool|int
    {
        return Database::query(
            "INSERT INTO articles (title, content, created_at) VALUES (?, ?, NOW())",
            [$title, $content]
        );
    }

    public static function updateArticle(int $id, string $title, string $content): bool
    {
        return Database::query(
            "UPDATE articles SET title = ?, content = ? WHERE id = ?",
            [$title, $content, $id]
        );
    }

    public static function deleteArticle(int $id): bool
    {
        return Database::query("DELETE FROM articles WHERE id = ?", [$id]);
    }
}
