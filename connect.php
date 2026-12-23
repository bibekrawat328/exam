<?php
// Load $dsn, $user, and $pass from config.php inside the same folder
require __DIR__ . '/config.php';

$options = [
    // Throw exceptions on SQL errors so try/catch can handle them safely
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    // Return rows as associative arrays like $row['field1']
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    // Create the PDO database connection object ($pdo) used by all pages
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Save real technical error to server log; never expose passwords or SQL to users
    error_log($e->getMessage());
    exit('Database connection failed. Please try again.');
}