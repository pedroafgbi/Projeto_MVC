<?php
namespace App\Models;

class Avatar
{
    public static function all(): array
    {
        return Database::connect()
            ->query('SELECT id_avatar, nome, imagem_url FROM avatares ORDER BY nome')
            ->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare(
            'SELECT id_avatar, nome, imagem_url FROM avatares WHERE id_avatar = ?'
        );
        $stmt->execute([$id]);

        return $stmt->fetch() ?: null;
    }

    public static function create(string $name, string $imageUrl): int
    {
        $stmt = Database::connect()->prepare(
            'INSERT INTO avatares (nome, imagem_url) VALUES (?, ?)'
        );
        $stmt->execute([$name, $imageUrl]);

        return (int) Database::connect()->lastInsertId();
    }

    public static function update(int $id, string $name, string $imageUrl): void
    {
        $stmt = Database::connect()->prepare(
            'UPDATE avatares SET nome = ?, imagem_url = ? WHERE id_avatar = ?'
        );
        $stmt->execute([$name, $imageUrl, $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare(
            'DELETE FROM avatares WHERE id_avatar = ?'
        );
        $stmt->execute([$id]);
    }
}
