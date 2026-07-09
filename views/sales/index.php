<?php $page_title = 'Sales History'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="fas fa-history me-2 text-primary"></i>Sales History</h5>
    <a href="<?= APP_URL ?>/sales/new" class="btn btn-sm btn-success">
        <i class="fas fa-plus me-1"></i> New Sale
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Total (TZS)</th>
                        <th>Payment</th>
                        <th>Cashier</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($sales)): ?>
                    <tr><td colspan="8" class="text-center py-5 text-muted">No sales recorded yet.</td></tr>
                <?php else: foreach ($sales as $s): ?>
                    <tr>
                        <td><strong>#<?= $s['id'] ?></strong></td>
                        <td><?= htmlspecialchars($s['customer_name']) ?></td>
                        <td class="text-muted small"><?= htmlspecialchars($s['customer_phone']) ?></td>
                        <td class="fw-semibold text-success">TZS <?= number_format($s['total_amount'], 0) ?></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($s['payment_method']) ?></span></td>
                        <td class="small"><?= htmlspecialchars($s['cashier'] ?? '—') ?></td>
                        <td class="small text-muted"><?= date('d M Y, H:i', strtotime($s['sale_date'])) ?></td>
                        <td>
                            <a href="<?= APP_URL ?>/sales/<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($total > $limit): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center pagination-sm">
            <?php for ($i = 1; $i <= ceil($total / $limit); $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
