<?php $page_title = 'Activity Logs'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-history me-2 text-primary"></i>Activity Logs
    </h5>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" action="<?= APP_URL ?>/activity-logs" class="d-flex gap-2 flex-wrap">
            <input type="text" name="search" class="form-control form-control-sm"
                   style="max-width:250px"
                   placeholder="Search by user, action, description..."
                   value="<?= htmlspecialchars($keyword ?? '') ?>">
            <select name="module" class="form-select form-select-sm" style="max-width:160px">
                <option value="">All Modules</option>
                <option value="Auth"       <?= ($module ?? '') === 'Auth'       ? 'selected' : '' ?>>Auth</option>
                <option value="Users"      <?= ($module ?? '') === 'Users'      ? 'selected' : '' ?>>Users</option>
                <option value="Products"   <?= ($module ?? '') === 'Products'   ? 'selected' : '' ?>>Products</option>
                <option value="Categories" <?= ($module ?? '') === 'Categories' ? 'selected' : '' ?>>Categories</option>
                <option value="Sales"      <?= ($module ?? '') === 'Sales'      ? 'selected' : '' ?>>Sales</option>
                <option value="Bookings"   <?= ($module ?? '') === 'Bookings'   ? 'selected' : '' ?>>Bookings</option>
            </select>
            <button class="btn btn-sm btn-primary">
                <i class="fas fa-search me-1"></i> Filter
            </button>
            <?php if (!empty($keyword) || !empty($module)): ?>
            <a href="<?= APP_URL ?>/activity-logs" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-times me-1"></i> Clear
            </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Admin</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Description</th>
                    <th>IP Address</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="fas fa-history fa-2x mb-2 d-block"></i>
                        No activity logs found.
                    </td>
                </tr>
            <?php else: foreach ($logs as $log): ?>
                <tr>
                    <td class="text-muted small"><?= $log['id'] ?></td>
                    <td>
                        <span class="fw-semibold">
                            <i class="fas fa-user-circle me-1 text-primary"></i>
                            <?= htmlspecialchars($log['username']) ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $actionColors = [
                            'CREATE' => 'success',
                            'UPDATE' => 'primary',
                            'DELETE' => 'danger',
                            'LOGIN'  => 'info',
                            'LOGOUT' => 'secondary',
                        ];
                        $actionIcons = [
                            'CREATE' => 'fa-plus-circle',
                            'UPDATE' => 'fa-edit',
                            'DELETE' => 'fa-trash',
                            'LOGIN'  => 'fa-sign-in-alt',
                            'LOGOUT' => 'fa-sign-out-alt',
                        ];
                        $color = $actionColors[$log['action']] ?? 'dark';
                        $icon  = $actionIcons[$log['action']]  ?? 'fa-circle';
                        ?>
                        <span class="badge bg-<?= $color ?>">
                            <i class="fas <?= $icon ?> me-1"></i>
                            <?= htmlspecialchars($log['action']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">
                            <?= htmlspecialchars($log['module']) ?>
                        </span>
                    </td>
                    <td class="small"><?= htmlspecialchars($log['description']) ?></td>
                    <td class="small text-muted"><?= htmlspecialchars($log['ip_address'] ?? '—') ?></td>
                    <td class="small text-muted">
                        <?= date('d M Y, H:i:s', strtotime($log['created_at'])) ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<?php if ($total > $limit): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center pagination-sm">
            <?php for ($i = 1; $i <= ceil($total / $limit); $i++): ?>
                <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>