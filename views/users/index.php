<?php $page_title = 'Manage Users'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-users me-2 text-primary"></i>Manage Users
    </h5>
    <a href="<?= APP_URL ?>/users/create" class="btn btn-sm btn-primary">
        <i class="fas fa-user-plus me-1"></i> Add User
    </a>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #1a56db;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                    <i class="fas fa-users fa-lg text-primary"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Users</div>
                    <div class="fw-bold fs-4"><?= $total_admins + $total_customers ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #dc3545;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                    <i class="fas fa-user-shield fa-lg text-danger"></i>
                </div>
                <div>
                    <div class="text-muted small">Admins</div>
                    <div class="fw-bold fs-4"><?= $total_admins ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3" style="border-left:4px solid #22c55e;">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                    <i class="fas fa-user fa-lg text-success"></i>
                </div>
                <div>
                    <div class="text-muted small">Customers</div>
                    <div class="fw-bold fs-4"><?= $total_customers ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Search -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="<?= APP_URL ?>/users" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm"
                   placeholder="Search by username or email..."
                   value="<?= htmlspecialchars($keyword ?? '') ?>">
            <button class="btn btn-sm btn-primary">
                <i class="fas fa-search me-1"></i> Search
            </button>
            <?php if (!empty($keyword)): ?>
            <a href="<?= APP_URL ?>/users" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                        No users found.
                    </td>
                </tr>
            <?php else: foreach ($users as $u): ?>
                <tr>
                    <td class="text-muted small"><?= $u['id'] ?></td>
                    <td class="fw-semibold">
                        <?= htmlspecialchars($u['username']) ?>
                        <?php if (($u['is_super_admin'] ?? 0) == 1): ?>
                            <span class="badge bg-warning text-dark ms-1" title="Super Admin - Cannot be deleted">
                                <i class="fas fa-crown"></i> Super
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($u['full_name'] ?? '—') ?></td>
                    <td class="small"><?= htmlspecialchars($u['email']) ?></td>
                    <td class="small"><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
                    <td>
                        <span class="badge bg-<?= $u['role'] === 'admin' ? 'danger' : 'secondary' ?> badge-role">
                            <?= $u['role'] === 'admin'
                                ? '<i class="fas fa-shield-alt me-1"></i>Admin'
                                : '<i class="fas fa-user me-1"></i>Customer' ?>
                        </span>
                    </td>
                    <td class="small text-muted">
                        <?= date('d M Y', strtotime($u['created_at'])) ?>
                    </td>
                    <td>
                        <a href="<?= APP_URL ?>/users/<?= $u['id'] ?>/edit"
                           class="btn btn-sm btn-outline-primary me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php if (($u['is_super_admin'] ?? 0) == 1): ?>
                            <!-- Super admin - hawezi kufutwa -->
                            <button class="btn btn-sm btn-outline-warning" disabled
                                    title="Super Admin cannot be deleted">
                                <i class="fas fa-crown"></i>
                            </button>
                        <?php else: ?>
                            <a href="<?= APP_URL ?>/users/<?= $u['id'] ?>/delete"
                               class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>