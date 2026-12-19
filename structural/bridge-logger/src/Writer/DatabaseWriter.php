<?php 

namespace App\Writer;

use App\Writer\LogWriterInterface;
use PDO;

class DatabaseWriter implements LogWriterInterface {
    private PDO $pdo;

    public function __construct(string $dsn) {
        $this->pdo = new PDO($dsn);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->initTable();
    }

    private function initTable(): void {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS logs (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                message TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    public function write(string $message): void {
        $stmt = $this->pdo->prepare("INSERT INTO logs (message) VALUES (:msg)");
        $stmt->execute(['msg' => $message]);
    }

    public function read(): array {
        // Même contrat que FileWriter : une liste de messages, du plus ancien au plus récent
        $stmt = $this->pdo->query("SELECT message FROM logs ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function clear(): void {
        $this->pdo->exec("DELETE FROM logs");
    }
}
