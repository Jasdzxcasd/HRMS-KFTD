<?php
// controller/payroll/payroll_history.php
require_once __DIR__ . '/../../database/connection.php';

// Fetch payroll history rows joined with employee names
$sql = "SELECT ph.*, e.first_name, e.last_name
        FROM payroll_history ph
        LEFT JOIN employees e ON ph.employee_id = e.id
        ORDER BY ph.transferred_at DESC, ph.payroll_month DESC";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// extract unique branches for filter
$branches = array_unique(array_filter(array_map(function($r){ return $r['branch'] ?? null; }, $rows)));
sort($branches);
?>

<!-- Branch filter -->
<div class="row mb-3">
  <div class="col-md-3">
    <label for="branchSelect" class="form-label">Filter by Branch</label>
    <select id="branchSelect" class="form-select">
      <option value="">All Branches</option>
      <?php foreach ($branches as $branch): ?>
        <option value="<?= htmlspecialchars($branch) ?>"><?= htmlspecialchars($branch) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<!-- Payroll History Table -->
<h5>Payroll History</h5>
<div class="table-responsive">
<table id="payrollHistoryTable" class="table table-striped table-hover custom-bordered-table">
  <thead class="table-light">
    <tr style="font-size: 12px;">
      <th>ID</th>
      <th>Date</th>
      <th>Branch</th>
      <th>Employee</th>
      <th>Days</th>
      <th>Daily<br>Rate</th>
      <th>Basic<br>Pay</th>
      <th>Back/OT<br>Pay</th>
      <th>Allowance</th>
      <th>Incentive<br>Leave</th>
      <th>Holiday<br>Pay</th>
      <th>Gross<br>Salary</th>
      <th>SSS<br>Guide</th>
      <th>SSS</th>
      <th>HDMF</th>
      <th>PHIC</th>
      <th>SSS<br>Loan</th>
      <th>HDMF<br>Loan</th>
      <th>Absences</th>
      <th>Lates/<br>undertime</th>
      <th>Cash<br>Adv</th>
      <th>Charges</th>
      <th>Others</th>
      <th>Total<br>Deductions</th>
      <th>Net<br>Salary</th>
      <th>13th<br>Month</th>
      <th>Salary<br>Expenses</th>
      <th>Archived</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($rows as $p): ?>
    <tr style="font-size: 12px;">
      <td><?= htmlspecialchars($p['employee_id']) ?></td>
      <td><?= htmlspecialchars($p['payroll_month']) ?></td>
      <td><?= htmlspecialchars($p['branch']) ?></td>
      <td><?= htmlspecialchars(($p['last_name'] ?? '') . ', ' . ($p['first_name'] ?? '')) ?></td>
      <td><?= htmlspecialchars($p['working_days'] ?? 0) ?></td>
      <td><?= number_format((float)($p['daily_rate'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['basic_salary'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['back_pay'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['allowance'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['incentive_bonus'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['holiday_bonus'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['total_gross_salary'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['thirteenth_month'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['sss'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['pagibig'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['philhealth'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['sss_loan'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['pagibig_loan'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['absences'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['lates_minutes'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['cash_advance'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['charges'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['others'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['total_deduction'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['net_pay'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['thirteenth_month'] ?? 0), 2) ?></td>
      <td><?= number_format((float)($p['salary_expenses'] ?? 0), 2) ?></td>
      <td><?= htmlspecialchars($p['transferred_at']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>

<!-- scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- FixedHeader -->
<link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/fixedHeader.bootstrap5.min.js"></script>

<!-- Buttons (optional but handy) -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" />
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<script>
$(function () {
  const table = $('#payrollHistoryTable').DataTable({
    pageLength: 25,
    order: [[27, 'desc']],
    scrollY: '400px',
    scrollX: true,
    scrollCollapse: true,
    responsive: true,
        columnDefs: [
            { targets: [0,1,2,3,4,5,6,7,8,9,10,11], width: '10px' },
            { targets: [12,13,14,15,16,17,18,19,20,21], width: '10px' }
        ]
  });

  new $.fn.dataTable.FixedHeader(table);

  // Branch filter (if you added a branch selector above)
  $('#branchSelect').on('change', function () {
    const v = $(this).val();
    // if branch column exists in table rows you can filter by that column index (here no explicit Branch column, so we search whole row)
    if (!v) {
      table.search('').draw();
    } else {
      // use regex to match whole word in the row text (case-insensitive)
      table.search(v, true, false).draw();
    }
  });
});
</script>


<style>

  /* Improved table border styling */
.custom-bordered-table {
  border-collapse: separate;
  border-spacing: 0;
  border: 1px solid #467D38;
  border-radius: 8px;
  overflow: hidden;
}

.custom-bordered-table th,
.custom-bordered-table td {
  border-right: 1px solid #dee2e6;
  border-bottom: 1px solid #dee2e6;
  padding: 0.75rem;
}

.custom-bordered-table th:last-child,
.custom-bordered-table td:last-child {
  border-right: none;
}

.custom-bordered-table thead th {
  background-color: #f8f9fa;
  font-weight: 600;
}

.custom-bordered-table tbody tr:hover {
  background-color: #467D38;
}

</style>
