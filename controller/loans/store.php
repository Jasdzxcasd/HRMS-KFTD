<?php
require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/LoanModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'employee_id'       => $_POST['employee_id'] ?? null,
        'branch'            => $_POST['branch'] ?? '',
        'loan_type'         => $_POST['loan_type'] ?? '',
        'amount'            => $_POST['amount'] ?? 0,
        'status'            => 'Ongoing',
        'remarks'           => $_POST['remarks'] ?? '',
        'loan_date'         => $_POST['loan_date'] ?? date('Y-m-d'),
        'deduction_start'   => $_POST['deduction_start'] ?? null,
        'deduction_end'     => $_POST['deduction_end'] ?? null
    ];

    if (addLoan($pdo, $data)) {
        header('Location: ../../views/loans/index.php?added=1');
        exit;
    }

    header('Location: ../../views/loans/index.php?added=0');
    exit;
}
