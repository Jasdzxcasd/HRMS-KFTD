<?php
// models/EmployeeModel.php
function getAllEmployees(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM employees ORDER BY last_name ASC");
    return $stmt->fetchAll();
}

function addEmployee(PDO $pdo, array $data): bool {
    $sql = "INSERT INTO employees (
        employee_code, first_name, last_name, middle_name,
        gender, birthdate, email, contact_no,
        branch, position, status, date_hired,
        basic_salary, sss_no, philhealth_no,
        pagibig_no, tin_no, id_no
    ) VALUES (
        :employee_code, :first_name, :last_name, :middle_name,
        :gender, :birthdate, :email, :contact_no,
        :branch, :position, :status, :date_hired,
        :basic_salary, :sss_no, :philhealth_no,
        :pagibig_no, :tin_no, :id_no
    )";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':employee_code'   => $data['employee_code'],
        ':first_name'      => $data['first_name'],
        ':last_name'       => $data['last_name'],
        ':middle_name'     => $data['middle_name'],
        ':gender'          => $data['gender'],
        ':birthdate'       => $data['birth_date'] ?? $data['birthdate'] ?? null,
        ':email'           => $data['email'],
        ':contact_no'      => $data['contact_no'] ?? $data['phone_number'] ?? null,
        ':branch'          => $data['branch'],
        ':position'        => $data['position'],
        ':status'          => $data['status'] ?? 'Active',
        ':date_hired'      => $data['date_hired'] ?? $data['hire_date'],
        ':basic_salary'    => $data['basic_salary'] ?? 0.00,
        ':sss_no'          => $data['sss_no'],
        ':philhealth_no'   => $data['philhealth_no'],
        ':pagibig_no'      => $data['pagibig_no'],
        ':tin_no'          => $data['tin_no'],
        ':id_no'           => $data['id_no']
    ]);
}

function getEmployeesByStatus(PDO $pdo, string $status): array {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE status = :status ORDER BY last_name ASC");
    $stmt->execute([':status' => $status]);
    return $stmt->fetchAll();
}

function getEmployeeById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row === false ? null : $row;
}
