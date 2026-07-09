<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { background:linear-gradient(135deg,#1a56db 0%,#1e2a3a 100%); min-height:100vh; display:flex; align-items:center; }
        .auth-card { border:none; border-radius:16px; box-shadow:0 20px 60px rgba(0,0,0,.3); }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <!-- Logo on auth pages -->
            <div class="text-center mb-4">
                <img src="<?= APP_URL ?>/assets/images/logo.svg" alt="<?= APP_NAME ?>" style="height:48px;">
                <div class="text-white-50 small mt-2">Small Business Inventory & Sales System</div>
            </div>

            <?php if(isset($flash) && $flash): ?>
                <div class="alert alert-<?= $flash['type']==='success'?'success':'danger' ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <div class="card auth-card p-4">
                <?php echo $content; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
