<?php

// Delete this file from the host after test passes 

require_once __DIR__ . '/config/database.php';

try {
    $result = $pdo->query('SELECT DATABASE()')->fetchColumn();

    echo 'Database connection successful!<br>';
    echo 'Connected database: ' . htmlspecialchars($result);
} catch (PDOException $e) {
    echo 'Database test failed.';
}