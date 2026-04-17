<?php
class WishlistModel extends Model {
    protected string $table='wishlist';
    public function getByBuyer(int $bid): array {
        return $this->db->fetchAll("SELECT w.*,p.name,p.price,p.sale_price,p.image,p.slug
            FROM wishlist w JOIN products p ON w.product_id=p.id WHERE w.buyer_id=? ORDER BY w.created_at DESC",[$bid]);
    }
    public function toggle(int $bid, int $pid): bool {
        if($this->db->fetchOne("SELECT id FROM wishlist WHERE buyer_id=? AND product_id=?",[$bid,$pid])) {
            $this->db->query("DELETE FROM wishlist WHERE buyer_id=? AND product_id=?",[$bid,$pid]); return false;
        }
        $this->db->query("INSERT INTO wishlist (buyer_id,product_id) VALUES (?,?)",[$bid,$pid]); return true;
    }
    public function has(int $bid, int $pid): bool {
        return (bool)$this->db->fetchOne("SELECT id FROM wishlist WHERE buyer_id=? AND product_id=?",[$bid,$pid]);
    }
}
