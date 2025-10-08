<?php
require_once __DIR__ . '/../../../database/connection.php';

if (!isset($loans) || !is_array($loans)) $loans = [];

// Get unique branches from $loans
$branches = array_unique(array_filter(array_map(function($loan) {
    return trim($loan['branch'] ?? '');
}, $loans)));
sort($branches);

// --- GET branch filter ---
$selectedBranch = isset($_GET['branch']) ? trim($_GET['branch']) : '';

// --- Filter loans by exact branch match (case-insensitive) ---
$filteredLoans = array_filter($loans, function ($loan) use ($selectedBranch) {
    if ($selectedBranch === '') return true;
    return strcasecmp(trim($loan['branch'] ?? ''), $selectedBranch) === 0;
});
?>

<!-- DataTables Buttons (CSS) -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" />

<!-- Branch Filter -->
<form method="get" class="mb-3" id="branchFilterForm">
  <label for="branchSelect">Filter by Branch:</label>
  <select id="branchSelect" name="branch" class="form-select" style="max-width: 300px; display: inline-block;" onchange="this.form.submit()">
    <option value="">-- All Branches --</option>
    <?php foreach ($branches as $branch): ?>
      <option value="<?= htmlspecialchars($branch) ?>" <?= strcasecmp($branch, $selectedBranch) === 0 ? 'selected' : '' ?>>
        <?= htmlspecialchars($branch) ?>
      </option>
    <?php endforeach; ?>
  </select>
</form>

<!-- Table -->
<div style="overflow-x:auto;">
  <table id="loanTable" class="table table-hover custom-bordered-table" style="width:100%">
  <thead class="table-light">
    <tr style="font-size: 12px;">
      <th>ID</th>
      <th>Employee</th>
      <th>Branch</th>
      <th>Type</th>
      <th class="text-end">Amount</th>
      <th>Status</th>
      <th>Date</th>
      <th>Deduction Start</th>
      <th>Deduction End</th>
      <th>Remarks</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($filteredLoans)): ?>
      <?php foreach ($filteredLoans as $loan): ?>
            <tr style="font-size: 12px;">
          <td><?= (int)($loan['id'] ?? 0) ?></td>
          <td><?= htmlspecialchars(($loan['last_name'] ?? '') . ', ' . ($loan['first_name'] ?? '')) ?></td>
          <td><?= htmlspecialchars($loan['branch'] ?? '') ?></td>
          <td><?= htmlspecialchars($loan['loan_type'] ?? '') ?></td>
          <td class="text-end"><?= number_format((float)($loan['amount'] ?? 0), 2) ?></td>
          <td><?= htmlspecialchars($loan['status'] ?? '') ?></td>
          <td><?= htmlspecialchars($loan['loan_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($loan['deduction_start'] ?? $loan['start_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($loan['deduction_end'] ?? $loan['end_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($loan['remarks'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
          <tr style="font-size: 12px;">
        <td colspan="10" class="text-center text-muted">
          <?= $selectedBranch ? "No loan records found for branch {$selectedBranch}." : "No loan records found." ?>
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>
</div>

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
  (function () {
    // Filter employees to Active + by branch
    const $branch = $('#branchFilter');
    const $employee = $('#employeeSelect');


    function filterEmployees() {
      const selectedBranch = $branch.val();
      $employee.find('option').each(function () {
        const $opt = $(this);
        if ($opt.val() === '') { $opt.show(); return; } // placeholder
        const status = String($opt.data('status') || '').trim().toLowerCase();
        const branch = String($opt.data('branch') || '').trim();
        const isActive = (status === 'active' || status === '');
        const matchesBranch = !selectedBranch || branch === selectedBranch;
        $opt.toggle(isActive && matchesBranch);
      });

      // if selected option hidden, clear selection
      if (!$employee.find('option:selected').is(':visible')) {
        $employee.val('');
      }
    }

    // apply initial filter (active only)
    filterEmployees();

    // when branch changes filter employees
    $branch.on('change', filterEmployees);

    // Initialize DataTable (client-side)
    const table = $('#loanTable').DataTable({
  pageLength: 25,
  order: [[0, 'desc']],
  scrollX: true,
  scrollY: '500px',
  scrollCollapse: true,
  responsive: false,
  fixedHeader: true,
  dom: 'Bfrtip',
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
  ]
});


  })();
  </script>

  <style>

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



