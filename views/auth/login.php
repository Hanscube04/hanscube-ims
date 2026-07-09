<?php $page_title = 'Login'; ?>
<h5 class="fw-bold mb-4 text-center"><i class="fas fa-sign-in-alt me-2 text-primary"></i>Sign In</h5>

<?php if (isset($flash) && $flash): ?>
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> py-2">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger py-2">
        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" action="<?= APP_URL ?>/auth/login" novalidate>
    <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="you@example.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="••••••" required>
        </div>
    </div>

    <!-- Forgot Password Link -->
    <div class="text-end mb-4">
        <a href="<?= APP_URL ?>/auth/forgot" class="text-decoration-none text-warning small">
            <i class="fas fa-key me-1"></i> Forgot Password?
        </a>
    </div>

    <button class="btn btn-primary w-100 py-2 fw-semibold">
        <i class="fas fa-sign-in-alt me-2"></i>Sign In
    </button>
</form>

<hr class="my-3">
<p class="text-center text-muted mb-0">
    Don't have an account? <a href="<?= APP_URL ?>/auth/register">Register here</a>
</p>