<?php
// views/loans/loan_table.php
// Expects $loans to be provided by the including script.

if (!isset($loans) || !is_array($loans)) {
    $loans = [];
}
?>
<div class="table-responsive">
<table id="loanTable" class="table table-hover custom-bordered-table" style="width:100%">
  <thead class="table-light">
    <tr style="font-size: 12px;">
      <th>ID</th>
      <th>Employee</th>
      <th>Type</th>
      <th class="text-end">Loan Value</th>
      <th>Status</th>
      <th>Date</th>
      <th>Deduction Start</th>
      <th>Deduction End</th>
      <th>Remarks</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($loans)): ?>
      <?php foreach ($loans as $loan): ?>
        <tr style="font-size: 12px;">
          <td><?= (int)($loan['id'] ?? 0) ?></td>
          <td><?= htmlspecialchars(trim(($loan['last_name'] ?? '') . ', ' . ($loan['first_name'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($loan['loan_type'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td class="text-end" data-order="<?= htmlspecialchars(number_format((float)($loan['amount'] ?? 0), 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>">
            <?= number_format((float)($loan['amount'] ?? 0), 2) ?>
          </td>
          <td><?= htmlspecialchars($loan['status'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($loan['loan_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($loan['deduction_start'] ?? $loan['start_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($loan['deduction_end'] ?? $loan['end_date'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($loan['remarks'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="9" class="text-center text-muted">No loan records found.</td>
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