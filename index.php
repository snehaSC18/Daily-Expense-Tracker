<?php
require_once 'db.php';

// Fetch expenses
$res = $mysqli->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC");
$expenses = [];
if ($res) {
    while ($r = $res->fetch_assoc()) $expenses[] = $r;
    $res->free();
}

// Categories (you can edit/add)
$categories = ['Food','Transport','Groceries','Bills','Entertainment','Other'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Expense Tracker</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card p-3 shadow-sm">
        <h5 class="mb-3">Add Expense</h5>
        <form id="expenseForm" action="submit.php" method="post" novalidate>
          <div class="mb-2">
            <label class="form-label">Amount (₹)</label>
            <input type="number" step="0.01" min="0" name="amount" class="form-control" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Category</label>
            <select name="category" class="form-select" required>
              <option value="">Choose...</option>
<?php foreach($categories as $c): ?>
              <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
<?php endforeach; ?>
            </select>
          </div>
          <div class="mb-2">
            <label class="form-label">Date</label>
            <input type="date" name="expense_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Note (optional)</label>
            <input type="text" name="note" class="form-control" maxlength="255">
          </div>
          <div class="d-flex gap-2">
            <button class="btn btn-primary">Add Expense</button>
            <a href="summary.php" class="btn btn-outline-secondary">View Summary</a>
          </div>
        </form>
      </div>
      <p class="text-muted small mt-2">Small, secure, and ready for deployment.</p>
    </div>

    <div class="col-lg-7">
      <div class="card p-3 shadow-sm">
        <h5 class="mb-3">Recent Expenses</h5>
        <div class="table-responsive">
          <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
              <tr><th>#</th><th>Amount</th><th>Category</th><th>Date</th><th>Note</th><th>Action</th></tr>
            </thead>
            <tbody>
<?php if(empty($expenses)): ?>
              <tr><td colspan="6" class="text-center text-muted">No expenses yet.</td></tr>
<?php else: foreach($expenses as $e): ?>
              <tr>
                <td><?= (int)$e['id'] ?></td>
                <td>₹ <?= number_format($e['amount'],2) ?></td>
                <td><?= htmlspecialchars($e['category']) ?></td>
                <td><?= htmlspecialchars($e['expense_date']) ?></td>
                <td style="max-width:200px;white-space:pre-wrap;"><?= htmlspecialchars($e['note']) ?></td>
                <td><a href="delete.php?id=<?= (int)$e['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this expense?')">Delete</a></td>
              </tr>
<?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
