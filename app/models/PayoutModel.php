<?php
class PayoutModel extends Model {
    protected string $table='payouts';
    public function getBySeller(int $sid): array { return $this->all("seller_id=?",[$sid]); }
    public function getTotalBySeller(int $sid): float {
        return (float)($this->db->fetchOne("SELECT SUM(amount) t FROM payouts WHERE seller_id=?",[$sid])['t'] ?? 0);
    }
    public function getAll(): array {
        return $this->db->fetchAll("SELECT p.*,u.name seller_name,u.email seller_email FROM payouts p
            JOIN users u ON p.seller_id=u.id ORDER BY p.created_at DESC");
    }
    public function process(int $id, string $status, string $notes=''): void {
        $this->db->query("UPDATE payouts SET status=?,notes=?,processed_at=NOW() WHERE id=?",[$status,$notes,$id]);
    }
}
