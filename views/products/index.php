<?php $page_title = 'Products';
$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0"><i class="fas fa-box me-2 text-primary"></i>Products</h5>
        <small class="text-muted"><?= $total ?> item(s) found</small>
    </div>
    <?php if($isAdmin): ?>
        <a href="<?= APP_URL ?>/products/create" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i>Add Product
        </a>
    <?php endif; ?>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" action="<?= APP_URL ?>/products" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search name or SKU..."
                           value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category==$cat['id']?'selected':'' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm">Filter</button>
                <a href="<?= APP_URL ?>/products" class="btn btn-outline-secondary btn-sm">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px">Image</th>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <?php if($isAdmin): ?>
                            <th>Buy Price</th>
                            <th>Sell Price</th>
                            <th>Supplier</th>
                            <th>Actions</th>
                        <?php else: ?>
                            <th>Price</th>
                            <th>Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($products)): ?>
                    <tr><td colspan="9" class="text-center py-5 text-muted">No products found.</td></tr>
                <?php else: foreach($products as $p): ?>
                    <tr>
                        <td>
                            <?php $imgUrl = ImageHelper::url($p['image'] ?? ''); ?>
                            <a href="<?= $imgUrl ?>" data-lightbox="products"
                               data-title="<?= htmlspecialchars($p['name']) ?>">
                                <img src="<?= $imgUrl ?>"
                                     alt="<?= htmlspecialchars($p['name']) ?>"
                                     class="product-img-zoom"
                                     style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">
                            </a>
                        </td>
                        <td>
                            <a href="<?= APP_URL ?>/products/<?= $p['id'] ?>"
                               class="fw-semibold text-decoration-none text-dark">
                                <?= htmlspecialchars($p['name']) ?>
                            </a>
                            <div class="small text-muted">
                                <?= htmlspecialchars(substr($p['description'] ?? '', 0, 45)) ?>
                            </div>
                        </td>
                        <td><code><?= htmlspecialchars($p['sku']) ?></code></td>
                        <td><?= htmlspecialchars($p['category_name'] ?? '—') ?></td>
                        <td>
                            <span class="badge bg-<?= $p['quantity']<=0?'danger':($p['quantity']<=10?'warning':'success') ?>">
                                <?= $p['quantity'] ?>
                            </span>
                        </td>

                        <?php if($isAdmin): ?>
                            <!-- Admin sees both prices + supplier -->
                            <td class="small">TZS <?= number_format($p['buying_price'],0) ?></td>
                            <td class="fw-semibold text-success">TZS <?= number_format($p['selling_price'],0) ?></td>
                            <td class="small text-muted"><?= htmlspecialchars($p['supplier_name'] ?? '—') ?></td>
                            <td>
                                <a href="<?= APP_URL ?>/products/<?= $p['id'] ?>/edit"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= APP_URL ?>/products/<?= $p['id'] ?>/delete"
                                   class="btn btn-outline-danger btn-sm"
                                   onclick="return confirm('Delete this product?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        <?php else: ?>
                            <!-- Customer/User sees selling price ONLY -->
                            <td class="fw-bold text-success">TZS <?= number_format($p['selling_price'],0) ?></td>
                            <td>
                                <a href="<?= APP_URL ?>/products/<?= $p['id'] ?>"
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if($total > $limit): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center pagination-sm">
            <?php $pages=ceil($total/$limit); for($i=1;$i<=$pages;$i++): ?>
                <li class="page-item <?= $i===$page?'active':'' ?>">
                    <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>
