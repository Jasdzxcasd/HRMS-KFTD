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
<head>
    <title>Employee List</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
        <link rel="stylesheet" href="../../assets/css/colors.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">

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
         <a href="../controller/print.php" class="btn btn-primary mb-3">Print</a>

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
</div>


<div>

    <div class="table-responsive">
        <table id="employeeTable" class="table table-striped align-middle table-hover">


            <thead class="table-light">
                <tr style="font-size: 12px;" data-id="<?= (int)$emp['id'] ?>">
                    <th>Code</th>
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
                    <th>ID No</th>
                    <th>Created</th>
                    <th>Updated</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $emp): ?>
                <tr style="font-size: 12px;">
                    <td><?= htmlspecialchars($emp['employee_code']) ?></td>
                    <td><?= htmlspecialchars($emp['last_name'] . ', ' . $emp['first_name']) ?></td>
                    <td><?= htmlspecialchars($emp['email']) ?></td>
                    <td><?= htmlspecialchars($emp['contact_no']) ?></td>
                    <td><?= htmlspecialchars($emp['branch_id']) ?></td>
                    <td><?= htmlspecialchars($emp['position_id']) ?></td>
                    <td>
                        <?php
                            $status = strtolower($emp['status']);
                            $class = match ($status) {
                                'active'   => 'badge-active',
                                'inactive' => 'badge-inactive',
                                'resigned'   => 'badge-resign',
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
                    <td><?= htmlspecialchars($emp['id_no']) ?></td>
                    <td><?= htmlspecialchars($emp['created_at']) ?></td>
                    <td><?= htmlspecialchars($emp['updated_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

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
        order: [[1, 'asc']],
        scrollY: '530px',
        scrollX: true,
        scrollCollapse: true,
        responsive: true,
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        lengthChange: true,
    });

    // ✅ Enable fixed header
    new $.fn.dataTable.FixedHeader(table);

    $('#statusFilter').on('change', function () {
    let val = $(this).val();
    // Exact match search using ^ and $ in regex
    $('#employeeTable').DataTable().column(6).search(val ? '^' + val + '$' : '', true, false).draw();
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


</body>
</html>
