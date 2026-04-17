<?php
class CategoryModel extends Model {
    protected string $table='categories';
    public function getActive(): array {
        return $this->db->fetchAll(
            "SELECT c.*,COUNT(p.id) product_count FROM categories c
             LEFT JOIN products p ON c.id=p.category_id AND p.status='active'
             WHERE c.status='active' GROUP BY c.id ORDER BY c.name"
        );
    }
    public function findBySlug(string $s): ?array { return $this->db->fetchOne("SELECT * FROM categories WHERE slug=?",[$s]); }

    public function all(string $where = '', array $params = [], string $order = ''): array {
        return $this->db->fetchAll("SELECT * FROM categories ORDER BY name");
    }

}
