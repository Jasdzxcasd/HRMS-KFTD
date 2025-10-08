<!-- views/payroll/index.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Payroll</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">
</head>
<body class="container py-4">

<h4>Payroll Entry</h4>
<form method="POST" action="../controller/payroll/store.php" class="row g-2 mb-4">
    <!-- BRANCH SELECTOR -->
    <div class="col-md-2">
        <label>Branch</label>
        <select id="branchFilter" class="form-select">
            <option value="">-- Select Branch --</option>
            <option value="K1">K1</option>
            <option value="K1 tupi">K1 tupi</option>
            <option value="Garios">Garios</option>
            <option value="Kishii moto">Kishii moto</option>
            <option value="SEC Gensan">SEC Gensan</option>
            <option value="KFTD">KFTD</option>
            <option value="KRTCM">KRTCM</option>
            <option value="KRTCS">KRTCS</option>
            <option value="LTSSM">LTSSM</option>
            <option value="LTSSG">LTSSG</option>
            <option value="LTSSI">LTSSI</option>
        </select>
    </div>

    <!-- hidden branch value submitted to store.php -->
    <input type="hidden" name="branch" id="selectedBranch">

    <!-- EMPLOYEE SELECTOR -->
    <div class="col-md-2">
        <label>Employee</label>
        <select name="employee_id" id="employeeSelect" class="form-select" required>
            <option value="">-- Select Employee --</option>
            <?php foreach ($employees as $emp): ?>
                <option
                    value="<?= $emp['id'] ?>"
                    data-branch="<?= htmlspecialchars($emp['branch']) ?>"
                    data-status="<?= $emp['status'] ?>">
                    <?= htmlspecialchars("{$emp['last_name']}, {$emp['first_name']}") ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-1">
        <label>Cutoff</label>
        <select name="cutoff_type" class="form-select" required>
            <option value="">-- Days --</option>
            <option value="first">1st–15th</option>
            <option value="second">16th–end</option>
        </select>
    </div>

    <div class="col-md-1">
        <label>Month</label>
        <input type="month" name="payroll_month" class="form-control" required>
    </div>

    <div class="col-md-1">
        <label>Allowance</label>
        <input type="number" name="allowance" class="form-control" placeholder="₱" min="0" step="0.01">
    </div>

    <div class="col-md-1">
        <label>Back Pay</label>
        <input type="number" name="back_pay" class="form-control" placeholder="₱" min="0" step="0.01">
    </div>

    <div class="col-md-1">
        <label>Incentive Leave</label>
        <input type="number" name="incentive_leave" class="form-control" placeholder="0" min="0" max="5">
    </div>

    <div class="col-md-1">
        <label>Holiday Pay</label>
        <input type="number" name="holiday_pay" class="form-control" placeholder="0" min="0" max="5">
    </div>

    <!-- next row -->
    <div class="row g-2 mb-4 mt-2">
        <div class="col-md-1">
            <label>Absences/NoWork</label>
            <input type="number" name="absences" class="form-control" placeholder="Absences" min="0" max="22" required>
        </div>
        <div class="col-md-1">
            <label>Lates/Undertime</label>
            <input type="number" name="lates_minutes" class="form-control" placeholder="Late Minutes" min="0" step="1">
        </div>

        <div class="col-md-1">
            <label>SSS Loan</label>
            <input type="number" name="sss_loan" class="form-control" placeholder="₱" min="0" step="0.01">
        </div>
        <div class="col-md-1">
            <label>Pag-ibig Loan</label>
            <input type="number" name="pagibig_loan" class="form-control" placeholder="₱" min="0" step="0.01">
        </div>
        <div class="col-md-1">
            <label>Cash Advance</label>
            <input type="number" name="cash_advance" class="form-control" placeholder="₱" min="0" step="0.01">
        </div>
        <div class="col-md-1">
            <label>Charges</label>
            <input type="number" name="charges" class="form-control" placeholder="₱" min="0" step="0.01">
        </div>
        <div class="col-md-1">
            <label>Others</label>
            <input type="number" name="others" class="form-control" placeholder="₱" min="0" step="0.01">
        </div>

        <div class="col-md-2">
            <label>...</label>
            <button class="btn btn-success w-100">Save Payroll</button>
        </div>
    </div>
</form>

<h5>Payroll Records</h5>
<table id="payrollTable" class="table table-striped table-hover custom-bordered-table">
    <thead class="table-light">
        <tr style="font-size: 12px;">
      <th>Branch</th>
      <th>ID</th>
      <th>Employee</th>
      <th># of <br>Days</th>
      <th>Daily<br> Rate</th>
      <th>Basic<br> Pay</th>
      <th>OT/Back<br> Pay</th>
      <th>Allowance</th>
      <th>Icentive<br> leave</th>
      <th>Holiday<br> pay</th>
      <th>Gross <br>salary</th>
      <th>SSS-<br>guide</th>
      <th>SSS</th>
      <th>HDMF</th>
      <th>PHIC</th>
      <th>SSS <br>Loan</th>
      <th>HDMF <br>Loan</th>
      <th>Absences<br> nowork</th>
      <th>Lates <br>undertime</th>
      <th>Cash <br>Advance</th>
      <th>Penalties<br> Charges</th>
      <th>Others</th>
      <th>Net <br>Salary</th>
      <th>13th <br>Month</th>
      <th>Salary <br>Expenses</th>

        </tr>
    </thead>
    <tbody>
        <?php foreach ($payrolls as $p): ?>
        <tr style="font-size: 12px;">
        <td><?= htmlspecialchars($p['branch']) ?></td>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars("{$p['last_name']}, {$p['first_name']}") ?></td>
        <td><?= $p['working_days'] ?? 0 ?></td>
        <td><?= number_format($p['daily_rate'], 2) ?></td>
        <td><?= number_format($p['basic_salary'], 2) ?></td>
        <td><?= number_format($p['back_pay'], 2) ?></td>
        <td><?= number_format($p['allowance'], 2) ?></td>
        <td><?= number_format($p['incentive_bonus'], 2) ?></td>
        <td><?= number_format($p['holiday_bonus'], 2) ?></td>
        <td><?= number_format($p['total_gross_salary'] ?? 0, 2) ?></td>
        <td><?= number_format($p['thirteenth_month'] ?? 0, 2) ?></td>
        <td><?= number_format($p['sss'], 2) ?></td>
        <td><?= number_format($p['pagibig'], 2) ?></td>
        <td><?= number_format($p['philhealth'], 2) ?></td>
        <td><?= number_format($p['sss_loan'], 2) ?></td>
        <td><?= number_format($p['pagibig_loan'], 2) ?></td>
        <td><?= number_format($p['absences'], 2) ?></td>
        <td><?= number_format($p['lates_minutes'], 2) ?></td>
        <td><?= number_format($p['cash_advance'], 2) ?></td>
        <td><?= number_format($p['charges'], 2) ?></td>
        <td><?= number_format($p['others'], 2) ?></td>
        <td><?= number_format($p['net_pay'], 2) ?></td>
        <td><?= number_format($p['thirteenth_month'] ?? 0, 2) ?></td>
        <td><?= number_format($p['salary_expenses'] ?? 0, 2) ?></td>

        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/fixedHeader.bootstrap5.min.js"></script>

<script>
$(function () {
    // cache selectors
    const $branchFilter = $('#branchFilter');
    const $employeeSelect = $('#employeeSelect');
    const $selectedBranch = $('#selectedBranch');

    // filter employees to active + branch
    function filterEmployees() {
        const selectedBranch = $branchFilter.val();
        $selectedBranch.val(selectedBranch); // update hidden input to submit

        $employeeSelect.find('option').each(function () {
            const $opt = $(this);
            const val = $opt.val();
            if (val === '') { // placeholder always show
                $opt.show();
                return;
            }
            const status = String($opt.data('status') ?? '').trim();
            const branch = String($opt.data('branch') ?? '').trim();
            const isActive = status.toLowerCase() === 'active';
            const matchesBranch = !selectedBranch || branch === selectedBranch;
            $opt.toggle(isActive && matchesBranch);
        });

        // if currently selected option is hidden, clear selection
        if (!$employeeSelect.find('option:selected').is(':visible')) {
            $employeeSelect.val('');
        }
    }

    // initial filter on page load (active only)
    filterEmployees();

    // when branch changes
    $branchFilter.on('change', filterEmployees);

    // initialize DataTable
    const table = $('#payrollTable').DataTable({
        pageLength: 25,
        order: [[1, 'desc']],
        scrollY: '300px',
        scrollX: true,
        scrollCollapse: true,
        responsive: true,
        columnDefs: [
            { targets: [0,1,2,3,4,5,6,7,8,9,10,11], width: '10px' },
            { targets: [12,13,14,15,16,17,18,19,20,21], width: '10px' }
        ]
    });

    // enable fixed header (requires included fixedheader files)
    new $.fn.dataTable.FixedHeader(table);
});
</script>


<style>

  /* Improved table border styling */
.custom-bordered-table {
  border-collapse: separate;
  border-spacing: 0;
  border: 1px solid #dee2e6;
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
  background-color: #f1f1f1;
}

</style>

</body>
</html>
