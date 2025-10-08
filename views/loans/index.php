<!--
=========================================================
* Material Dashboard 3 - v3.2.0
=========================================================

* Product Page: https://www.creative-tim.com/product/material-dashboard
* Copyright 2024 Creative Tim (https://www.creative-tim.com)
* Licensed under MIT (https://www.creative-tim.com/license)
* Coded by Creative Tim

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.
-->
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../database/connection.php';
require_once __DIR__ . '/../../helpers/UserInfo.php';
require_once __DIR__ . '/../../models/LoanModel.php';

$branches  = getDistinctBranches($pdo);
$employees = getAllEmployees($pdo);
$loans     = getAllLoans($pdo);
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../../assets/img/favicon.png">

  <title>
    HRMS
  </title>
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <!-- Nucleo Icons -->
  <link href="../../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../../assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Material Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <!-- CSS Files -->
  <link id="pagestyle" href="../../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />
  <link href="../../assets/css/colors.css?v=1.2" rel="stylesheet">
      <link rel="stylesheet" href="../../../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedheader/3.4.0/css/fixedHeader.bootstrap5.min.css">


</head>

<body class="g-sidenav-show -bg" style="background: linear-gradient(to right, green, #F0F0E1, #F0F0E1, #E3DBC5);">

  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-lg fixed-start ms-2 bg-success my-2">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand px-4 py-3 m-0" href="" target="_blank">
        <img src="../../assets/img/logoo.png" class="navbar-brand-img" width="30" height="30" alt="main_logo">
      <span class="ms-1 text-dark fw-bold" style="font-size: 1.5rem;">HRMS</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto " id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../views/dashboard.php">
            <i class="material-symbols-rounded opacity-5">assignment</i>
            <span class="nav-link-text ms-1">Employee list</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../views/payroll.php">
            <i class="material-symbols-rounded opacity-5">table_view</i>
            <span class="nav-link-text ms-1">Payroll</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link active bg-gradient-dark text-white" href="../../views/loans/index.php">
            <i class="material-symbols-rounded opacity-5">receipt_long</i>
            <span class="nav-link-text ms-1">Loans</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../pages/virtual-reality.html">
            <i class="material-symbols-rounded opacity-5">universal_currency_alt</i>
            <span class="nav-link-text ms-1">Cash Advance</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../pages/rtl.html">
            <i class="material-symbols-rounded opacity-5">format_textdirection_r_to_l</i>
            <span class="nav-link-text ms-1">Approve Item</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../pages/internal_inventory.php">
            <i class="material-symbols-rounded opacity-6">inventory</i>
            <span class="nav-link-text ms-1">Internal Inventory</span>
          </a>
        </li>
        <li class="nav-item mt-3">
          <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account pages</h6>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../pages/profile.html">
            <i class="material-symbols-rounded opacity-5">person</i>
            <span class="nav-link-text ms-1">Profile</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../pages/sign-in.html">
            <i class="material-symbols-rounded opacity-5">login</i>
            <span class="nav-link-text ms-1">Sign In</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="../../pages/sign-up.html">
            <i class="material-symbols-rounded opacity-5">assignment</i>
            <span class="nav-link-text ms-1">Sign Up</span>
          </a>
        </li>
      </ul>
    </div>
    <div class="sidenav-footer position-absolute w-100 bottom-0 ">
      <div class="mx-3">
        <a class="btn bg-gradient-dark mt-4 w-100" href="../controller/logout.php" type="button"><i class="material-symbols-rounded opacity-5">subdirectory_arrow_left</i> Log out</a>
      </div>
    </div>
  </aside>
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

    <!-------------------------------------------------------------- Navbar -------------------------------------------------------------->
          <nav class="navbar navbar-expand-lg navbar-success px-3" id="navbarBlur" style="height: 90px;">

      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <div class="container mt-5">
                <li class="breadcrumb-item text-sm"> Welcome, <?= htmlspecialchars(getLoggedInUsername()) ?>!</li>
                <li> <h2 class="mb-3">Loans</h2> </li>
            </div>
          </ol>
        </nav>


        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">

          </div>
          <ul class="navbar-nav d-flex align-items-center  justify-content-end">
            <li class="nav-item d-flex align-items-center">
              <?php
              $current = basename($_SERVER['PHP_SELF']);
              ?>
              <a class="btn btn-dark btn-sm mb-0 me-3 payroll-btn <?= $current == 'index.php' ? 'active' : '' ?>" href="../../views/loans/index.php">Apply Loan</a>
              <a class="btn btn-dark btn-sm mb-0 me-3 payroll-btn <?= $current == 'loans.php' ? 'active' : '' ?>" href="../../views/loans/loans.php">Loans</a>

                  <style>
                  .payroll-btn:hover
                                    {
                    background-color: #FAFAED !important;
                    box-shadow: 0 0.2rem 0.4rem rgba(0, 0, 0, 0.2);
                    transition: all 0.2s ease-in-out;
                    color: black !important;
                  }
                  .payroll-btn.active
                                    {
                    background-color: #E3DBC5 !important;
                    box-shadow: 0 0.2rem 0.4rem rgba(4, 3, 3, 0.2);
                    transition: all 0.2s ease-in-out;
                    color: black !important;
                  }

                  </style>
            </li>

            <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </a>
            </li>
            <li class="nav-item px-3 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-body p-0">
                <i class="material-symbols-rounded fixed-plugin-button-nav">settings</i>
              </a>
            </li>
            <li class="nav-item d-flex align-items-center">
              <a href="../../pages/sign-in.html" class="nav-link text-body font-weight-bold px-0">
                <i class="material-symbols-rounded">account_circle</i>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!------------------------------------------------------------------- End Navbar -------------------------------------------------------------------->


      <!--------------------------------------------------------------- Start The Code here! ----------------------------------------------------------------->



      <div class="container-fluid py-2">
    <div class="display-container"  style="background: linear-gradient(to right, #FAFAED, #E3DBC5); border-radius: 16px;">
        <form method="POST" action="../../controller/loans/store.php" class="row g-2 mb-4">
  <div class="col-md-2">
    <label>Branch</label>
    <select name="branch" class="form-select" required>
  <option value="">-- Select Branch --</option>
  <?php foreach ($branches as $branch): ?>
    <option value="<?= htmlspecialchars($branch) ?>"><?= htmlspecialchars($branch) ?></option>
  <?php endforeach; ?>
  </select>
  </div>

  <div class="col-md-3">
    <label>Employee</label>
    <select name="employee_id" class="form-select" required>
  <option value="">-- Select Employee --</option>
  <?php foreach ($employees as $emp): ?>
    <option value="<?= $emp['id'] ?>">
      <?= htmlspecialchars("{$emp['last_name']}, {$emp['first_name']} ({$emp['branch']})") ?>
    </option>
  <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-2">
    <label>Loan Type</label>
    <select name="loan_type" class="form-select" required>
      <option value="SSS">SSS</option>
      <option value="Pagibig">HDMF</option>
    </select>
  </div>

  <div class="col-md-2">
    <label>Amount</label>
    <input type="number" name="amount" class="form-control" required min="1" step="0.01">
  </div>

  <div class="col-md-2">
    <label>Date</label>
    <input type="date" name="loan_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
  </div>

  <div class="col-md-2">
  <label>Deduction Start</label>
  <input type="date" name="deduction_start" class="form-control" required>
  </div>

  <div class="col-md-2">
  <label>Deduction End</label>
  <input type="date" name="deduction_end" class="form-control" required>
  </div>


      <label>...</label>
  <div class="col-md-1 d-flex align-items-end">
    <button class="btn btn-success w-100">Save</button>
  </div>
</form>
    <?php
// inside views/loans/index.php where you want the table displayed:
include __DIR__ . '/loan_table.php';
?>


    </div>
  </div>



  <style>
    .display-container {
      width: 100%;
      max-width: 100%;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      margin-left: 0;        /* Align left */
      margin-right: 0;       /* Avoid centering */
    }

    @media (min-width: 768px) {
      .display-container {
        max-width: 100%;      /* Responsive on medium+ */
      }
    }

    @media (min-width: 1200px) {
      .display-container {
        max-width: 100%;      /* Smaller on wide screens */
      }
    }
  </style>
      <!--------------------------------------------------------------- End The Code here! ----------------------------------------------------------------->



    </div>
  </main>
  <!--   Core JS Files   -->
  <script src="../../assets/js/core/popper.min.js"></script>
  <script src="../../assets/js/core/bootstrap.min.js"></script>
  <script src="../../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="../../assets/js/plugins/chartjs.min.js"></script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../../assets/js/material-dashboard.min.js?v=3.2.0"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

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
      responsive: true,
      columnDefs: [
        { targets: [0], width: '60px' },
        { targets: [1,2,3,4,5,6,7], width: '100px' }
      ]
    });

    // Fixed header
    new $.fn.dataTable.FixedHeader(table);
  })();
  </script>

  <style>
    .display-container {
      width: 100%;
      background: #fff;
      padding: 20px;
      border-radius: 0px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
  </style>
</body>
</html>