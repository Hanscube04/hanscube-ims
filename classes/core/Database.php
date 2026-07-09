<?php
/**
 * Database — Singleton PDO wrapper
 * Implements the Singleton design pattern to ensure only one DB connection
 * exists throughout the application lifecycle.
 */
class Database {
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct() {
        require_once APP_ROOT . '/config/database.php';
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Show friendly message; hide credentials from end user
            die('<h3 style="color:red;font-family:sans-serif;">Database connection failed. '
                . 'Check config/database.php settings.</h3>');
        }
    }

    /** Return the single shared instance */
    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /** Get raw PDO connection */
    public function getConnection(): PDO {
        return $this->connection;
    }

    /** Execute a prepared statement and return the PDOStatement */
    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function lastInsertId(): string {
        return $this->connection->lastInsertId();
    }

    public function beginTransaction(): bool { return $this->connection->beginTransaction(); }
    public function commit(): bool           { return $this->connection->commit(); }
    public function rollBack(): bool         { return $this->connection->rollBack(); }

    // Prevent cloning / unserialization (Singleton pattern)
    private function __clone() {}
    public function __wakeup() {}
}
