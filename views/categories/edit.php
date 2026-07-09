<?php $page_title = 'Edit Category'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="fas fa-edit me-2 text-primary"></i>Edit Category</h5>
    <a href="<?= APP_URL ?>/categories" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="card" style="max-width:480px;">
    <div class="card-body">
        <form method="POST" action="<?= APP_URL ?>/categories/<?= $category['id'] ?>/edit">
            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name *</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <input type="text" name="description" class="form-control" value="<?= htmlspecialchars($category['description'] ?? '') ?>">
            </div>
            <button class="btn btn-primary"><i class="fas fa-save me-1"></i>Update</button>
            <a href="<?= APP_URL ?>/categories" class="btn btn-outline-secondary ms-2">Cancel</a>
        </form>
    </div>
</div>
