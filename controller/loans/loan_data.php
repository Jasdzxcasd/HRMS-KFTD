<?php
require_once __DIR__ . '/../../database/connection.php';

// Column list matching the table header
$columns = [
    'l.id',
    "CONCAT(e.last_name, ', ', e.first_name)",
    'l.loan_type',
    'l.amount',
    'l.status',
    'l.loan_date',
    'l.start_date',
    'l.end_date',
    'l.remarks'
];

$searchValue = $_GET['search']['value'] ?? '';
$limit = $_GET['length'] ?? 50;
$offset = $_GET['start'] ?? 0;
$orderCol = $_GET['order'][0]['column'] ?? 0;
$orderDir = $_GET['order'][0]['dir'] ?? 'asc';

$orderBy = $columns[$orderCol] ?? 'l.id';

$where = '';
$params = [];

if (!empty($searchValue)) {
    $where = "WHERE e.first_name LIKE :search OR e.last_name LIKE :search OR l.loan_type LIKE :search OR l.status LIKE :search";
    $params[':search'] = "%$searchValue%";
}

$sql = "
    SELECT l.id, CONCAT(e.last_name, ', ', e.first_name) AS employee,
           l.loan_type, l.amount, l.status, l.loan_date,
           l.start_date, l.end_date, l.remarks
    FROM employee_loans l
    JOIN employees e ON l.employee_id = e.id
    $where
    ORDER BY $orderBy $orderDir
    LIMIT :offset, :limit
";

$countSql = "
    SELECT COUNT(*) FROM employee_loans l
    JOIN employees e ON l.employee_id = e.id
    $where
";

$stmt = $pdo->prepare($sql);
$countStmt = $pdo->prepare($countSql);

foreach ($params as $key => $val) {
    $stmt->bindValue($key, $val);
    $countStmt->bindValue($key, $val);
}
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);

$stmt->execute();
$countStmt->execute();

$records = $stmt->fetchAll(PDO::FETCH_NUM);
$totalFiltered = $countStmt->fetchColumn();
$totalRecords = $pdo->query("SELECT COUNT(*) FROM employee_loans")->fetchColumn();

echo json_encode([
    'draw' => (int)($_GET['draw'] ?? 1),
    'recordsTotal' => (int)$totalRecords,
    'recordsFiltered' => (int)$totalFiltered,
    'data' => $records
]);
