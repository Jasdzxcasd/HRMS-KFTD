<?php

function getAllLoans(PDO $pdo): array {
    $sql = "SELECT l.*, e.first_name, e.last_name
            FROM employee_loans l
            JOIN employees e ON l.employee_id = e.id
            ORDER BY l.loan_date DESC";
    $stmt = $pdo->query($sql); // ✅ now line 8 is safe
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function addLoan(PDO $pdo, array $data): bool {
$sql = "INSERT INTO employee_loans (
            employee_id, branch, loan_type, amount, status, remarks,
            loan_date, deduction_start, deduction_end
        ) VALUES (
            :employee_id, :branch, :loan_type, :amount, :status, :remarks,
            :loan_date, :deduction_start, :deduction_end
        )";

$stmt = $pdo->prepare($sql);
return $stmt->execute($data);
}



function getDistinctBranches(PDO $pdo): array {
    $stmt = $pdo->query("SELECT DISTINCT branch FROM employees WHERE branch IS NOT NULL AND branch != '' ORDER BY branch ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

function getAllEmployees(PDO $pdo): array {
    return $pdo->query("SELECT id, first_name, last_name, branch FROM employees ORDER BY last_name ASC")->fetchAll(PDO::FETCH_ASSOC);
}

