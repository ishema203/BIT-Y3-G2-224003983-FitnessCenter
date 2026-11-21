<?php
class Member extends Model
{
    protected static string $table = 'members';
    protected static string $pk = 'member_id';
    public static function search(string $q): array
    {
        $like = '%' . $q . '%';
        $s = db()->prepare('SELECT * FROM members WHERE full_name LIKE ? OR phone LIKE ? OR email LIKE ? ORDER BY member_id DESC LIMIT 50');
        $s->execute([$like, $like, $like]);
        return $s->fetchAll();
    }
}
