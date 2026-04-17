<?php
class NotificationModel extends Model {
    protected string $table='notifications';
    public function getForUser(int $uid, int $n=30): array {
        return $this->db->fetchAll("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT $n",[$uid]);
    }
    public function countUnread(int $uid): int { return $this->count("user_id=? AND is_read=0",[$uid]); }
    public function markAllRead(int $uid): void { $this->db->query("UPDATE notifications SET is_read=1 WHERE user_id=?",[$uid]); }
    public function send(int $uid, string $title, string $msg, string $type='system', string $link=''): void {
        $this->insert(['user_id'=>$uid,'title'=>$title,'message'=>$msg,'type'=>$type,'link'=>$link]);
    }
}
