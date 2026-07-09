<?php $page_title = 'Reports'; ?>

<?php
$monthNames = ['','January','February','March','April','May','June',
               'July','August','September','October','November','December'];
$selectedMonthName = $monthNames[$month] . ' ' . $year;
?>

<!-- Print Styles -->
<style>
@media print {
    .sidebar, .topbar, .nav-tabs, .filter-bar,
    .btn, form, .no-print { display: none !important; }
    .tab-pane { display: block !important; opacity: 1 !important; }
    .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    body { background: white !important; }
    .print-header { display: block !important; }
    canvas { max-width: 100% !important; }
}
.print-header { display: none; }
</style>

<!-- Print Header (inaonekana wakati wa print tu) -->
<div class="print-header mb-4">
    <h3 class="fw-bold">Hanscube IMS — Report</h3>
    <p class="text-muted mb-0">
        Period: <?= $selectedMonthName ?> |
        Printed by: <?= htmlspecialchars($_SESSION['username'] ?? '') ?> |
        Date: <?= date('d M Y, H:i') ?>
    </p>
    <hr>
</div>

<!--  Filter bar -->
<div class="filter-bar d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-chart-bar me-2 text-primary"></i>Reports
    </h5>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <select name="year" class="form-select form-select-sm" style="width:100px">
                <?php for ($y = date('Y'); $y >= date('Y') - 4; $y--): ?>
                    <option value="<?= $y ?>" <?= $y == $year ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <select name="month" class="form-select form-select-sm" style="width:130px">
                <?php foreach ($monthNames as $i => $mn): if ($i === 0) continue; ?>
                    <option value="<?= $i ?>" <?= $i == $month ? 'selected' : '' ?>><?= $mn ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-primary btn-sm px-3">
                <i class="fas fa-filter me-1"></i>Apply
            </button>
        </form>

        <!-- Print buttons - super admin peke yake anaona -->
        <?php if ($canPrint): ?>
        <div class="dropdown no-print">
            <button class="btn btn-sm btn-success dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-print me-1"></i> Print Report
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="javascript:void(0)"
                       onclick="printTab('tab-overview')">
                        <i class="fas fa-building me-2 text-primary"></i>Company Overview
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="javascript:void(0)"
                       onclick="printTab('tab-monthly')">
                        <i class="fas fa-calendar-alt me-2 text-info"></i>Monthly Report
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="javascript:void(0)"
                       onclick="printTab('tab-pl')">
                        <i class="fas fa-balance-scale me-2 text-warning"></i>Profit & Loss
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item" href="javascript:void(0)"
                       onclick="printAllTabs()">
                        <i class="fas fa-file-alt me-2 text-success"></i>Print Full Report
                    </a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- TAB NAVIGATION -->
<ul class="nav nav-tabs mb-4 no-print" id="reportTabs">
    <li class="nav-item">
        <a class="nav-link active fw-semibold" data-bs-toggle="tab" href="#tab-overview">
            <i class="fas fa-building me-1"></i>Company Overview
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#tab-monthly">
            <i class="fas fa-calendar-alt me-1"></i>Monthly Report
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#tab-pl">
            <i class="fas fa-balance-scale me-1"></i>Profit & Loss
        </a>
    </li>
</ul>

<div class="tab-content" id="reportTabContent">

<!-- TAB 1 — COMPANY OVERVIEW -->
<div class="tab-pane fade show active" id="tab-overview">

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card p-3 h-100 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-receipt me-1"></i>Total Sales (All Time)</div>
                <div class="fs-3 fw-bold text-primary"><?= number_format($allTime['total_sales'] ?? 0) ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 h-100 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-coins me-1"></i>Total Revenue (All Time)</div>
                <div class="fs-4 fw-bold text-success">TZS <?= number_format($allTime['total_revenue'] ?? 0, 0) ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 h-100 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-shopping-cart me-1"></i>Avg Order Value</div>
                <div class="fs-4 fw-bold text-info">TZS <?= number_format($allTime['avg_order_value'] ?? 0, 0) ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 h-100 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-boxes me-1"></i>Inventory Value</div>
                <div class="fs-4 fw-bold text-warning">TZS <?= number_format($inventoryValue, 0) ?></div>
            </div>
        </div>
    </div>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-line me-2 text-primary"></i>
                    Revenue Trend — <?= $year ?>
                </h6>
                <?php if (!empty($bestMonth)): ?>
                <span class="badge bg-success">
                    Best Month: <?= $monthNames[(int)$bestMonth['month']] ?> —
                    TZS <?= number_format($bestMonth['revenue'], 0) ?>
                </span>
                <?php endif; ?>
            </div>
            <canvas id="trendChart" height="90"></canvas>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-trophy me-2 text-warning"></i>Top 5 Best-Selling Products
                    </h6>
                    <?php if (empty($topProducts)): ?>
                        <p class="text-muted text-center py-3">No sales data yet.</p>
                    <?php else: ?>
                        <?php foreach ($topProducts as $i => $p): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3 fw-bold text-muted" style="width:20px">#<?= $i+1 ?></div>
                                <?php if (!empty($p['image'])): ?>
                                    <img src="<?= APP_URL ?>/assets/images/products/<?= htmlspecialchars($p['image']) ?>"
                                         style="width:36px;height:36px;object-fit:cover;border-radius:6px;" class="me-2">
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <div class="fw-semibold small"><?= htmlspecialchars($p['name']) ?></div>
                                    <div class="progress mt-1" style="height:5px">
                                        <?php
                                        $maxSold = max(array_column($topProducts, 'total_sold'));
                                        $pct = $maxSold > 0 ? ($p['total_sold'] / $maxSold * 100) : 0;
                                        ?>
                                        <div class="progress-bar bg-warning" style="width:<?= $pct ?>%"></div>
                                    </div>
                                </div>
                                <div class="ms-3 text-end">
                                    <div class="fw-bold small"><?= number_format($p['total_sold']) ?> sold</div>
                                    <div class="text-success small">TZS <?= number_format($p['total_revenue'], 0) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-info-circle me-2 text-info"></i>Business Milestones
                    </h6>
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">First Sale Date</div>
                                <div class="fw-bold small">
                                    <?= !empty($allTime['first_sale'])
                                        ? date('d M Y', strtotime($allTime['first_sale'])) : '—' ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Last Sale Date</div>
                                <div class="fw-bold small">
                                    <?= !empty($allTime['last_sale'])
                                        ? date('d M Y', strtotime($allTime['last_sale'])) : '—' ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Total Products</div>
                                <div class="fw-bold"><?= $totalProducts ?></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Low Stock Items</div>
                                <div class="fw-bold text-warning"><?= count($lowStock) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Low Stock Alert
                    </h6>
                    <?php if (empty($lowStock)): ?>
                        <p class="text-success mb-0">
                            <i class="fas fa-check-circle me-1"></i>All stock levels are OK
                        </p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach (array_slice($lowStock, 0, 5) as $p): ?>
                                <li class="list-group-item px-0 py-1 d-flex justify-content-between">
                                    <span class="small"><?= htmlspecialchars($p['name']) ?></span>
                                    <span class="badge bg-<?= $p['quantity'] == 0 ? 'danger' : 'warning' ?>">
                                        <?= $p['quantity'] ?> left
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- TAB 2 — MONTHLY REPORT -->
<div class="tab-pane fade" id="tab-monthly">

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-coins me-1"></i>Month Revenue</div>
                <div class="fs-4 fw-bold text-success">TZS <?= number_format($monthRevenue, 0) ?></div>
                <div class="mt-1">
                    <?php if ($revenueGrowth >= 0): ?>
                        <span class="text-success small">
                            <i class="fas fa-arrow-up me-1"></i><?= $revenueGrowth ?>% vs last month
                        </span>
                    <?php else: ?>
                        <span class="text-danger small">
                            <i class="fas fa-arrow-down me-1"></i><?= abs($revenueGrowth) ?>% vs last month
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-receipt me-1"></i>Transactions</div>
                <div class="fs-3 fw-bold text-primary"><?= $monthTxns ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-calculator me-1"></i>Avg Order Value</div>
                <div class="fs-4 fw-bold text-info">TZS <?= number_format($avgOrderValue, 0) ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm">
                <div class="text-muted small mb-1"><i class="fas fa-history me-1"></i>Last Month</div>
                <div class="fs-4 fw-bold text-secondary">TZS <?= number_format($prevRevenue, 0) ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-chart-bar me-2 text-primary"></i>
                        Daily Sales — <?= $selectedMonthName ?>
                    </h6>
                    <canvas id="dailyChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="fas fa-credit-card me-2 text-info"></i>Payment Methods
                    </h6>
                    <?php if (empty($paymentBreakdown)): ?>
                        <p class="text-muted text-center py-3">No data.</p>
                    <?php else: ?>
                        <canvas id="paymentChart" height="160"></canvas>
                        <ul class="list-unstyled mt-3 mb-0">
                            <?php foreach ($paymentBreakdown as $pm): ?>
                                <li class="d-flex justify-content-between small mb-1">
                                    <span class="text-capitalize">
                                        <?= str_replace('_', ' ', $pm['payment_method']) ?>
                                    </span>
                                    <span class="fw-semibold">TZS <?= number_format($pm['total'], 0) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-table me-2"></i>Day-by-Day Breakdown</h6>
            <?php if (empty($dailyBreakdown)): ?>
                <p class="text-muted text-center py-4">No sales recorded for <?= $selectedMonthName ?>.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr><th>Date</th><th>Transactions</th><th>Revenue (TZS)</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($dailyBreakdown as $row): ?>
                            <tr>
                                <td><?= date('d F Y', mktime(0,0,0,$month,$row['day'],$year)) ?></td>
                                <td><span class="badge bg-primary"><?= $row['transactions'] ?></span></td>
                                <td class="fw-semibold">TZS <?= number_format($row['revenue'], 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td class="fw-bold">TOTAL</td>
                                <td class="fw-bold"><?= $monthTxns ?></td>
                                <td class="fw-bold text-success">TZS <?= number_format($monthRevenue, 0) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<!-- ════════════════════════════════════════════════════════════════════════════
     TAB 3 — PROFIT & LOSS
     ════════════════════════════════════════════════════════════════════════════ -->
<div class="tab-pane fade" id="tab-pl">

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-primary">
                <div class="text-muted small mb-1">Total Revenue</div>
                <div class="fs-4 fw-bold text-primary">TZS <?= number_format($totalRevenue, 0) ?></div>
                <small class="text-muted"><?= $selectedMonthName ?></small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-danger">
                <div class="text-muted small mb-1">Total Cost (COGS)</div>
                <div class="fs-4 fw-bold text-danger">TZS <?= number_format($totalCost, 0) ?></div>
                <small class="text-muted">Cost of goods sold</small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-<?= $totalProfit >= 0 ? 'success' : 'danger' ?>">
                <div class="text-muted small mb-1">Net Profit / Loss</div>
                <div class="fs-4 fw-bold text-<?= $totalProfit >= 0 ? 'success' : 'danger' ?>">
                    <?= $totalProfit < 0 ? '- ' : '' ?>TZS <?= number_format(abs($totalProfit), 0) ?>
                </div>
                <small class="text-<?= $totalProfit >= 0 ? 'success' : 'danger' ?>">
                    <?= $totalProfit >= 0 ? '✅ Profit' : '❌ Loss' ?>
                </small>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card p-3 border-0 shadow-sm border-start border-4 border-info">
                <div class="text-muted small mb-1">Profit Margin</div>
                <div class="fs-3 fw-bold text-info"><?= $profitMargin ?>%</div>
                <small class="text-muted">Of revenue</small>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">
                <i class="fas fa-balance-scale me-2"></i>Profit & Loss Summary — <?= $selectedMonthName ?>
            </h6>
            <?php if ($totalRevenue > 0): ?>
                <div class="mb-2 d-flex justify-content-between small">
                    <span class="text-primary fw-semibold">Revenue: TZS <?= number_format($totalRevenue, 0) ?></span>
                    <span class="text-danger fw-semibold">Cost: TZS <?= number_format($totalCost, 0) ?></span>
                    <span class="fw-bold text-<?= $totalProfit >= 0 ? 'success' : 'danger' ?>">
                        Profit: TZS <?= number_format($totalProfit, 0) ?>
                    </span>
                </div>
                <div class="progress" style="height:22px;border-radius:8px;">
                    <?php
                    $costPct   = $totalRevenue > 0 ? min(100, ($totalCost / $totalRevenue) * 100) : 0;
                    $profitPct = max(0, 100 - $costPct);
                    ?>
                    <div class="progress-bar bg-danger" style="width:<?= $costPct ?>%">
                        <?= round($costPct) ?>% Cost
                    </div>
                    <div class="progress-bar bg-success" style="width:<?= $profitPct ?>%">
                        <?= round($profitPct) ?>% Profit
                    </div>
                </div>
            <?php else: ?>
                <p class="text-muted text-center py-3">No sales data for <?= $selectedMonthName ?>.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h6 class="fw-bold mb-3"><i class="fas fa-list me-2"></i>Per-Product Profit & Loss</h6>
            <?php if (empty($plDetails)): ?>
                <p class="text-muted text-center py-4">No sales recorded for <?= $selectedMonthName ?>.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Qty Sold</th>
                                <th class="text-end">Revenue</th>
                                <th class="text-end">Cost</th>
                                <th class="text-end">Profit / Loss</th>
                                <th class="text-end">Margin</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($plDetails as $row):
                            $margin = $row['total_revenue'] > 0
                                ? round(($row['profit'] / $row['total_revenue']) * 100, 1) : 0;
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($row['name']) ?></div>
                                    <small class="text-muted"><?= $row['sku'] ?></small>
                                </td>
                                <td class="text-end"><?= number_format($row['qty_sold']) ?></td>
                                <td class="text-end">TZS <?= number_format($row['total_revenue'], 0) ?></td>
                                <td class="text-end text-danger">TZS <?= number_format($row['total_cost'], 0) ?></td>
                                <td class="text-end fw-bold text-<?= $row['profit'] >= 0 ? 'success' : 'danger' ?>">
                                    <?= $row['profit'] < 0 ? '-' : '' ?>TZS <?= number_format(abs($row['profit']), 0) ?>
                                </td>
                                <td class="text-end">
                                    <span class="badge bg-<?= $margin >= 20 ? 'success' : ($margin >= 0 ? 'warning' : 'danger') ?>">
                                        <?= $margin ?>%
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td>TOTAL</td>
                                <td class="text-end">—</td>
                                <td class="text-end">TZS <?= number_format($totalRevenue, 0) ?></td>
                                <td class="text-end text-danger">TZS <?= number_format($totalCost, 0) ?></td>
                                <td class="text-end text-<?= $totalProfit >= 0 ? 'success' : 'danger' ?>">
                                    TZS <?= number_format($totalProfit, 0) ?>
                                </td>
                                <td class="text-end text-info"><?= $profitMargin ?>%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</div><!-- /tab-content -->


<!-- ── Chart.js ──────────────────────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const trendLabels  = <?= json_encode(array_column($fullTrend, 'month_name')) ?>;
const trendRevenue = <?= json_encode(array_column($fullTrend, 'revenue')) ?>;
const trendTxns    = <?= json_encode(array_column($fullTrend, 'transactions')) ?>;
const dailyLabels  = <?= json_encode(array_map(fn($r) => $r['day'], $dailyBreakdown)) ?>;
const dailyRevenue = <?= json_encode(array_map(fn($r) => $r['revenue'], $dailyBreakdown)) ?>;
const payLabels    = <?= json_encode(array_map(fn($r) => ucfirst(str_replace('_',' ',$r['payment_method'])), $paymentBreakdown)) ?>;
const payTotals    = <?= json_encode(array_column($paymentBreakdown, 'total')) ?>;

// ── Yearly Trend Chart ───────────────────────────────────────────────────────
const trendCtx = document.getElementById('trendChart');
if (trendCtx) {
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Revenue (TZS)',
                data: trendRevenue,
                borderColor: '#1a56db',
                backgroundColor: 'rgba(26,86,219,0.08)',
                fill: true, tension: 0.4,
                pointRadius: 5, pointBackgroundColor: '#1a56db',
            },{
                label: 'Transactions',
                data: trendTxns,
                borderColor: '#f59e0b',
                backgroundColor: 'transparent',
                borderDash: [5,3], tension: 0.4,
                pointRadius: 4, yAxisID: 'y2',
            }]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: { legend: { position: 'top' } },
            scales: {
                y:  { beginAtZero: true, title: { display: true, text: 'Revenue (TZS)' } },
                y2: { beginAtZero: true, position: 'right',
                      title: { display: true, text: 'Transactions' },
                      grid: { drawOnChartArea: false } }
            }
        }
    });
}

// ── Daily Bar Chart ──────────────────────────────────────────────────────────
const dailyCtx = document.getElementById('dailyChart');
if (dailyCtx && dailyLabels.length > 0) {
    new Chart(dailyCtx, {
        type: 'bar',
        data: {
            labels: dailyLabels.map(d => 'Day ' + d),
            datasets: [{
                label: 'Revenue (TZS)',
                data: dailyRevenue,
                backgroundColor: 'rgba(26,86,219,0.75)',
                borderRadius: 5,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
}

// ── Payment Doughnut Chart ───────────────────────────────────────────────────
const payCtx = document.getElementById('paymentChart');
if (payCtx && payLabels.length > 0) {
    new Chart(payCtx, {
        type: 'doughnut',
        data: {
            labels: payLabels,
            datasets: [{
                data: payTotals,
                backgroundColor: ['#1a56db','#22c55e','#f59e0b','#ef4444'],
                borderWidth: 2,
            }]
        },
        options: {
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }
        }
    });
}

// Print Functions 
function printTab(tabId) {
    // Ficha tabs zote, onyesha ile inayohitajika tu
    document.querySelectorAll('.tab-pane').forEach(tab => {
        tab.style.display = 'none';
    });
    document.getElementById(tabId).style.display = 'block';
    window.print();
    // Rudisha hali ya awali
    document.querySelectorAll('.tab-pane').forEach(tab => {
        tab.style.display = '';
    });
}

function printAllTabs() {
    // Onyesha tabs zote wakati wa print
    document.querySelectorAll('.tab-pane').forEach(tab => {
        tab.style.display = 'block';
        tab.style.opacity = '1';
    });
    window.print();
    // Rudisha hali ya awali
    document.querySelectorAll('.tab-pane').forEach(tab => {
        tab.style.display = '';
        tab.style.opacity = '';
    });
}
</script>