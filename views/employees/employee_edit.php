<?php
require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/EmployeeModel.php';

header('Content-Type: application/json; charset=utf-8');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}

$employee = getEmployeeById($pdo, $id);
if (!$employee) {
    http_response_code(404);
    echo json_encode(['error' => 'Employee not found']);
    exit;
}

// optionally remove sensitive fields
unset($employee['password']);

// success
echo json_encode($employee);
