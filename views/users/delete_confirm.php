<?php $page_title = 'Delete User'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">
        <i class="fas fa-user-times me-2 text-danger"></i>Delete User
    </h5>
</div>

<div class="card border-danger" style="max-width:500px;">
    <div class="card-header bg-danger text-white fw-semibold">
        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
    </div>
    <div class="card-body">
        <p>Unajua kufuta user huyu?</p>
        <table class="table table-sm mb-4">
            <tr><th>Username</th><td><?= htmlspecialchars($user['username']) ?></td></tr>
            <tr><th>Email</th><td><?= htmlspecialchars($user['email']) ?></td></tr>
            <tr><th>Role</th><td><?= htmlspecialchars($user['role']) ?></td></tr>
        </table>
        <div class="alert alert-warning small">
            <i class="fas fa-exclamation-circle me-1"></i>
            Hatua hii haiwezi kurudishwa. Sales na bookings za user huyu zitabaki kwenye mfumo.
        </div>
        <form method="POST" action="<?= APP_URL ?>/users/<?= $user['id'] ?>/delete">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash me-1"></i> Yes, Delete
                </button>
                <a href="<?= APP_URL ?>/users" class="btn btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>