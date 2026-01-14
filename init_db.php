<?php
$db_file = __DIR__ . '/database/db.sqlite';
$schema_file = __DIR__ . '/database/schema.sql';

try {
    $pdo = new PDO("sqlite:" . $db_file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = file_get_contents($schema_file);
    $pdo->exec($sql);
    
    echo "Database initialized successfully.\n";
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
