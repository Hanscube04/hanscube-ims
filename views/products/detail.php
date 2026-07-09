<?php
$page_title = 'Product Detail';
$isAdmin    = ($_SESSION['user_role'] ?? '') === 'admin';
$imgUrl     = ImageHelper::url($product['image'] ?? '');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-box me-2 text-primary"></i>Product Detail
    </h5>
    <div>
        <?php if($isAdmin): ?>
            <a href="<?= APP_URL ?>/products/<?= $product['id'] ?>/edit"
               class="btn btn-sm btn-outline-primary me-2">
                <i class="fas fa-edit me-1"></i>Edit
            </a>
        <?php endif; ?>
        <a href="<?= APP_URL ?>/products" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<div class="row g-4">

    <!--  LEFT: Image + zoom  -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center p-3">

                <!-- Clickable image opens lightbox zoom -->
                <a href="<?= $imgUrl ?>" data-lightbox="product-<?= $product['id'] ?>"
                   data-title="<?= htmlspecialchars($product['name']) ?>">
                    <img src="<?= $imgUrl ?>"
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         class="img-fluid rounded product-img-zoom"
                         style="max-height:280px;width:100%;object-fit:cover;">
                </a>

                <div class="mt-2">
                    <small class="text-muted">
                        <i class="fas fa-search-plus me-1"></i>Click image to zoom
                    </small>
                </div>

                <div class="mt-3 fw-bold fs-5"><?= htmlspecialchars($product['name']) ?></div>
                <code class="text-muted"><?= htmlspecialchars($product['sku']) ?></code>

                <!-- Stock badge -->
                <div class="mt-2">
                    <?php if($product['quantity'] <= 0): ?>
                        <span class="badge bg-danger">Out of Stock</span>
                    <?php elseif($product['quantity'] <= 10): ?>
                        <span class="badge bg-warning text-dark">Low Stock — <?= $product['quantity'] ?> left</span>
                    <?php else: ?>
                        <span class="badge bg-success">In Stock — <?= $product['quantity'] ?> units</span>
                    <?php endif; ?>
                </div>

                <!-- Customer: Book button -->
                <?php if(!$isAdmin && $product['quantity'] > 0): ?>
                    <a href="<?= APP_URL ?>/bookings/new?product_id=<?= $product['id'] ?>"
                       class="btn btn-warning w-100 mt-3 fw-semibold">
                        <i class="fas fa-calendar-plus me-2"></i>Pre-Order / Book
                    </a>
                <?php endif; ?>

                <?php if($isAdmin): ?>
                <div class="card bg-light mt-3">
                    <div class="card-body py-2 px-3">
                        <div class="small fw-semibold text-muted mb-1">
                            <i class="fas fa-shield-alt text-warning me-1"></i>Encryption Info
                        </div>
                        <div class="small text-muted">
                            <code>supplier_name</code> stored with AES-256-CBC.<br>
                            Format: <code>base64(IV + ciphertext)</code>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!--  RIGHT: Details  -->
    <div class="col-md-8">

        <!-- Price card — role based -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-tag me-2 text-success"></i>
                    <?= $isAdmin ? 'Pricing Information' : 'Price' ?>
                </h6>
                <div class="row g-3">
                    <?php if($isAdmin): ?>
                        <!-- ADMIN: sees both prices + profit -->
                        <div class="col-4 text-center">
                            <div class="small text-muted">Buying Price</div>
                            <div class="fs-5 fw-bold">TZS <?= number_format($product['buying_price'],0) ?></div>
                        </div>
                        <div class="col-4 text-center">
                            <div class="small text-muted">Selling Price</div>
                            <div class="fs-5 fw-bold text-success">TZS <?= number_format($product['selling_price'],0) ?></div>
                        </div>
                        <div class="col-4 text-center">
                            <?php
                                $profit = $product['selling_price'] - $product['buying_price'];
                                $margin = $product['buying_price'] > 0
                                    ? round(($profit/$product['buying_price'])*100,1) : 0;
                            ?>
                            <div class="small text-muted">Profit Margin</div>
                            <div class="fs-5 fw-bold text-<?= $profit>=0?'primary':'danger' ?>">
                                <?= $margin ?>%
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- CUSTOMER/USER: selling price only -->
                        <div class="col-12 text-center py-2">
                            <div class="small text-muted mb-1">Price</div>
                            <div class="display-6 fw-bold text-success">
                                TZS <?= number_format($product['selling_price'],0) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if($isAdmin): ?>
                <hr class="my-2">
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="small text-muted">Stock Value (Cost)</div>
                        <div class="fw-semibold">TZS <?= number_format($product['quantity']*$product['buying_price'],0) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Stock Value (Retail)</div>
                        <div class="fw-semibold text-success">TZS <?= number_format($product['quantity']*$product['selling_price'],0) ?></div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- General info card -->
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Product Information
                </h6>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="small text-muted">Category</div>
                        <div class="fw-semibold"><?= htmlspecialchars($product['category_name'] ?? '—') ?></div>
                    </div>
                    <div class="col-6">
                        <div class="small text-muted">Availability</div>
                        <div class="fw-semibold">
                            <?= $product['quantity'] > 0 ? $product['quantity'].' units available' : 'Not available' ?>
                        </div>
                    </div>
                    <?php if($isAdmin): ?>
                    <div class="col-12">
                        <div class="small text-muted">
                            Supplier <i class="fas fa-lock text-warning ms-1"></i>
                        </div>
                        <div class="fw-semibold"><?= htmlspecialchars($product['supplier_name'] ?: '—') ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if(!empty($product['description'])): ?>
                    <div class="col-12">
                        <div class="small text-muted">Description</div>
                        <div><?= nl2br(htmlspecialchars($product['description'])) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Specifications card — both admin and user can see -->
        <?php if(!empty($product['specifications'])): ?>
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="fas fa-list-ul me-2 text-info"></i>Specifications
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                        <?php
                            $lines = explode("\n", trim($product['specifications']));
                            foreach($lines as $line):
                                $line = trim($line);
                                if(empty($line)) continue;
                                // Format: "Label: Value"
                                if(strpos($line,':') !== false):
                                    [$label,$value] = explode(':', $line, 2);
                        ?>
                            <tr>
                                <td class="fw-semibold text-muted small" style="width:40%">
                                    <?= htmlspecialchars(trim($label)) ?>
                                </td>
                                <td class="small"><?= htmlspecialchars(trim($value)) ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="small"><?= htmlspecialchars($line) ?></td>
                            </tr>
                        <?php endif; endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php else: ?>
            <?php if($isAdmin): ?>
            <div class="alert alert-light border text-muted small">
                <i class="fas fa-info-circle me-1"></i>
                No specifications added yet.
                <a href="<?= APP_URL ?>/products/<?= $product['id'] ?>/edit">Add specifications →</a>
            </div>
            <?php endif; ?>
        <?php endif; ?>

    </div><!-- /col right -->
</div>
