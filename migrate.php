<?php
require_once __DIR__ . '/config/database.php';

use Config\Database;

$pdo = Database::getConnection();

$pdo->exec("
    CREATE TABLE IF NOT EXISTS migrations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(255) NOT NULL,
        executed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );
");

$executed = $pdo->query("SELECT migration FROM migrations")->fetchAll(PDO::FETCH_COLUMN);
$files = glob(__DIR__ . '/migrations/*.sql');
sort($files);

foreach ($files as $file) {
    $filename = basename($file);
    if (!in_array($filename, $executed)) {
        echo "Applying migration: $filename\n";
        $sql = file_get_contents($file);
        try {
            $pdo->exec($sql);
            $pdo->prepare("INSERT INTO migrations (migration) VALUES (?)")->execute([$filename]);
            echo "Done.\n";
        } catch (PDOException $e) {
            die("Error in migration $filename: " . $e->getMessage() . "\n");
        }
    } else {
        echo "Skipping already applied: $filename\n";
    }
}

echo "All migrations completed.\n";