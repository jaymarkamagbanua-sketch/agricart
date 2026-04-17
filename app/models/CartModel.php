<?php
class CartModel extends Model {
    protected string $table='cart';
    public function getByBuyer(int $bid): array {
        return $this->db->fetchAll("SELECT c.*,p.name,p.price,p.sale_price,p.image,p.stock,p.unit,p.status,
            u.name seller_name,u.id seller_id FROM cart c
            JOIN products p ON c.product_id=p.id JOIN users u ON p.seller_id=u.id WHERE c.buyer_id=?",[$bid]);
    }
    public function add(int $bid, int $pid, int $qty=1): void {
        $this->db->query("INSERT INTO cart (buyer_id,product_id,quantity) VALUES (?,?,?)
            ON DUPLICATE KEY UPDATE quantity=quantity+?",[$bid,$pid,$qty,$qty]);
    }
    public function updateQty(int $bid, int $pid, int $qty): void {
        $this->db->query("UPDATE cart SET quantity=? WHERE buyer_id=? AND product_id=?",[$qty,$bid,$pid]);
    }
    public function remove(int $bid, int $pid): void {
        $this->db->query("DELETE FROM cart WHERE buyer_id=? AND product_id=?",[$bid,$pid]);
    }
    public function clear(int $bid): void { $this->db->query("DELETE FROM cart WHERE buyer_id=?",[$bid]); }
    public function itemCount(int $bid): int {
        return (int)($this->db->fetchOne("SELECT SUM(quantity) c FROM cart WHERE buyer_id=?",[$bid])['c']??0);
    }
    public function getTotal(int $bid): float {
        $t=0;
        foreach($this->getByBuyer($bid) as $i) $t+=($i['sale_price']??$i['price'])*$i['quantity'];
        return $t;
    }
}
