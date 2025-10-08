<?php

function getAllPayroll(PDO $pdo): array {
    $sql = "SELECT p.*, e.first_name, e.last_name FROM payroll p
            JOIN employees e ON p.employee_id = e.id
            ORDER BY p.payroll_month DESC";
    return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}

function addPayroll(PDO $pdo, array $data): bool {
    $stmt = $pdo->prepare("INSERT INTO payroll (
        employee_id,
        payroll_month,
        absences,
        basic_salary,
        total_gross_salary,
        daily_rate,
        sss,
        philhealth,
        pagibig,
        sss_loan,
        pagibig_loan,
        cash_advance,
        charges,
        others,
        total_deduction,
        net_pay,
        lates_minutes,
        working_days,
        allowance,
        incentive_leave,
        incentive_bonus,
        holiday_pay,
        holiday_bonus,
        back_pay,
        branch,
        thirteenth_month,
        salary_expenses
    ) VALUES (
        :eid,
        :payroll_month,
        :absences,
        :basic_salary,
        :total_gross_salary,
        :daily_rate,
        :sss,
        :philhealth,
        :pagibig,
        :sss_loan,
        :pagibig_loan,
        :cash_advance,
        :charges,
        :others,
        :total_deduction,
        :net_pay,
        :lates,
        :working_days,
        :allowance,
        :incentive_leave,
        :incentive_bonus,
        :holiday_pay,
        :holiday_bonus,
        :back_pay,
        :branch,
        :thirteenth_month,
        :salary_expenses
    )");

    return $stmt->execute([
        ':eid'              => $data['employee_id'],
        ':payroll_month'    => $data['payroll_month'],
        ':absences'         => $data['absences'],
        ':basic_salary'     => $data['basic_salary'],
        ':total_gross_salary' => $data['total_gross_salary'],
        ':daily_rate'       => $data['daily_rate'],
        ':sss'              => $data['sss'],
        ':philhealth'       => $data['philhealth'],
        ':pagibig'          => $data['pagibig'],
        ':sss_loan'         => $data['sss_loan'],
        ':pagibig_loan'     => $data['pagibig_loan'],
        ':cash_advance'     => $data['cash_advance'],
        ':charges'          => $data['charges'],
        ':others'           => $data['others'],
        ':total_deduction'  => $data['total_deduction'],
        ':net_pay'          => $data['net_pay'],
        ':lates'            => $data['lates_minutes'],
        ':working_days'     => $data['working_days'],
        ':allowance'        => $data['allowance'],
        ':incentive_leave'  => $data['incentive_leave'],
        ':incentive_bonus'  => $data['incentive_bonus'],
        ':holiday_pay'      => $data['holiday_pay'],
        ':holiday_bonus'    => $data['holiday_bonus'],
        ':back_pay'         => $data['back_pay'],
        ':branch'           => $data['branch'],
        ':thirteenth_month'  => $data['thirteenth_month'],
        ':salary_expenses' => $data['salary_expenses']
    ]);
}


function archivePayroll(PDO $pdo): bool {
    $pdo->beginTransaction();
    try {
        $sql = "
            INSERT INTO payroll_history (
                employee_id, branch, payroll_month, absences, lates_minutes,
                sss, pagibig, philhealth, basic_salary, total_gross_salary,
                salary_expenses, daily_rate, total_deduction, net_pay,
                working_days, allowance, incentive_leave, incentive_bonus,
                holiday_pay, holiday_bonus, back_pay, sss_loan, pagibig_loan,
                cash_advance, charges, others, thirteenth_month, transferred_at
            )
            SELECT
                employee_id, branch, payroll_month, absences, lates_minutes,
                sss, pagibig, philhealth, basic_salary, total_gross_salary,
                salary_expenses, daily_rate, total_deduction, net_pay,
                working_days, allowance, incentive_leave, incentive_bonus,
                holiday_pay, holiday_bonus, back_pay, sss_loan, pagibig_loan,
                cash_advance, charges, others, thirteenth_month, NOW()
            FROM payroll
        ";

        $pdo->exec($sql);

        // ✅ Only truncate if insert is successful
        $pdo->exec("TRUNCATE TABLE payroll");

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Payroll archive failed: " . $e->getMessage());
        return false;
    }
}
