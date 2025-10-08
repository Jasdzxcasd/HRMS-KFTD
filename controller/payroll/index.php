<?php
// controller/payroll/index.php

// DEBUG
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/PayrollModel.php';
require_once __DIR__ . '/../../models/EmployeeModel.php';

$payrolls = getAllPayroll($pdo);
$employees = getAllEmployees($pdo);

require_once __DIR__ . '/../../views/payroll/index.php';
