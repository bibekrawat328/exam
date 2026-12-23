<?php
if (PHP_SAPI === 'cli-server') {
    
    $host = '127.0.0.1;port=3307';
} else {
    
    $host = 'localhost';
}

$db   = 'np03cs4a250271';
$user = 'np03cs4a250271';
$pass = 'J4SjNnNtMjdfK3';

$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";