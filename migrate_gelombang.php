<?php
require_once 'app/config/config.php';
require_once 'app/Core/Database.php';

$db = new Database();
try {
    $db->query("ALTER TABLE pendaftaran ADD COLUMN gelombang INT DEFAULT 1;");
    $db->execute();
    echo "Column 'gelombang' added successfully.\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Column 'gelombang' already exists.\n";
    } else {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
?>
