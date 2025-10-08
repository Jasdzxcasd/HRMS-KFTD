<?php
session_start();
require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../models/EmployeeModel.php';

// ✅ Fetch employees from DB
$status = $_GET['status'] ?? null;
$employees = $status && in_array($status, ['Active', 'Inactive', 'Resigned'])
    ? getEmployeesByStatus($pdo, $status)
    : getAllEmployees($pdo);

?>


<!DOCTYPE html>
<html lang="en">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<head>
    <title>Employee List</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
        <link rel="stylesheet" href="../../assets/css/colors.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>

/* Hover effect */
.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background-color: #146c43 !important;

}
/* Scrollable table container */
.scroll-y-container {
    max-height: 500px; /* adjust as needed */
    overflow-y: auto;

}

.badge-active   { background:#4caf50; color:#fff; padding:.25rem .5rem; border-radius:12px; font-size:.8rem }
.badge-inactive { background:#2196f3; color:#fff; padding:.25rem .5rem; border-radius:12px; font-size:.8rem }
.badge-resign   { background:#ff9800; color:#fff; padding:.25rem .5rem; border-radius:12px; font-size:.8rem }

.btn-outline-secondary,
.btn-outline-success,
.btn-outline-info,
.btn-outline-warning {
  color: #000 !important;
}

.btn-outline-secondary:hover,
.btn-outline-success:hover,
.btn-outline-info:hover,
.btn-outline-warning:hover {
  color: #000 !important;
  background-color: rgba(0, 0, 0, 0.1); /* subtle hover effect */
}




</style>

</head>
<body>
        <a href="../controller/add_employee.php" class="btn btn-primary mb-3">Add Employee</a>
            <!-- BRANCH SELECTOR -->

        <div class="mb-3">
    <?php
        $statusFilter = $_GET['status'] ?? 'all';
        $baseUrl = strtok($_SERVER["REQUEST_URI"], '?'); // clean URL
        function activeBtn(string $val, string $current): string {
            return $val === $current ? 'active' : '';
        }

    ?>
    <a href="<?= $baseUrl ?>" class="btn btn-sm btn-outline-secondary <?= activeBtn('all', $statusFilter) ?>">All</a>
    <a href="<?= $baseUrl ?>?status=Active" class="btn btn-sm btn-outline-success <?= activeBtn('Active', $statusFilter) ?>">Active</a>
    <a href="<?= $baseUrl ?>?status=Inactive" class="btn btn-sm btn-outline-info <?= activeBtn('Inactive', $statusFilter) ?>">Inactive</a>
    <a href="<?= $baseUrl ?>?status=Resigned" class="btn btn-sm btn-outline-warning <?= activeBtn('Resigned', $statusFilter) ?>">Resigned</a>


<div>

    <div class="table-responsive">
        <table id="employeeTable" class="table table-striped align-middle table-hover custom-bordered-table">


            <thead class="table-light">
                <tr style="font-size: 12px;">
                    <th>Action</th>
                    <th>ID No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Contact No</th>
                    <th>Branch</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Date Hired</th>
                    <th>Gender</th>
                    <th>Birth Date</th>
                    <th>Basic Salary</th>
                    <th>SSS No</th>
                    <th>PhilHealth No</th>
                    <th>Pag-IBIG No</th>
                    <th>TIN No</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($employees as $emp): ?>
                <tr style="font-size: 13px;">
                    <td>
                    <button class="btn btn-sm btn-primary btn-edit rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 25px; height: 25px;"
                            data-id="<?= $emp['id'] ?>">
                      <i class="bi bi-pencil"></i>
                    </button>
                    </td>
                    <td><?= htmlspecialchars($emp['id_no']) ?></td>
                    <td><?= htmlspecialchars($emp['last_name'] . ', ' . $emp['first_name']) ?></td>
                    <td><?= htmlspecialchars($emp['email']) ?></td>
                    <td><?= htmlspecialchars($emp['contact_no']) ?></td>
                    <td><?= htmlspecialchars($emp['branch']) ?></td>
                    <td><?= htmlspecialchars($emp['position']) ?></td>
                    <td>
                        <?php
                            $status = strtolower($emp['status']);
                            $class = match ($status) {
                                'active'    => 'badge-active',
                                'inactive'  => 'badge-inactive',
                                'resigned'  => 'badge-resign',
                                 default    => 'badge-secondary'
                            };
                        ?>
                        <span class="<?= $class ?>">
                            <?= htmlspecialchars(ucfirst($status)) ?>
                        </span>
                    </td>

                    <td><?= htmlspecialchars($emp['date_hired']) ?></td>
                    <td><?= htmlspecialchars($emp['gender']) ?></td>
                    <td><?= htmlspecialchars($emp['birthdate']) ?></td>
                    <td><?= htmlspecialchars(number_format($emp['basic_salary'], 2)) ?></td>
                    <td><?= htmlspecialchars($emp['sss_no']) ?></td>
                    <td><?= htmlspecialchars($emp['philhealth_no']) ?></td>
                    <td><?= htmlspecialchars($emp['pagibig_no']) ?></td>
                    <td><?= htmlspecialchars($emp['tin_no']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editEmployeeModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="editEmployeeForm" method="POST" action="../views/employees/employee_update.php">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Employee</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="hidden" name="id" id="emp_id">

          <div class="row g-2">
            <div class="col-md-6">
              <label>First Name</label>
              <input type="text" class="form-control" name="first_name" id="first_name">
            </div>
            <div class="col-md-6">
              <label>Last Name</label>
              <input type="text" class="form-control" name="last_name" id="last_name">
            </div>
            <div class="col-md-6">
              <label>Email</label>
              <input type="email" class="form-control" name="email" id="email">
            </div>
            <div class="col-md-6">
              <label>Contact No</label>
              <input type="text" class="form-control" name="contact_no" id="contact_no">
            </div>
            <div class="col-md-6 mb-3">
                <label>Branch</label>
                <select name="branch" class="form-select" required id="branch">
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
            <div class="col-md-6 mb-3">
                <label>Position</label>
                <input type="text" name="position" class="form-control" id="position">
            </div>
            <div class="col-md-6 mb-3">
                <label>Status</label>
                <select name="status" class="form-control" id="status">
                    <option>Active</option>
                    <option>Inactive</option>
                    <option>Resigned</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Basic Salary</label>
                <input type="number" name="basic_salary" step="0.01" class="form-control" id="basic_salary">
            </div>
            <!-- Add more fields if needed -->
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Update</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/dataTables.fixedHeader.min.js"></script>
<script src="https://cdn.datatables.net/fixedheader/3.4.0/js/fixedHeader.bootstrap5.min.js"></script>



<script>
$(document).ready(function() {
    const table = $('#employeeTable').DataTable({
        pageLength: 100,
        order: [[2, 'asc']],
        scrollY: '500px',
        scrollX: true,
        scrollCollapse: true,
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true
    });

    // Fixed header
    new $.fn.dataTable.FixedHeader(table);

    // Status filter (still column 7)
    $('#statusFilter').on('change', function () {
        const val = $(this).val();
        table.column(7).search(val ? '^' + val + '$' : '', true, false).draw();
    });
});


</script>

<script>
let selectedRowId = null;

$('.tab-btn').on('click', function(){
    $('.tab-btn').removeClass('active');
    $(this).addClass('active');

    const t = $(this).data('type');

    if (t === 'all') {
        table.column(6).search('').draw(); // clear filter
    } else {
        // exact match regex (^ and $)
        table.column(6).search('^' + t + '$', true, false).draw();
    }
});
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on('click', '.btn-edit', function () {
    let id = $(this).data('id');

    //  Fix URL here relative to current file location
    const url = '../views/employees/employee_edit.php'; //  file is in same folder as index.php

    console.log('AJAX GET ->', url, 'id=', id);

    $.get(url, { id }, function (data) {
        if (!data || data.error) {
            alert('Error: Could not load employee');
            return;
        }

        $('#emp_id').val(data.id);
        $('#first_name').val(data.first_name);
        $('#last_name').val(data.last_name);
        $('#email').val(data.email);
        $('#contact_no').val(data.contact_no);
        $('#branch').val(data.branch);
        $('#position').val(data.position);
        $('#status').val(data.status);
        $('#basic_salary').val(data.basic_salary);
        // ... more fields if needed

        const modal = new bootstrap.Modal(document.getElementById('editEmployeeModal'));
        modal.show();
    }, 'json').fail(function (xhr) {
        console.error('AJAX Error:', xhr.responseText);
        alert('Error loading employee');
    });
});


</script>

<style>

  /* Improved table border styling */
.custom-bordered-table {
  border-collapse: separate;
  border-spacing: 0;
  border: 1px solid;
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