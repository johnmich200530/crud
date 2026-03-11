<?php
require 'config.php';

if(isset($_GET['delete'])){
    $user_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE users_id = ?");
    $stmt->execute([$user_id]);
    header("Location: landing.php");
    exit();
}