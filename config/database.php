<?php
class Database
{
    private string $host;
    private string $database;
    private string $username;
    private string $password;

    public function __construct()
    {
        $this->host = getenv('DB_HOST') ?: '127.0.0.1';
        $this->database = getenv('DB_NAME') ?: 'ticket_management';
        $this->username = getenv('DB_USER') ?: 'root';
        $this->password = getenv('DB_PASS') ?: '';
    }

    public function getConnection(): PDO
    {
        $pdo = new PDO("mysql:host={$this->host};charset=utf8mb4", $this->username, $this->password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$this->database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `{$this->database}`");
        $this->createTables($pdo);
        return $pdo;
    }

    private function createTables(PDO $pdo): void
    {
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(80) NOT NULL UNIQUE,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role ENUM('attendee','organizer','admin') NOT NULL DEFAULT 'attendee',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB");

        $pdo->exec("CREATE TABLE IF NOT EXISTS events (
            event_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            organizer_id INT UNSIGNED NOT NULL,
            title VARCHAR(180) NOT NULL,
            venue VARCHAR(180) NOT NULL,
            event_date DATETIME NOT NULL,
            capacity INT UNSIGNED NOT NULL,
            price DECIMAL(10,2) UNSIGNED NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_events_organizer FOREIGN KEY (organizer_id) REFERENCES users(user_id) ON DELETE CASCADE
        ) ENGINE=InnoDB");

        $pdo->exec("CREATE TABLE IF NOT EXISTS tickets (
            ticket_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            event_id INT UNSIGNED NOT NULL,
            attendee_name VARCHAR(150) NOT NULL,
            attendee_email VARCHAR(150) NOT NULL,
            ticket_code VARCHAR(64) NOT NULL UNIQUE,
            status ENUM('reserved','paid','cancelled','refunded') NOT NULL DEFAULT 'reserved',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_tickets_event FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE
        ) ENGINE=InnoDB");

        $pdo->exec("CREATE TABLE IF NOT EXISTS payments (
            payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            ticket_id INT UNSIGNED NOT NULL,
            amount DECIMAL(10,2) UNSIGNED NOT NULL,
            method VARCHAR(50) NOT NULL,
            paid_at TIMESTAMP NULL DEFAULT NULL,
            payment_status ENUM('pending','successful','failed','refunded') NOT NULL DEFAULT 'pending',
            transaction_reference VARCHAR(100) NOT NULL UNIQUE,
            CONSTRAINT fk_payments_ticket FOREIGN KEY (ticket_id) REFERENCES tickets(ticket_id) ON DELETE CASCADE
        ) ENGINE=InnoDB");

        $adminExists = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
        if (!$adminExists) {
            $stmt = $pdo->prepare("INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?)");
            $stmt->execute(['admin', 'admin@eventhub.local', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        }
    }
}
