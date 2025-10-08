<?php
function verifyLogin(PDO $pdo, string $username, string $plainPassword): ?array {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND status = 1 LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($plainPassword, $user['password_hash'])) {
        return $user;
    }
    return null;
}
