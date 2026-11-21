<?php
class Subscription extends Model
{
    protected static string $table = 'subscriptions';
    protected static string $pk = 'subscription_id';
    public static function allWithMember(): array
    {
        return db()->query('SELECT s.*, m.full_name FROM subscriptions s JOIN members m ON m.member_id = s.member_id ORDER BY s.end_date DESC')->fetchAll();
    }
    public static function stats(): array
    {
        $p = db();
        return [
            'members'  => (int)$p->query('SELECT COUNT(*) FROM members')->fetchColumn(),
            'trainers' => (int)$p->query('SELECT COUNT(*) FROM trainers')->fetchColumn(),
            'active'   => (int)$p->query("SELECT COUNT(*) FROM subscriptions WHERE status='active' AND end_date >= CURDATE()")->fetchColumn(),
            'revenue'  => (float)$p->query("SELECT COALESCE(SUM(amount),0) FROM subscriptions WHERE status <> 'cancelled'")->fetchColumn(),
        ];
    }
    public static function expiringSoon(): array
    {
        return db()->query("SELECT s.*, m.full_name FROM subscriptions s JOIN members m ON m.member_id = s.member_id
            WHERE s.status='active' AND s.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 14 DAY) ORDER BY s.end_date")->fetchAll();
    }
}
