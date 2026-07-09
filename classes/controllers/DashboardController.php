<?php
/**
 * DashboardController (OOP: Inheritance, Polymorphism)
 */
class DashboardController extends Controller {

    private Product $productModel;
    private Sale    $saleModel;
    private User    $userModel;

    public function __construct() {
        parent::__construct();
        $this->productModel = new Product();
        $this->saleModel    = new Sale();
        $this->userModel    = new User();
    }

    public function index(): void {
        $this->requireLogin();

        $today   = date('Y-m-d');
        $isAdmin = $this->currentUserRole() === 'admin';
        $userId  = $this->currentUserId();

        // Admin anaona summary ya system yote, user anaona yake tu
        if ($isAdmin) {
            $summary     = $this->saleModel->getDailySummary($today);
            $recentSales = $this->saleModel->getRecent(5);
        } else {
            $summary     = $this->saleModel->getDailySummaryByUser($today, $userId);
            $recentSales = $this->saleModel->getRecentByUser(5, $userId);
        }

        $this->view->assign('flash',           $this->getFlash());
        $this->view->assign('totalProducts',   $this->productModel->count());
        $this->view->assign('totalSalesToday', $summary['total_transactions'] ?? 0);
        $this->view->assign('revenueToday',    $summary['total_revenue'] ?? 0);
        $this->view->assign('lowStock',        $this->productModel->getLowStock());
        $this->view->assign('recentSales',     $recentSales);
        $this->view->assign('topProducts',     $this->saleModel->getTopProducts(5));
        $this->view->assign('isAdmin',         $isAdmin);
        $this->view->render('dashboard/index');
    }
}