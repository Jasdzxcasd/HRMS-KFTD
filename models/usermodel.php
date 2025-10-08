<?php
function createUser(PDO $pdo, string $username, string $email, string $plainPassword, string $role = 'employee'): bool {
    $sql = "INSERT INTO users (username, email, password_hash, role)
            VALUES (:username, :email, :hash, :role)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':username' => $username,
        ':email'    => $email,
        ':hash'     => password_hash($plainPassword, PASSWORD_DEFAULT),
        ':role'     => $role
    ]);
}
