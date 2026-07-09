<?php $page_title = 'Reset Password'; ?>

<div class="text-center mb-4">
    <i class="fas fa-lock-open fa-3x text-success mb-3"></i>
    <h4 class="fw-bold">Reset Password</h4>
    <p class="text-muted small">
        Hello <strong><?= htmlspecialchars($user['username']) ?></strong>,
        choose a new password below.
    </p>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= APP_URL ?>/auth/reset/<?= htmlspecialchars($token) ?>">
    <div class="mb-3">
        <label class="form-label fw-semibold">New Password</label>
        <input type="password" name="password" class="form-control"
               placeholder="Minimum 6 characters" minlength="6" required>
    </div>
    <div class="mb-4">
        <label class="form-label fw-semibold">Confirm New Password</label>
        <input type="password" name="password_confirm" class="form-control"
               placeholder="Repeat new password" minlength="6" required>
    </div>
    <button type="submit" class="btn btn-success w-100 fw-bold">
        <i class="fas fa-save me-2"></i>Save New Password
    </button>
</form>

<hr class="my-4">
<div class="text-center">
    <a href="<?= APP_URL ?>/auth/login" class="text-decoration-none">
        <i class="fas fa-arrow-left me-1"></i> Back to Login
    </a>
</div>