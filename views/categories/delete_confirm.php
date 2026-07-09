<?php $page_title = 'Delete Category'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-trash me-2 text-danger"></i>Delete Category
    </h5>
</div>

<div class="card border-danger" style="max-width:550px;">
    <div class="card-header bg-danger text-white fw-semibold">
        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
    </div>
    <div class="card-body">

        <p class="mb-3">
            Unajua kufuta category: 
            <strong><?= htmlspecialchars($category['name']) ?></strong>?
        </p>

        <?php if ($product_count > 0): ?>
        <div class="alert alert-warning">
            <i class="fas fa-box me-2"></i>
            Category hii ina <strong><?= $product_count ?> product(s)</strong>.
            Chagua unataka kufanya nini nazo:
        </div>

        <form method="POST" action="<?= APP_URL ?>/categories/<?= $category['id'] ?>/delete">
            <div class="mb-3">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="radio"
                           name="delete_products" id="keep" value="no" checked>
                    <label class="form-check-label" for="keep">
                        <i class="fas fa-unlink me-1 text-warning"></i>
                        Acha products zipo lakini ziondoe category (category_id = NULL)
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio"
                           name="delete_products" id="del" value="yes">
                    <label class="form-check-label text-danger" for="del">
                        <i class="fas fa-trash me-1"></i>
                        Futa products zote <strong><?= $product_count ?></strong> pamoja na category
                    </label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i> Confirm Delete
                </button>
                <a href="<?= APP_URL ?>/categories" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
            </div>
        </form>

        <?php else: ?>

        <form method="POST" action="<?= APP_URL ?>/categories/<?= $category['id'] ?>/delete">
            <input type="hidden" name="delete_products" value="no">
            <p class="text-muted small">Category hii haina products - inaweza kufutwa salama.</p>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i> Yes, Delete
                </button>
                <a href="<?= APP_URL ?>/categories" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
            </div>
        </form>

        <?php endif; ?>

    </div>
</div>