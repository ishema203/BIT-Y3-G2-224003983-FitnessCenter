<?php
class User extends Model
{
    protected static string $table = 'users';
    protected static string $pk = 'user_id';
    public static function findByUsername(string $u): ?array
    {
        $s = db()->prepare('SELECT * FROM users WHERE username = ?');
        $s->execute([$u]);
        return $s->fetch() ?: null;
    }
    public static function usernameTaken(string $u): bool
    {
        return (bool)self::findByUsername($u);
    }
}