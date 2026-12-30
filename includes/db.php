<?php
// Connection to MySQL (XAMPP default: user "root", empty password)
$pdo = new PDO(
    'mysql:host=localhost;dbname=cabinet_dentaire;charset=utf8mb4',
    'root',
    ''
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // show errors