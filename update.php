<?php
require 'config.php';

if(isset($_POST['update'])){
    $user_id = $_POST['users_id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, password = ? WHERE users_id = ?");
    $stmt->execute([$username, $email, $password, $user_id]);

    header("Location: landing.php");
    exit();
}