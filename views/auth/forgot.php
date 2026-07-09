<?php $page_title = 'Forgot Password'; ?>

<div class="text-center mb-4">
    <i class="fas fa-key fa-3x text-warning mb-3"></i>
    <h4 class="fw-bold">Forgot Password</h4>
    <p class="text-muted small">
        <?= ($step ?? 'email') === 'email'
            ? 'Enter your email to find your account.'
            : 'Answer your security question to continue.' ?>
    </p>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if (($step ?? 'email') === 'email'): ?>
<!--  Step 1: Enter Email  -->
<form method="POST" action="<?= APP_URL ?>/auth/forgot">
    <input type="hidden" name="step" value="email">
    <div class="mb-3">
        <label class="form-label fw-semibold">Email Address</label>
        <input type="email" name="email" class="form-control"
               placeholder="Enter your registered email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </div>
    <button type="submit" class="btn btn-warning w-100 fw-bold">
        <i class="fas fa-search me-2"></i>Find My Account
    </button>
</form>

<?php else: ?>
<!-- Step 2: Answer Security Question  -->
<form method="POST" action="<?= APP_URL ?>/auth/forgot">
    <input type="hidden" name="step"      value="answer">
    <input type="hidden" name="user_id"   value="<?= (int) $user_id ?>">
    <input type="hidden" name="email"     value="<?= htmlspecialchars($email ?? '') ?>">
    <input type="hidden" name="question"  value="<?= htmlspecialchars($question ?? '') ?>">

    <div class="mb-3">
        <label class="form-label fw-semibold">Security Question</label>
        <div class="form-control bg-light">
            <i class="fas fa-question-circle text-primary me-2"></i>
            <?= htmlspecialchars($question ?? '') ?>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Your Answer</label>
        <input type="text" name="security_answer" class="form-control"
               placeholder="Enter your answer" required autofocus>
        <small class="text-muted">Answer is not case-sensitive</small>
    </div>

    <button type="submit" class="btn btn-warning w-100 fw-bold">
        <i class="fas fa-unlock me-2"></i>Verify Answer
    </button>
</form>
<?php endif; ?>

<hr class="my-4">
<div class="text-center">
    <a href="<?= APP_URL ?>/auth/login" class="text-decoration-none">
        <i class="fas fa-arrow-left me-1"></i> Back to Login
    </a>
</div>