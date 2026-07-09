<?php $page_title = 'Categories'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="fas fa-tags me-2 text-primary"></i>Categories</h5>
    <a href="<?= APP_URL ?>/categories/create" class="btn btn-sm btn-primary">
        <i class="fas fa-plus me-1"></i> Add Category
    </a>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Name</th><th>Description</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">No categories yet.</td></tr>
            <?php else: foreach ($categories as $c): ?>
                <tr>
                    <td class="text-muted small"><?= $c['id'] ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($c['name']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($c['description'] ?? '—') ?></td>
                    <td>
                        <a href="<?= APP_URL ?>/categories/<?= $c['id'] ?>/edit" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= APP_URL ?>/categories/<?= $c['id'] ?>/delete"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Delete this category?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
