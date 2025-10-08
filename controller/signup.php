<?php
session_start();
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../models/UserModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $ok = createUser($pdo, $username, $email, $password);
    header('Location: login.php?signup=' . ($ok ? 'success' : 'fail'));
    exit;
}

require_once __DIR__ . '/../views/signup.php';
