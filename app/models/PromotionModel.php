<?php
class PromotionModel extends Model {
    protected string $table='promotions';
    public function getActive(): array {
        return $this->db->fetchAll("SELECT * FROM promotions WHERE status='active' AND (expires_at IS NULL OR expires_at>=CURDATE()) ORDER BY created_at DESC");
    }
    public function findByCode(string $c): ?array {
        return $this->db->fetchOne("SELECT * FROM promotions WHERE code=? AND status='active' AND (expires_at IS NULL OR expires_at>=CURDATE())",[strtoupper($c)]);
    }
    public function use(int $id): void { $this->db->query("UPDATE promotions SET used_count=used_count+1 WHERE id=?",[$id]); }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT * FROM promotions ORDER BY created_at DESC");
    }

}
