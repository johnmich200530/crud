<?php
require 'config.php';

$stmt = $pdo->prepare("SELECT * FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>