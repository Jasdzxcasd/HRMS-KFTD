<?php
session_start();
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../models/AuthModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $user = verifyLogin($pdo, $username, $password);
    if ($user) {
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role']
        ];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}

require_once __DIR__ . '/../views/login.php';
