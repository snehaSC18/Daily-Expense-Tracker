<?php
require_once 'db.php';
// totals
$res = $mysqli->query("SELECT category, SUM(amount) as total FROM expenses GROUP BY category ORDER BY total DESC");
$cat = [];
$labels = []; $values = [];
$totalAll = 0;
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $labels[] = $r['category'];
        $values[] = (float)$r['total'];
        $totalAll += (float)$r['total'];
    }
    $res->free();
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Expense Summary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head><body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Summary</h4>
    <div>
      <a href="index.php" class="btn btn-outline-secondary">Back</a>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h6>Total spent</h6>
        <div class="fs-3 fw-bold">₹ <?= number_format($totalAll,2) ?></div>
        <small class="text-muted">Across all categories</small>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 shadow-sm">
        <h6>Top categories</h6>
        <ul class="list-group list-group-flush">
<?php for($i=0;$i<count($labels);$i++): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?= htmlspecialchars($labels[$i]) ?>
            <span class="badge bg-primary">₹ <?= number_format($values[$i],2) ?></span>
          </li>
<?php endfor; ?>
        </ul>
      </div>
    </div>

    <div class="col-12">
      <div class="card p-3 shadow-sm">
        <h6>Spending by category</h6>
        <canvas id="catChart" width="400" height="160"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
const labels = <?= json_encode($labels) ?>;
const data = <?= json_encode($values) ?>;

const ctx = document.getElementById('catChart').getContext('2d');
new Chart(ctx, {
  type: 'pie',
  data: {
    labels: labels,
    datasets: [{
      data: data,
      hoverOffset: 6
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' }
    }
  }
});
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
