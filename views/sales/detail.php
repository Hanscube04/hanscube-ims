<?php $page_title = 'Sale Receipt #' . $sale['id']; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="fas fa-receipt me-2 text-primary"></i>Sale Receipt #<?= $sale['id'] ?></h5>
    <div>
        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            <i class="fas fa-print me-1"></i> Print
        </button>
        <a href="<?= APP_URL ?>/sales" class="btn btn-sm btn-outline-secondary ms-2">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="card" style="max-width:640px;" id="receipt">
    <div class="card-body">
        <div class="text-center mb-3">
            <h5 class="fw-bold"><?= APP_NAME ?></h5>
            <small class="text-muted">Small Business Inventory & Sales System</small>
            <hr>
        </div>

        <div class="row mb-3">
            <div class="col-6">
                <small class="text-muted d-block">Sale ID</small>
                <strong>#<?= $sale['id'] ?></strong>
            </div>
            <div class="col-6 text-end">
                <small class="text-muted d-block">Date</small>
                <strong><?= date('d M Y, H:i', strtotime($sale['sale_date'])) ?></strong>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-6">
                <small class="text-muted d-block">Customer</small>
                <?= htmlspecialchars($sale['customer_name']) ?>
            </div>
            <div class="col-6 text-end">
                <small class="text-muted d-block">Phone</small>
                <?= htmlspecialchars($sale['customer_phone'] ?: '—') ?>
            </div>
        </div>
        <div class="mb-3">
            <small class="text-muted d-block">Payment Method</small>
            <span class="badge bg-info text-dark"><?= htmlspecialchars($sale['payment_method']) ?></span>
        </div>

        <hr>

        <table class="table table-sm">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($sale['items'] as $item): ?>
                <tr>
                    <td>
                        <div><?= htmlspecialchars($item['product_name']) ?></div>
                        <small class="text-muted"><?= $item['sku'] ?></small>
                    </td>
                    <td class="text-end"><?= $item['quantity'] ?></td>
                    <td class="text-end">TZS <?= number_format($item['unit_price'], 0) ?></td>
                    <td class="text-end fw-semibold">TZS <?= number_format($item['subtotal'], 0) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="3" class="text-end fw-bold">TOTAL</td>
                    <td class="text-end fw-bold text-success fs-5">TZS <?= number_format($sale['total_amount'], 0) ?></td>
                </tr>
            </tfoot>
        </table>

        <?php if (!empty($sale['notes'])): ?>
            <div class="mt-3 p-2 bg-light rounded">
                <small class="text-muted">Notes: </small><?= htmlspecialchars($sale['notes']) ?>
            </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <small class="text-muted">Thank you for your business!</small>
        </div>
    </div>
</div>

<style>
@media print {
    .sidebar, .topbar, .btn, nav { display: none !important; }
    .main-content { margin-left: 0 !important; }
    #receipt { max-width: 100% !important; box-shadow: none !important; }
}
</style>
