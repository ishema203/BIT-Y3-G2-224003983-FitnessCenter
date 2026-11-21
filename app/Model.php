<?php
// Tiny base model. Table/column names come from code (never from user input); values are always bound.
abstract class Model
{
    protected static string $table;
    protected static string $pk;
    public static function all(): array
    {
        return db()->query('SELECT * FROM ' . static::$table . ' ORDER BY ' . static::$pk . ' DESC')->fetchAll();
    }
    public static function find(int $id): ?array
    {
        $s = db()->prepare('SELECT * FROM ' . static::$table . ' WHERE ' . static::$pk . ' = ?');
        $s->execute([$id]);
        return $s->fetch() ?: null;
    }
    public static function insert(array $d): int
    {
        $cols = implode(',', array_keys($d));
        $ph = implode(',', array_fill(0, count($d), '?'));
        db()->prepare('INSERT INTO ' . static::$table . " ($cols) VALUES ($ph)")->execute(array_values($d));
        return (int)db()->lastInsertId();
    }
    public static function updateRow(int $id, array $d): void
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($d)));
        db()->prepare('UPDATE ' . static::$table . " SET $set WHERE " . static::$pk . ' = ?')
            ->execute([...array_values($d), $id]);
    }
    public static function delete(int $id): void
    {
        db()->prepare('DELETE FROM ' . static::$table . ' WHERE ' . static::$pk . ' = ?')->execute([$id]);
    }
    public static function emailTaken(string $email, int $exceptId = 0): bool
    {
        $s = db()->prepare('SELECT 1 FROM ' . static::$table . ' WHERE email = ? AND ' . static::$pk . ' <> ?');
        $s->execute([$email, $exceptId]);
        return (bool)$s->fetchColumn();
    }
}
