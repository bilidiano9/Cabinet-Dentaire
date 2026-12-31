<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/db.php';

$pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES ('supplier', ?, 'supplier')")
    ->execute([password_hash('test1234', PASSWORD_DEFAULT)]);
echo 'Created';