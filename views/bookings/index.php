<?php $page_title = $isAdmin ? 'All Bookings' : 'My Bookings'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-calendar-check me-2 text-warning"></i>
        <?= $isAdmin ? 'All Bookings' : 'My Bookings' ?>
    </h5>
    <a href="<?= APP_URL ?>/bookings/new" class="btn btn-sm btn-warning">
        <i class="fas fa-plus me-1"></i>New Booking
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <?php if($isAdmin): ?><th>Customer</th><?php endif; ?>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Expires</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($bookings)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-calendar fa-2x mb-2 d-block"></i>
                            Hakuna bookings <?= $isAdmin ? '' : 'zako ' ?>bado.
                        </td>
                    </tr>
                <?php else: foreach($bookings as $b):
                    $statusColor = [
                        'pending'   => 'warning',
                        'completed' => 'success',
                        'expired'   => 'secondary',
                        'cancelled' => 'danger',
                    ][$b['status']] ?? 'secondary';
                ?>
                    <tr>
                        <td><strong>#<?= $b['id'] ?></strong></td>
                        <?php if($isAdmin): ?>
                            <td>
                                <div><?= htmlspecialchars($b['customer_name'] ?? '—') ?></div>
                                <small class="text-muted"><?= htmlspecialchars($b['username'] ?? '') ?></small>
                            </td>
                        <?php endif; ?>
                        <td>
                            <div class="fw-semibold"><?= htmlspecialchars($b['product_name']) ?></div>
                            <small class="text-muted"><?= $b['sku'] ?></small>
                        </td>
                        <td><?= $b['quantity'] ?></td>
                        <td class="fw-semibold">
                            TZS <?= number_format($b['quantity'] * $b['selling_price'], 0) ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $statusColor ?>">
                                <?= ucfirst($b['status']) ?>
                            </span>
                        </td>
                        <td class="small">
                            <?php if($b['status'] === 'pending'): ?>
                                <span class="text-<?= Booking::hoursRemaining($b['expires_at']) < 12 ? 'danger' : 'warning' ?> fw-semibold">
                                    <i class="fas fa-clock me-1"></i>
                                    <?= Booking::timeRemainingLabel($b['expires_at']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">
                                    <?= date('d M Y', strtotime($b['expires_at'])) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= APP_URL ?>/bookings/<?= $b['id'] ?>"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if($b['status'] === 'pending'): ?>
                                <a href="<?= APP_URL ?>/bookings/<?= $b['id'] ?>/cancel"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Cancel booking #<?= $b['id'] ?>? Bidhaa itarudishwa kwenye stock.')">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
