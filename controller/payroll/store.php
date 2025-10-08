<?php
// controller/payroll/store.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/PayrollModel.php';
require_once __DIR__ . '/../../models/EmployeeModel.php';

// ✅ SSS deduction logic
function calculateSSS(float $gross): float {
    if ($gross < 5250) return 250;
    if ($gross >= 19750) return 1000;
    $base = 5250;
    $step = 500;
    $start = 275;
    $bracket = floor(($gross - $base) / $step);
    return $start + ($bracket * 25);
}

// ─────────────────────────────
// 🔐 Validate POST
// ─────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$eid = filter_input(INPUT_POST, 'employee_id', FILTER_VALIDATE_INT);
$payroll_month_raw = trim($_POST['payroll_month'] ?? '');
$cutoff_type = $_POST['cutoff_type'] ?? '';
$absences = filter_input(INPUT_POST, 'absences', FILTER_VALIDATE_FLOAT);
$lates_minutes = filter_input(INPUT_POST, 'lates_minutes', FILTER_VALIDATE_INT) ?? 0;
$allowance = filter_input(INPUT_POST, 'allowance', FILTER_VALIDATE_FLOAT) ?? 0.00;
$incentive_leave = filter_input(INPUT_POST, 'incentive_leave', FILTER_VALIDATE_FLOAT) ?? 0.00;
$incentive_leave = min($incentive_leave, 5); // max 5 days
$holiday_pay_days = filter_input(INPUT_POST, 'holiday_pay', FILTER_VALIDATE_FLOAT) ?? 0.00;
$holiday_pay_days = min($holiday_pay_days, 5); // max 5 days
$back_pay = filter_input(INPUT_POST, 'back_pay', FILTER_VALIDATE_FLOAT) ?? 0.00;
$sss_loan      = filter_input(INPUT_POST, 'sss_loan', FILTER_VALIDATE_FLOAT) ?? 0.00;
$pagibig_loan  = filter_input(INPUT_POST, 'pagibig_loan', FILTER_VALIDATE_FLOAT) ?? 0.00;
$cash_advance  = filter_input(INPUT_POST, 'cash_advance', FILTER_VALIDATE_FLOAT) ?? 0.00;
$charges       = filter_input(INPUT_POST, 'charges', FILTER_VALIDATE_FLOAT) ?? 0.00;
$others        = filter_input(INPUT_POST, 'others', FILTER_VALIDATE_FLOAT) ?? 0.00;
$branch = trim($_POST['branch'] ?? '');







if (!$eid || $payroll_month_raw === '' || $absences === false || !in_array($cutoff_type, ['first', 'second'], true)) {
    http_response_code(400);
    exit('Missing or invalid input');
}

if (!preg_match('/^\d{4}-\d{2}$/', $payroll_month_raw)) {
    http_response_code(400);
    exit('Invalid month format');
}

// ─────────────────────────────
// 🗓 Determine payroll date and working range
// ─────────────────────────────
$year = substr($payroll_month_raw, 0, 4);
$month = substr($payroll_month_raw, 5, 2);

if ($cutoff_type === 'first') {
    $payroll_month = "$year-$month-15";
    $start = new DateTime("$year-$month-01");
    $end = new DateTime("$year-$month-15");
} else {
    $last_day = date('t', strtotime("$year-$month-01"));
    $payroll_month = "$year-$month-$last_day";
    $start = new DateTime("$year-$month-16");
    $end = new DateTime("$year-$month-$last_day");
}

// ─────────────────────────────
//  Fetch employee data
// ─────────────────────────────
$stmt = $pdo->prepare('SELECT basic_salary FROM employees WHERE id = :id');
$stmt->execute([':id' => $eid]);
$emp = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$emp) {
    http_response_code(404);
    exit('Employee not found');
}

$daily_rate = (float) $emp['basic_salary'];

// ─────────────────────────────
//  Compute payroll
// ─────────────────────────────
$interval = new DateInterval('P1D');
$period = new DatePeriod($start, $interval, $end->modify('+1 day'));

$working_days = 0;
foreach ($period as $day) {
    if ($day->format('N') < 7) $working_days++; // Mon–Sat
}

$gross = $daily_rate * $working_days; //daily rate totaled to working days
$per_minute_deduction = ($daily_rate / 8) / 60; //late deduction formula
$absent_deduction = $daily_rate * $absences; //absent deduction
$late_deduction = $per_minute_deduction * $lates_minutes; //late deduction

//  Compute 13th month pay first
$thirteenth_month_pay = round(($gross + ($daily_rate * $incentive_leave) - $absent_deduction - $late_deduction), 2);

//  SSS based on 13th month
$sss_deduction = calculateSSS($thirteenth_month_pay);

// PhilHealth stays based on daily rate
$philhealth_deduction = round($daily_rate * 0.325, 2); // 32.5% of daily rate

$pagibig_deduction = 100.00; //pag-ibig deduction
$incentive_bonus = $daily_rate * $incentive_leave;
$holiday_bonus = $daily_rate * $holiday_pay_days;


$absent_deduction     = round($absent_deduction, 2);
$late_deduction       = round($late_deduction, 2);
$sss_deduction        = round($sss_deduction, 2);
$pagibig_deduction    = round($pagibig_deduction, 2);
$philhealth_deduction = round($philhealth_deduction, 2);

// total deduction
$total_deduction = (float) bcadd(
    bcadd(
        bcadd(
            bcadd(
                bcadd(
                    bcadd(
                        bcadd(
                            bcadd((string)$absent_deduction, (string)$late_deduction, 2),
                            (string)$sss_deduction, 2
                        ),
                        (string)$pagibig_deduction, 2
                    ),
                    (string)$philhealth_deduction, 2
                ),
                (string)$sss_loan, 2
            ),
            (string)$pagibig_loan, 2
        ),
        (string)$cash_advance, 2
    ),
    bcadd((string)$charges, (string)$others, 2),
    2
);

//total gross salary
$total_gross_salary = round($gross + $allowance + $incentive_bonus + $holiday_bonus + $back_pay, 2);
//calculated net_pay with deduction
$net_pay = ($gross - $total_deduction) + $allowance + $incentive_bonus + $holiday_bonus + $back_pay;
//13th month pay
$thirteenth_month_pay = round(($gross + $incentive_bonus - $absent_deduction - $late_deduction), 2);

$salary_expenses = round($total_gross_salary - $total_deduction, 2);





// ─────────────────────────────
// 💾 Insert payroll record
// ─────────────────────────────
$payload = [
    'employee_id'     => $eid,
    'payroll_month'   => $payroll_month,
    'absences'        => round($absent_deduction, 2),
    'basic_salary'    => round($gross, 2),
    'daily_rate'      => round($daily_rate, 2),
    'sss'             => round($sss_deduction, 2),
    'pagibig'         => round($pagibig_deduction, 2),
    'philhealth'      => round($philhealth_deduction, 2), // ✅ NEW
    'total_deduction' => round($total_deduction, 2),
    'net_pay'         => round($net_pay, 2),
    'lates_minutes'   => round($late_deduction, 2),
    'working_days'    => $working_days,
    'allowance'       => round($allowance, 2),
    'incentive_leave' => round($incentive_leave, 2),
    'incentive_bonus' => round($incentive_bonus, 2),
    'holiday_pay'     => round($holiday_pay_days, 2),
    'holiday_bonus'   => round($holiday_bonus, 2),
    'back_pay'        => round($back_pay, 2),
    'sss_loan'      => round($sss_loan, 2),
    'pagibig_loan'  => round($pagibig_loan, 2),
    'cash_advance'  => round($cash_advance, 2),
    'charges'       => round($charges, 2),
    'others'        => round($others, 2),
    'branch' => $branch,
    'thirteenth_month' => $thirteenth_month_pay,
    'total_gross_salary' => $total_gross_salary,
    'salary_expenses' => $salary_expenses,









];


$ok = addPayroll($pdo, $payload);

header('Location: ../../views/payroll.php?added=' . ($ok ? '1' : '0'));
exit;
