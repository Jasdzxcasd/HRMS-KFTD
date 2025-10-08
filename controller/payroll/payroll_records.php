<?php
require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/PayrollModel.php';

$payrolls = getAllPayroll($pdo);

// ✅ Extract unique branches
$branches = array_unique(array_column($payrolls, 'branch'));
sort($branches);
?>




<!-- Filter -->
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


<div class="archivebtn-container">
  <form method="POST" action="../controller/payroll/archive.php" onsubmit="return confirm('Are you sure you want to archive all payroll records?');">
    <button type="submit" class="btn btn-secondary">
      Archive & Clear Payroll
    </button>
  </form>
</div>

<style>
  /* Only if Bootstrap utility spacing isn't enough */
.archivebtn-container {
  position: absolute;
  top: 150px;
  right: 30px;
}

</style>


<!-- Payroll Table -->
<h5>Payroll Records</h5>
<div class="table-responsive">
<table id="payrollTable" class="table table-hover custom-bordered-table" style="width:100%">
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
        <td><?= number_format($p['philhealth'], 2) ?></td>
        <td><?= number_format($p['sss_loan'], 2) ?></td>
        <td><?= number_format($p['pagibig'], 2) ?></td>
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
</div>

<!-- Scripts: jQuery + DataTables + Buttons + dependencies -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables core -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Buttons extension (CSS/JS) -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" />
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>

<!-- HTML5 export dependencies -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<!-- Buttons for HTML5, print and column visibility -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.colVis.min.js"></script>

<script>
$(document).ready(function () {
  const table = $('#payrollTable').DataTable({
    pageLength: 25,
    scrollX: true,
    scrollY: '400px',
    scrollCollapse: true,
    responsive: true,
    order: [[0, 'desc']],
    dom: 'Bfrtip', // place Buttons
    buttons: [
    {
      extend: 'copyHtml5',
      text: '<i class="fas fa-copy me-1"></i> Copy',
      titleAttr: 'Copy to clipboard',
      className: 'dt-button btn-custom-copy'
    },
    {
      extend: 'csvHtml5',
      text: '<i class="fas fa-file-csv me-1"></i> CSV',
      titleAttr: 'Export as CSV',
      className: 'dt-button btn-custom-csv'
    },
    {
      extend: 'excelHtml5',
      text: '<i class="fas fa-file-excel me-1"></i> Excel',
      titleAttr: 'Export as Excel',
      className: 'dt-button btn-custom-excel'
    },
    {
      extend: 'pdfHtml5',
      text: '<i class="fas fa-file-pdf me-1"></i> PDF',
      titleAttr: 'Export as PDF',
      orientation: 'landscape',
      pageSize: 'LEGAL',
      className: 'dt-button btn-custom-pdf'
    },
    {
      extend: 'print',
      text: '<i class="fas fa-print me-1"></i> Print',
      titleAttr: 'Print Table',
      className: 'dt-button btn-custom-print'
    },
    {
      extend: 'colvis',
      text: '<i class="fas fa-columns me-1"></i> Columns',
      titleAttr: 'Toggle Columns',
      className: 'dt-button btn-custom-colvis'
    }
  ],
        columnDefs: [
            { targets: [0,1,2,3,4,5,6,7,8,9,10,11], width: '10px' },
            { targets: [12,13,14,15,16,17,18,19,20,21], width: '10px' }
        ]
  });

  // Branch filter: Column 3 is Branch
  $('#branchSelect').on('change', function () {
    const val = $(this).val();
    table.column(0).search(val ? '^' + val + '$' : '', true, false).draw();
  });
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


    .dt-button {
      border-radius: 12px !important;
      margin-right: 6px;
      font-size: 13px;
      padding: 6px 12px;
      font-weight: 500;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08); /* subtle shadow */
      transition: all 0.2s ease-in-out;
      border: 5px solid transparent;
    }

    /* Custom outlined buttons */
    .btn-custom-copy {
      background-color: #3B9642;
      color: white;
      border-color: #6c757d;
    }
    .btn-custom-csv {
      background-color: white;
      color: #0d6efd;
      border-color: #0d6efd;
    }
    .btn-custom-excel {
      background-color: white;
      color: #198754;
      border-color: #198754;
    }
    .btn-custom-pdf {
      background-color: white;
      color: #dc3545;
      border-color: #dc3545;
    }
    .btn-custom-print {
      background-color: white;
      color: #343a40;
      border-color: #343a40;
    }
    .btn-custom-colvis {
      background-color: #3B9642;
      color: white;
      border-color: #0dcaf0;
    }

    /* Hover effects */
    .dt-button:hover {
      box-shadow: 0 4px 10px rgba(0,0,0,0.12);
      background-color: lightgrey !important;
      color: inherit;
      opacity: 1;
    }

</style>

