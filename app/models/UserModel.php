<?php
class UserModel extends Model {
    protected string $table='users';
    public function findByEmail(string $e): ?array { return $this->db->fetchOne("SELECT * FROM users WHERE email=?",[$e]); }
    public function create(array $d): int { $d['password']=password_hash($d['password'],PASSWORD_BCRYPT); return $this->insert($d); }
    public function verifyPassword(string $p, string $h): bool { return password_verify($p,$h); }
    public function getByRole(string $r): array { return $this->all("role=?",[$r]); }
    public function countByRole(string $r): int { return $this->count("role=?",[$r]); }
    public function updatePassword(int $id, string $pw): void { $this->update($id,['password'=>password_hash($pw,PASSWORD_BCRYPT)]); }

    public function getAll(string $where = '', array $params = []): array {
        $sql = "SELECT * FROM users";
        if ($where) $sql .= " WHERE $where";
        $sql .= " ORDER BY created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

}
