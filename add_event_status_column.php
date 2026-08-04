<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

try {
    // Lets the admin lock an event's status (upcoming/ongoing/completed/
    // cancelled) so the date-based auto-updater in index.php and
    // admin/dashboard.php leaves it alone. 0 = still auto-managed.
    $check = $pdo->query("SHOW COLUMNS FROM events LIKE 'manual_status'");
    if ($check->rowCount() == 0) {
        $pdo->exec("ALTER TABLE events ADD COLUMN manual_status TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
        echo "✅ Column 'manual_status' added to 'events' table successfully!";
    } else {
        echo "ℹ️ Column 'manual_status' already exists on 'events' table - nothing to do.";
    }
} catch(PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}