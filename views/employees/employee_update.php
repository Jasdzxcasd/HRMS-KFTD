<?php
require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/EmployeeModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); exit('Method not allowed');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$first = trim($_POST['first_name'] ?? '');
$last  = trim($_POST['last_name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$contact = trim($_POST['contact_no'] ?? '');
$branch = trim($_POST['branch'] ?? '');
$position = trim($_POST['position'] ?? '');
$status = trim($_POST['status'] ?? '');
$basic_salary = trim($_POST['basic_salary'] ?? '');

if (!$id || $first === '' || $last === '' ) {
    // nicer UX: redirect back with error - simplified here
    http_response_code(400); exit('Missing required fields');
}

$stmt = $pdo->prepare("UPDATE employees SET first_name=:f, last_name=:l, email=:e, contact_no=:c, branch=:b, position=:p, status=:s, basic_salary=:bs, updated_at=NOW() WHERE id=:id");
$stmt->execute([':f'=>$first,':l'=>$last,':e'=>$email,':c'=>$contact,':b'=>$branch,':p'=>$position, ':s'=>$status, ':bs'=>$basic_salary,':id'=>$id]);

header('Location: ../dashboard.php?updated=1');
exit;
