
<?php $page_title = 'Dashboard'; ?>

<div class="row g-4 mb-4">
    <!-- Stat cards -->
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color:#1a56db">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Total Products</div>
                    <div class="fs-3 fw-bold"><?= number_format($totalProducts) ?></div>
                </div>
                <div class="text-primary fs-2 opacity-50"><i class="fas fa-box"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color:#0ea5e9">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">
                        <?= $isAdmin ? 'Sales Today' : 'My Sales Today' ?>
                    </div>
                    <div class="fs-3 fw-bold"><?= $totalSalesToday ?></div>
                </div>
                <div class="text-info fs-2 opacity-50"><i class="fas fa-receipt"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color:#22c55e">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">
                        <?= $isAdmin ? 'Revenue Today' : 'My Revenue Today' ?>
                    </div>
                    <div class="fs-3 fw-bold">TZS <?= number_format($revenueToday, 0) ?></div>
                </div>
                <div class="text-success fs-2 opacity-50"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color:#f59e0b">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Low Stock Alerts</div>
                    <div class="fs-3 fw-bold text-warning"><?= count($lowStock) ?></div>
                </div>
                <div class="text-warning fs-2 opacity-50"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Sales -->
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-clock me-2 text-primary"></i>
                        <?= $isAdmin ? 'Recent Sales (All)' : 'My Recent Sales' ?>
                    </h6>
                    <a href="<?= APP_URL ?>/sales" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <?php if (empty($recentSales)): ?>
                    <p class="text-muted text-center py-4">
                        <?= $isAdmin ? 'No sales recorded yet.' : 'You have no sales recorded yet.' ?>
                    </p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($recentSales as $s): ?>
                                <tr>
                                    <td><a href="<?= APP_URL ?>/sales/<?= $s['id'] ?>">#<?= $s['id'] ?></a></td>
                                    <td><?= htmlspecialchars($s['customer_name']) ?></td>
                                    <td class="fw-semibold">TZS <?= number_format($s['total_amount'], 0) ?></td>
                                    <td><span class="badge bg-light text-dark"><?= $s['payment_method'] ?></span></td>
                                    <td class="text-muted small"><?= date('d M, H:i', strtotime($s['sale_date'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Low Stock -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-exclamation-triangle me-2 text-warning"></i>Low Stock
                </h6>
                <?php if (empty($lowStock)): ?>
                    <p class="text-success text-center py-4">
                        <i class="fas fa-check-circle"></i> All stock levels OK
                    </p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($lowStock, 0, 6) as $p): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between">
                                <div>
                                    <div class="fw-semibold small"><?= htmlspecialchars($p['name']) ?></div>
                                    <small class="text-muted"><?= $p['sku'] ?></small>
                                </div>
                                <span class="badge bg-<?= $p['quantity'] == 0 ? 'danger' : 'warning' ?> rounded-pill align-self-center">
                                    <?= $p['quantity'] ?> left
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= APP_URL ?>/products" class="btn btn-sm btn-warning w-100 mt-3">
                        Manage Inventory
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>