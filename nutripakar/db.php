<?php
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = getenv('DB_PORT') ?: '3306';
$db_user = getenv('DB_USER') ?: 'root';
$db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db_name = getenv('DB_NAME') ?: 'db_sistem_pakar';
$ca_path = __DIR__ . '/isrgrootx1.pem';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

if ($db_host !== 'localhost' && $db_host !== '127.0.0.1' && file_exists($ca_path)) {
    $options[PDO::MYSQL_ATTR_SSL_CA] = $ca_path;
}

try {
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}

if (!class_exists('TiDBSessionHandler')) {
    class TiDBSessionHandler implements SessionHandlerInterface {
        private PDO $pdo;

        public function __construct(PDO $pdo) {
            $this->pdo = $pdo;
            $this->pdo->exec("CREATE TABLE IF NOT EXISTS `php_sessions` (
                `id` VARCHAR(128) NOT NULL PRIMARY KEY,
                `data` MEDIUMTEXT NOT NULL,
                `updated_at` INT UNSIGNED NOT NULL
            )");
        }

        public function open(string $path, string $name): bool {
            return true;
        }

        public function close(): bool {
            return true;
        }

        public function read(string $id): string|false {
            $stmt = $this->pdo->prepare("SELECT data FROM php_sessions WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            return $row ? (string) $row['data'] : '';
        }

        public function write(string $id, string $data): bool {
            $stmt = $this->pdo->prepare(
                "INSERT INTO php_sessions (id, data, updated_at) VALUES (:id, :data, :ts)
                 ON DUPLICATE KEY UPDATE data = VALUES(data), updated_at = VALUES(updated_at)"
            );
            return $stmt->execute([
                ':id' => $id,
                ':data' => $data,
                ':ts' => time(),
            ]);
        }

        public function destroy(string $id): bool {
            $stmt = $this->pdo->prepare("DELETE FROM php_sessions WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        }

        public function gc(int $max_lifetime): int|false {
            $stmt = $this->pdo->prepare("DELETE FROM php_sessions WHERE updated_at < :exp");
            $stmt->execute([':exp' => time() - $max_lifetime]);
            return $stmt->rowCount();
        }
    }
}

if (session_status() === PHP_SESSION_NONE) {
    if ($db_host !== 'localhost' && $db_host !== '127.0.0.1') {
        $sessionHandler = new TiDBSessionHandler($pdo);
        session_set_save_handler($sessionHandler, true);
    }
    session_start();
}
