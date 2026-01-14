<?php
// setup_sqlite.php
// This script creates the SQLite database and migrates data from JSON files.

require_once 'includes/json_db.php';

$db_path = __DIR__ . '/database/db.sqlite';
$schema_path = __DIR__ . '/database/schema.sql';
$json_dir = __DIR__ . '/database/json_data/';

echo "Starting SQLite Setup...\n";

try {
    // 1. Create/Connect to SQLite
    $pdo = new PDO("sqlite:" . $db_path);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected to SQLite.\n";

    // 2. Run Schema
    $schema = file_get_contents($schema_path);
    $pdo->exec($schema);
    echo "Schema applied successfully.\n";

    // 3. Migrate Data from JSON
    $tables = ['users', 'products', 'orders', 'order_items', 'reviews'];
    
    foreach ($tables as $table) {
        $json_file = $json_dir . $table . '.json';
        if (!file_exists($json_file)) {
            echo "Skipping $table (JSON not found).\n";
            continue;
        }

        $data = json_decode(file_get_contents($json_file), true);
        if (!$data) {
            echo "Skipping $table (JSON empty).\n";
            continue;
        }

        echo "Migrating $table (" . count($data) . " rows)...\n";

        // Clear existing data in the table (except users if we already inserted admin)
        if ($table !== 'users') {
            $pdo->exec("DELETE FROM $table");
        } else {
            // For users, we might want to keep the admin from schema or overwrite
            $pdo->exec("DELETE FROM $table");
        }

        if (count($data) > 0) {
            $firstRow = $data[0];
            $columns = array_keys($firstRow);
            $cols = implode(', ', $columns);
            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            
            $sql = "INSERT INTO $table ($cols) VALUES ($placeholders)";
            $stmt = $pdo->prepare($sql);

            foreach ($data as $row) {
                $values = [];
                foreach ($row as $val) {
                    $values[] = is_array($val) ? json_encode($val) : $val;
                }
                $stmt->execute($values);
            }
        }
    }

    echo "Migration complete! Your website is now ready for SQLite-capable hosting.\n";
    echo "Check 'includes/db.php' to ensure it points to the correct path.\n";

} catch (Exception $e) {
    die("Error during setup: " . $e->getMessage());
}
