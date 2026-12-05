<?php
class Model {
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected array  $fillable = [];       // columns allowed to be written
    protected bool   $archivable = false;  // true = table has archived_at
    private static ?PDO $pdo = null;

    protected function db(): PDO {
        if (self::$pdo === null) {
            $c = require __DIR__ . '/../config/database.php';
            self::$pdo = new PDO(
                "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
                $c['user'], $c['pass'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        }
        return self::$pdo;
    }

    protected function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function all()        { return $this->query("SELECT * FROM {$this->table}")->fetchAll(); }
    public function find($id)    { return $this->query("SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?", [$id])->fetch(); }
}