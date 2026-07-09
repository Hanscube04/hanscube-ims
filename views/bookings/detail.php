<?php
$page_title  = 'Booking #' . $booking['id'];
$statusColor = ['pending'=>'warning','completed'=>'success','expired'=>'secondary','cancelled'=>'danger'][$booking['status']] ?? 'secondary';
$imgUrl      = ImageHelper::url($product['image'] ?? '');
$total       = $booking['quantity'] * $product['selling_price'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-calendar-check me-2 text-warning"></i>
        Booking #<?= $booking['id'] ?>
    </h5>
    <div>
        <?php if($booking['status'] === 'pending'): ?>
            <a href="<?= APP_URL ?>/bookings/<?= $booking['id'] ?>/cancel"
               class="btn btn-sm btn-outline-danger me-2"
               onclick="return confirm('Cancel this booking? Stock itarudishwa.')">
                <i class="fas fa-times me-1"></i>Cancel
            </a>
        <?php endif; ?>
        <a href="<?= APP_URL ?>/bookings" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <!-- Product card -->
        <div class="card">
            <div class="card-body text-center">
                <a href="<?= $imgUrl ?>" data-lightbox="booking-product">
                    <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($product['name']) ?>"
                         class="img-fluid rounded product-img-zoom mb-3"
                         style="max-height:200px;width:100%;object-fit:cover;">
                </a>
                <div class="fw-bold fs-5"><?= htmlspecialchars($product['name']) ?></div>
                <code><?= $product['sku'] ?></code>
                <div class="fs-4 fw-bold text-success mt-2">
                    TZS <?= number_format($product['selling_price'],0) ?> / unit
                </div>
            </div>
        </div>

        <!-- Countdown timer -->
        <?php if($booking['status'] === 'pending'): ?>
        <div class="card mt-3 border-<?= Booking::hoursRemaining($booking['expires_at']) < 12 ? 'danger' : 'warning' ?>">
            <div class="card-body text-center">
                <div class="small text-muted mb-1">Muda Uliobaki</div>
                <div class="fs-4 fw-bold text-<?= Booking::hoursRemaining($booking['expires_at']) < 12 ? 'danger' : 'warning' ?>"
                     id="countdown">
                    <?= Booking::timeRemainingLabel($booking['expires_at']) ?>
                </div>
                <div class="small text-muted mt-1">
                    Inaisha: <?= date('d M Y, H:i', strtotime($booking['expires_at'])) ?>
                </div>
                <div class="progress mt-2" style="height:8px;">
                    <?php
                        $totalSecs = 72 * 3600;
                        $elapsed   = time() - strtotime($booking['created_at']);
                        $pct       = min(100, ($elapsed / $totalSecs) * 100);
                    ?>
                    <div class="progress-bar bg-<?= $pct > 75 ? 'danger' : 'warning' ?>"
                         style="width:<?= $pct ?>%"></div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-7">
        <!-- Booking details -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Booking Details
                </h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="small text-muted">Status</div>
                        <span class="badge bg-<?= $statusColor ?> fs-6">
                            <?= ucfirst($booking['status']) ?>
                        </span>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Idadi</div>
                        <div class="fw-bold"><?= $booking['quantity'] ?> unit(s)</div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Jumla</div>
                        <div class="fw-bold text-success fs-5">TZS <?= number_format($total,0) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Tarehe ya Booking</div>
                        <div><?= date('d M Y, H:i', strtotime($booking['created_at'])) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Jina la Mteja</div>
                        <div class="fw-semibold"><?= htmlspecialchars($booking['customer_name'] ?? '—') ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Namba ya Simu</div>
                        <div><?= htmlspecialchars($booking['customer_phone'] ?? '—') ?></div>
                    </div>
                    <?php if(!empty($booking['notes'])): ?>
                    <div class="col-12">
                        <div class="small text-muted">Maelezo</div>
                        <div><?= nl2br(htmlspecialchars($booking['notes'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Specs -->
        <?php if(!empty($product['specifications'])): ?>
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-list-ul me-2 text-info"></i>Specifications
                </h6>
                <table class="table table-sm table-bordered mb-0">
                    <tbody>
                    <?php foreach(explode("\n", trim($product['specifications'])) as $line):
                        $line = trim($line); if(empty($line)) continue;
                        if(strpos($line,':') !== false):
                            [$lbl,$val] = explode(':',$line,2);
                    ?>
                        <tr>
                            <td class="fw-semibold text-muted small" style="width:40%"><?= htmlspecialchars(trim($lbl)) ?></td>
                            <td class="small"><?= htmlspecialchars(trim($val)) ?></td>
                        </tr>
                    <?php else: ?>
                        <tr><td colspan="2" class="small"><?= htmlspecialchars($line) ?></td></tr>
                    <?php endif; endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Live countdown update every minute
function tick() {
    const el = document.getElementById('countdown');
    if (!el) return;
    const expires = new Date('<?= $booking['expires_at'] ?>').getTime();
    const now     = Date.now();
    const diff    = expires - now;
    if (diff <= 0) { el.textContent = 'Expired'; return; }
    const h = Math.floor(diff / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    el.textContent = h + 'h ' + m + 'm remaining';
}
tick();
setInterval(tick, 60000);
</script>
