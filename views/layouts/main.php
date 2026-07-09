<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> <?= isset($page_title) ? '— '.$page_title : '' ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css">
    <style>
        :root { --sidebar-width:240px; }
        body { background:#f1f5f9; font-family:'Segoe UI',sans-serif; }
        .sidebar {
            width:var(--sidebar-width); min-height:100vh;
            background:#1e2a3a; position:fixed; top:0; left:0; z-index:100; overflow-y:auto;
        }
        .sidebar .logo-wrap { padding:14px 16px; border-bottom:1px solid #2d3e50; }
        .sidebar .logo-wrap img { height:36px; width:auto; max-width:100%; }
        .sidebar .nav-link { color:#adb5bd; padding:10px 20px; transition:all .2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color:#fff; background:rgba(255,255,255,.08); }
        .sidebar .nav-link i { width:20px; }
        .sidebar .section-label { font-size:.7rem; color:#6c757d; text-transform:uppercase;
            letter-spacing:.08em; padding:16px 20px 4px; }
        .main-content { margin-left:var(--sidebar-width); min-height:100vh; }
        .topbar { background:#fff; border-bottom:1px solid #e2e8f0; padding:10px 24px;
            display:flex; align-items:center; justify-content:space-between; }
        .topbar .logo-mobile img { height:28px; }
        .content-area { padding:24px; }
        .card { border:none; border-radius:12px; box-shadow:0 1px 6px rgba(0,0,0,.07); }
        .stat-card { border-left:4px solid var(--bs-primary); }
        .badge-role { font-size:.7rem; padding:3px 8px; border-radius:20px; }
        .product-img-zoom { cursor:zoom-in; transition:transform .2s; }
        .product-img-zoom:hover { transform:scale(1.04); }
        @media(max-width:768px){
            .sidebar { transform:translateX(-100%); transition:.3s; }
            .sidebar.open { transform:translateX(0); }
            .main-content { margin-left:0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav class="sidebar">
    <div class="logo-wrap">
        <img src="<?= APP_URL ?>/assets/images/logo.svg" alt="<?= APP_NAME ?> Logo">
    </div>

    <ul class="nav flex-column mt-2">

        <!-- Dashboard -->
        <li class="nav-item">
            <a href="<?= APP_URL ?>/dashboard"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'dashboard')!==false?'active':'' ?>">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
            </a>
        </li>

        <!-- Inventory -->
        <div class="section-label">Inventory</div>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/products"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/products')!==false?'active':'' ?>">
                <i class="fas fa-box me-2"></i>Products
            </a>
        </li>
        <?php if(($_SESSION['user_role']??'')==='admin'): ?>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/categories"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/categories')!==false?'active':'' ?>">
                <i class="fas fa-tags me-2"></i>Categories
            </a>
        </li>
        <?php endif; ?>

        <!-- Sales -->
        <div class="section-label">Sales</div>
        <?php if(($_SESSION['user_role']??'') !== 'admin'): ?>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/sales/new"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/sales/new')!==false?'active':'' ?>">
                <i class="fas fa-plus-circle me-2"></i>New Sale
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/sales"
               class="nav-link <?= (strpos($_SERVER['REQUEST_URI'],'/sales')!==false&&strpos($_SERVER['REQUEST_URI'],'/sales/new')===false)?'active':'' ?>">
                <i class="fas fa-receipt me-2"></i>
                <?= ($_SESSION['user_role']??'')==='admin' ? 'Sales History' : 'My Purchases' ?>
            </a>
        </li>

        <!-- Bookings -->
        <div class="section-label">Bookings</div>
        <?php if(($_SESSION['user_role']??'') !== 'admin'): ?>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/bookings/new"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/bookings/new')!==false?'active':'' ?>">
                <i class="fas fa-calendar-plus me-2"></i>New Booking
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/bookings"
               class="nav-link <?= (strpos($_SERVER['REQUEST_URI'],'/bookings')!==false&&strpos($_SERVER['REQUEST_URI'],'/bookings/new')===false)?'active':'' ?>">
                <i class="fas fa-calendar-check me-2"></i>
                <?= ($_SESSION['user_role']??'')==='admin' ? 'All Bookings' : 'My Bookings' ?>
            </a>
        </li>

        <!-- Admin Section - inaonekana kwa admin wote -->
        <?php if(($_SESSION['user_role']??'')==='admin'): ?>
        <div class="section-label">Admin</div>

        <!-- Manage Users - super admin peke yake -->
        <?php if(!empty($_SESSION['is_super_admin']) && $_SESSION['is_super_admin'] == 1): ?>
        <li class="nav-item">
            <a href="<?= APP_URL ?>/users"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/users')!==false?'active':'' ?>">
                <i class="fas fa-users-cog me-2"></i>Manage Users
            </a>
        </li>
        <?php endif; ?>

        <!-- Activity Logs - admin wote wanaona -->
        <li class="nav-item">
            <a href="<?= APP_URL ?>/activity-logs"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/activity-logs')!==false?'active':'' ?>">
                <i class="fas fa-history me-2"></i>Activity Logs
            </a>
        </li>

        <!-- Reports - admin wote wanaona -->
        <li class="nav-item">
            <a href="<?= APP_URL ?>/reports"
               class="nav-link <?= strpos($_SERVER['REQUEST_URI'],'/reports')!==false?'active':'' ?>">
                <i class="fas fa-chart-bar me-2"></i>Reports
            </a>
        </li>

        <?php endif; ?>

    </ul>
</nav>

<!-- Main Content  -->
<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-secondary d-md-none" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="logo-mobile d-md-none">
                <img src="<?= APP_URL ?>/assets/images/logo.svg" alt="Logo">
            </div>
            <div class="fw-semibold text-secondary d-none d-md-block">
                <?= isset($page_title) ? htmlspecialchars($page_title) : '' ?>
            </div>
        </div>
        <div class="dropdown">
            <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle me-1"></i>
                <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
                <?php if(!empty($_SESSION['is_super_admin']) && $_SESSION['is_super_admin'] == 1): ?>
                    <span class="badge bg-warning text-dark badge-role ms-1">
                        <i class="fas fa-crown me-1"></i>Super Admin
                    </span>
                <?php else: ?>
                    <span class="badge bg-<?= ($_SESSION['user_role']??'')==='admin'?'danger':'secondary' ?> badge-role ms-1">
                        <?= htmlspecialchars($_SESSION['user_role'] ?? 'user') ?>
                    </span>
                <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= APP_URL ?>/auth/logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a></li>
            </ul>
        </div>
    </div>

    <div class="content-area">
        <?php if(isset($flash) && $flash): ?>
            <div class="alert alert-<?= $flash['type']==='success'?'success':'danger' ?> alert-dismissible fade show">
                <?= htmlspecialchars($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php echo $content; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
<script>
    lightbox.option({ resizeDuration:200, wrapAround:true, albumLabel:'Image %1 of %2' });
    document.getElementById('sidebarToggle')?.addEventListener('click',()=>{
        document.querySelector('.sidebar').classList.toggle('open');
    });
</script>
</body>
</html>