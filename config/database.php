<?php
class Database {
    private static ?self $instance = null;
    private PDO $pdo;
    private function __construct() {
        $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET;
        $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    public static function getInstance(): self {
        if (!self::$instance) self::$instance = new self();
        return self::$instance;
    }
    public function query(string $sql, array $p=[]): PDOStatement {
        $s = $this->pdo->prepare($sql); $s->execute($p); return $s;
    }
    public function fetchAll(string $sql, array $p=[]): array { return $this->query($sql,$p)->fetchAll(); }
    public function fetchOne(string $sql, array $p=[]): ?array { return $this->query($sql,$p)->fetch()?:null; }
    public function lastInsertId(): string { return $this->pdo->lastInsertId(); }
    public function beginTransaction(): void { $this->pdo->beginTransaction(); }
    public function commit(): void { $this->pdo->commit(); }
    public function rollBack(): void { $this->pdo->rollBack(); }
}
