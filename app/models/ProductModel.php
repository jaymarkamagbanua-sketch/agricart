<?php
class ProductModel extends Model {
    protected string $table='products';
    public function getWithDetails(string $where='', array $p=[], int $lim=0, int $off=0): array {
        $sql="SELECT pr.*,c.name category_name,u.name seller_name FROM products pr
              LEFT JOIN categories c ON pr.category_id=c.id
              LEFT JOIN users u ON pr.seller_id=u.id";
        if($where) $sql.=" WHERE $where";
        $sql.=" ORDER BY pr.created_at DESC";
        if($lim) $sql.=" LIMIT $lim OFFSET $off";
        return $this->db->fetchAll($sql,$p);
    }

    public function getAllWithDetails(string $where='', array $p=[], int $lim=0, int $off=0): array {
        return $this->getWithDetails($where, $p, $lim, $off);
    }

    public function getFeatured(int $n=8): array { return $this->getWithDetails("pr.featured=1 AND pr.status='active'",[],$n); }
    public function getBySlug(string $s): ?array {
        return $this->db->fetchOne(
            "SELECT pr.*,c.name category_name,u.name seller_name,u.id sid FROM products pr
             LEFT JOIN categories c ON pr.category_id=c.id LEFT JOIN users u ON pr.seller_id=u.id WHERE pr.slug=?",[$s]);
    }
    public function getByCategory(int $cid, int $lim=0, int $off=0): array {
        return $this->getWithDetails("pr.category_id=? AND pr.status='active'",[$cid],$lim,$off);
    }
    public function getBySeller(int $sid, int $lim=0, int $off=0): array {
        return $this->getWithDetails("pr.seller_id=?",[$sid],$lim,$off);
    }
    public function search(string $q, int $lim=12, int $off=0): array {
        return $this->getWithDetails("pr.status='active' AND (pr.name LIKE ? OR pr.description LIKE ?)",["%$q%","%$q%"],$lim,$off);
    }
    public function getRelated(int $cid, int $excl, int $n=4): array {
        return $this->getWithDetails("pr.category_id=? AND pr.id!=? AND pr.status='active'",[$cid,$excl],$n);
    }
    public function hit(int $id): void { $this->db->query("UPDATE products SET views=views+1 WHERE id=?",[$id]); }

    public function count(string $where = '', array $params = []): int {
        $sql = "SELECT COUNT(*) as cnt FROM products pr
                LEFT JOIN categories c ON pr.category_id=c.id
                LEFT JOIN users u ON pr.seller_id=u.id";
        if ($where) $sql .= " WHERE $where";
        $row = $this->db->fetchOne($sql, $params);
        return (int)($row['cnt'] ?? 0);
    }

}
