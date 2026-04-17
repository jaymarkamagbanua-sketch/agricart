<?php
class Model {
    protected Database $db;
    protected string $table='';
    public function __construct() { $this->db=Database::getInstance(); }
    public function find(int $id): ?array { return $this->db->fetchOne("SELECT * FROM {$this->table} WHERE id=?",[$id]); }
    public function all(string $where='', array $p=[], string $order='ORDER BY id DESC'): array {
        $sql="SELECT * FROM {$this->table}";
        if($where) $sql.=" WHERE $where";
        $sql.=" $order";
        return $this->db->fetchAll($sql,$p);
    }
    public function count(string $where='', array $p=[]): int {
        $sql="SELECT COUNT(*) c FROM {$this->table}";
        if($where) $sql.=" WHERE $where";
        return (int)($this->db->fetchOne($sql,$p)['c']??0);
    }
    public function insert(array $d): int {
        $cols=implode(',',array_keys($d)); $ph=implode(',',array_fill(0,count($d),'?'));
        $this->db->query("INSERT INTO {$this->table} ($cols) VALUES ($ph)",array_values($d));
        return (int)$this->db->lastInsertId();
    }
    public function update(int $id, array $d): void {
        $set=implode(',',array_map(fn($k)=>"$k=?",array_keys($d)));
        $this->db->query("UPDATE {$this->table} SET $set WHERE id=?",[...array_values($d),$id]);
    }
    public function delete(int $id): void { $this->db->query("DELETE FROM {$this->table} WHERE id=?",[$id]); }
}
