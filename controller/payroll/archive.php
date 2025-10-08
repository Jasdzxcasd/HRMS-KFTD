<?php
// controller/payroll/archive.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/PayrollModel.php';

$redirect = '../../views/payroll_branches.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect back (do not display 405 page to user)
    header('Location: ' . $redirect . '?archived=0');
    exit;
}

try {
    $ok = archivePayroll($pdo);
    header('Location: ' . $redirect . '?archived=' . ($ok ? '1' : '0'));
    exit;
} catch (Throwable $e) {
    // Ensure logs directory exists and is writable
    $logFile = __DIR__ . '/../../logs/archive_error.log';
    $msg = '[' . date('Y-m-d H:i:s') . "] Archive failed: " . $e->getMessage() . PHP_EOL . $e->getTraceAsString() . PHP_EOL;
    @file_put_contents($logFile, $msg, FILE_APPEND);

    // Redirect back with failure flag (avoid showing 500 page)
    header('Location: ' . $redirect . '?archived=0&error=1');
    exit;
}
