<?php
// controller/add_employee.php
session_start();
require_once __DIR__ . '/../database/connection.php';
require_once __DIR__ . '/../models/EmployeeModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = addEmployee($pdo, $_POST);
    header('Location: ../views/dashboard.php?added=' . ($ok ? '1' : '0'));
    exit;
}

require_once __DIR__ . '/../views/employees/form.php';
