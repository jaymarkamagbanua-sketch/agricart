<?php
class OrderModel extends Model {
    protected string $table='orders';
    public function createOrder(array $o, array $items): int {
        $this->db->beginTransaction();
        try {
            $oid=$this->insert($o);
            foreach($items as $it) {
                $it['order_id']=$oid;
                $this->db->query("INSERT INTO order_items (order_id,product_id,seller_id,quantity,price,subtotal) VALUES (?,?,?,?,?,?)",
                    [$oid,$it['product_id'],$it['seller_id'],$it['quantity'],$it['price'],$it['subtotal']]);
                $this->db->query("UPDATE products SET stock=stock-? WHERE id=?",[$it['quantity'],$it['product_id']]);
            }
            $this->db->commit(); return $oid;
        } catch(Exception $e) { $this->db->rollBack(); throw $e; }
    }
    public function getDetail(int $id): ?array {
        $o=$this->db->fetchOne("SELECT o.*,u.name buyer_name,u.email buyer_email,u.phone buyer_phone
            FROM orders o LEFT JOIN users u ON o.buyer_id=u.id WHERE o.id=?",[$id]);
        if(!$o) return null;
        $o['items']=$this->db->fetchAll("SELECT oi.*,p.name pname,p.image pimage,p.name product_name,p.image product_image
            FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?",[$id]) ?? [];
        return $o;
    }

    public function getWithDetails(int $id): ?array {
        return $this->getDetail($id);
    }

    public function getByBuyer(int $bid): array {
        return $this->db->fetchAll("SELECT o.*,COUNT(oi.id) item_count FROM orders o
            LEFT JOIN order_items oi ON o.id=oi.order_id WHERE o.buyer_id=? GROUP BY o.id ORDER BY o.created_at DESC",[$bid]);
    }
    public function getBySeller(int $sid): array {
        return $this->db->fetchAll("SELECT DISTINCT o.*,COUNT(oi.id) item_count FROM orders o
            JOIN order_items oi ON o.id=oi.order_id WHERE oi.seller_id=? GROUP BY o.id ORDER BY o.created_at DESC",[$sid]);
    }
    public function getAll(): array {
        return $this->db->fetchAll("SELECT o.*,u.name buyer_name,COUNT(oi.id) item_count FROM orders o
            LEFT JOIN users u ON o.buyer_id=u.id LEFT JOIN order_items oi ON o.id=oi.order_id
            GROUP BY o.id ORDER BY o.created_at DESC");
    }
    public function getRevenue(int $sid): float {
        return (float)($this->db->fetchOne("SELECT SUM(oi.subtotal) t FROM order_items oi
            JOIN orders o ON oi.order_id=o.id WHERE oi.seller_id=? AND o.payment_status='paid'",[$sid])['t']??0);
    }

    public function getSellerRevenue(int $sid): float {
        return $this->getRevenue($sid);
    }

    public function getMonthlySales(int $sid): array {
        return $this->db->fetchAll("SELECT DATE_FORMAT(o.created_at,'%Y-%m') month,SUM(oi.subtotal) total
            FROM order_items oi JOIN orders o ON oi.order_id=o.id
            WHERE oi.seller_id=? AND o.payment_status='paid' GROUP BY month ORDER BY month DESC LIMIT 12",[$sid]);
    }
    public function getTotalRevenue(): float {
        return (float)($this->db->fetchOne("SELECT SUM(total_amount) t FROM orders WHERE payment_status='paid'")['t']??0);
    }
    public function getAdminMonthly(): array {
        return $this->db->fetchAll("SELECT DATE_FORMAT(created_at,'%Y-%m') month,COUNT(*) orders,SUM(total_amount) revenue
            FROM orders WHERE payment_status='paid' GROUP BY month ORDER BY month DESC LIMIT 12");
    }
}
