<?php
class MessageModel extends Model {
    protected string $table='messages';
    public function getConversation(int $a, int $b): array {
        return $this->db->fetchAll("SELECT m.*,u.name sender_name,u.avatar sender_avatar FROM messages m
            JOIN users u ON m.sender_id=u.id
            WHERE (m.sender_id=? AND m.receiver_id=?) OR (m.sender_id=? AND m.receiver_id=?)
            ORDER BY m.created_at ASC",[$a,$b,$b,$a]);
    }
    public function getContacts(int $uid): array {
        return $this->db->fetchAll("SELECT DISTINCT u.id,u.name,u.avatar,u.role,
            (SELECT message FROM messages WHERE (sender_id=u.id AND receiver_id=?) OR (sender_id=? AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) last_msg,
            (SELECT COUNT(*) FROM messages WHERE sender_id=u.id AND receiver_id=? AND is_read=0) unread
            FROM messages m JOIN users u ON (m.sender_id=u.id OR m.receiver_id=u.id)
            WHERE (m.sender_id=? OR m.receiver_id=?) AND u.id!=?",
            [$uid,$uid,$uid,$uid,$uid,$uid]);
    }
    public function markRead(int $from, int $to): void {
        $this->db->query("UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=?",[$from,$to]);
    }
}
