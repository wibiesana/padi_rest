<?php

declare(strict_types=1);

use Wibiesana\Padi\Core\DatabaseManager;

return new class
{
    public function up(): void
    {
        $db = DatabaseManager::connection();
        $driver = DatabaseManager::getDriver();

        $sql = match ($driver) {
            'sqlite' => "CREATE TABLE IF NOT EXISTS password_resets (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at INTEGER NOT NULL,
                created_by INTEGER NULL,
                created_at INTEGER DEFAULT (strftime('%s', 'now')),
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            'pgsql' => "CREATE TABLE IF NOT EXISTS password_resets (
                id SERIAL PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at BIGINT NOT NULL,
                created_by INT NULL,
                created_at BIGINT NULL,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
            )",
            default => "CREATE TABLE IF NOT EXISTS password_resets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(255) NOT NULL,
                expires_at BIGINT NOT NULL,
                created_by INT NULL,
                created_at BIGINT NULL,
                FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
                INDEX idx_email (email),
                INDEX idx_token (token),
                INDEX idx_expires_at (expires_at),
                INDEX idx_created_by (created_by)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
        };

        $db->exec($sql);

        if (in_array($driver, ['sqlite', 'pgsql'], true)) {
            $db->exec("CREATE INDEX IF NOT EXISTS idx_pw_email ON password_resets (email)");
            $db->exec("CREATE INDEX IF NOT EXISTS idx_pw_token ON password_resets (token)");
            $db->exec("CREATE INDEX IF NOT EXISTS idx_pw_expires_at ON password_resets (expires_at)");
            $db->exec("CREATE INDEX IF NOT EXISTS idx_pw_created_by ON password_resets (created_by)");
        }

        echo "✓ Table 'password_resets' created successfully\n";
    }

    public function down(): void
    {
        $db = DatabaseManager::connection();
        $db->exec("DROP TABLE IF EXISTS password_resets");
        echo "✓ Table 'password_resets' dropped successfully\n";
    }
};
