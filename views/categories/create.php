<?php $page_title = 'Add Category'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="fas fa-plus me-2 text-primary"></i>Add Category</h5>
    <a href="<?= APP_URL ?>/categories" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="card" style="max-width:480px;">
    <div class="card-body">
        <?php if (isset($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="<?= APP_URL ?>/categories/create">
            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name *</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <input type="text" name="description" class="form-control">
            </div>
            <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Save</button>
            <a href="<?= APP_URL ?>/categories" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
