<?php
require 'config.php';

if(isset($_POST['add_user'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $password]);

    $user_id = $pdo->lastInsertId();
    echo "User added successfully with ID: " . $user_id;
}