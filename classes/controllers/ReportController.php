<?php
/**
 * ReportController (OOP: Inheritance, Polymorphism)
 * Generates Profit/Loss, Monthly, and Company Overview reports.
 */
class ReportController extends Controller {

    private Sale    $saleModel;
    private Product $productModel;

    public function __construct() {
        parent::__construct();
        $this->saleModel    = new Sale();
        $this->productModel = new Product();
    }

    public function index(): void {
        $this->requireAdmin();

        $year  = (int) ($_GET['year']  ?? date('Y'));
        $month = (int) ($_GET['month'] ?? date('m'));

        // Monthly report data 
        $dailyBreakdown   = $this->saleModel->getMonthlySummary($year, $month);
        $monthRevenue     = (float) array_sum(array_column($dailyBreakdown, 'revenue'));
        $monthTxns        = (int)   array_sum(array_column($dailyBreakdown, 'transactions'));
        $avgOrderValue    = $monthTxns > 0 ? $monthRevenue / $monthTxns : 0;
        $paymentBreakdown = $this->saleModel->getPaymentBreakdown($year, $month);

        //  Profit & Loss data 
        $plDetails    = $this->saleModel->getProfitLoss($year, $month);
        $totalRevenue = (float) array_sum(array_column($plDetails, 'total_revenue'));
        $totalCost    = (float) array_sum(array_column($plDetails, 'total_cost'));
        $totalProfit  = $totalRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? round(($totalProfit / $totalRevenue) * 100, 1) : 0;

        // Month-over-month growth
        $prevMonth     = $month === 1 ? 12 : $month - 1;
        $prevYear      = $month === 1 ? $year - 1 : $year;
        $prevRevenue   = $this->saleModel->getMonthRevenue($prevYear, $prevMonth);
        $revenueGrowth = $prevRevenue > 0
            ? round((($monthRevenue - $prevRevenue) / $prevRevenue) * 100, 1)
            : 0;

        //  Company Overview / Trend data 
        $yearlyTrend   = $this->saleModel->getYearlyTrend($year);
        $allTime       = $this->saleModel->getAllTimeTotals();
        $bestMonth     = $this->saleModel->getBestMonth($year);
        $topProducts   = $this->saleModel->getTopProducts(5);
        $lowStock      = $this->productModel->getLowStock(10);
        $totalProducts = $this->productModel->count();

        // Inventory value
        $invResult      = $this->saleModel->db->query(
            "SELECT COALESCE(SUM(quantity * buying_price), 0) AS iv FROM products"
        )->fetch();
        $inventoryValue = (float) ($invResult['iv'] ?? 0);

        // Build full 12-month trend array
        $trendByMonth = [];
        foreach ($yearlyTrend as $row) {
            $trendByMonth[(int)$row['month']] = $row;
        }
        $fullTrend = [];
        for ($m = 1; $m <= 12; $m++) {
            $fullTrend[] = [
                'month'        => $m,
                'month_name'   => date('M', mktime(0,0,0,$m,1,$year)),
                'transactions' => (int)   ($trendByMonth[$m]['transactions'] ?? 0),
                'revenue'      => (float) ($trendByMonth[$m]['revenue']      ?? 0),
            ];
        }

        // Admin wote wanaweza kuprint 
        $canPrint = ($_SESSION['user_role'] ?? '') === 'admin'; // ← mabadiliko hapa

        // Assign to view 
        $this->view->assign('year',            $year);
        $this->view->assign('month',           $month);
        $this->view->assign('canPrint',        $canPrint);

        // Monthly
        $this->view->assign('dailyBreakdown',  $dailyBreakdown);
        $this->view->assign('monthRevenue',    $monthRevenue);
        $this->view->assign('monthTxns',       $monthTxns);
        $this->view->assign('avgOrderValue',   $avgOrderValue);
        $this->view->assign('paymentBreakdown',$paymentBreakdown);
        $this->view->assign('revenueGrowth',   $revenueGrowth);
        $this->view->assign('prevRevenue',     $prevRevenue);

        // P&L
        $this->view->assign('plDetails',    $plDetails);
        $this->view->assign('totalRevenue', $totalRevenue);
        $this->view->assign('totalCost',    $totalCost);
        $this->view->assign('totalProfit',  $totalProfit);
        $this->view->assign('profitMargin', $profitMargin);

        // Overview
        $this->view->assign('fullTrend',      $fullTrend);
        $this->view->assign('allTime',        $allTime);
        $this->view->assign('bestMonth',      $bestMonth);
        $this->view->assign('topProducts',    $topProducts);
        $this->view->assign('lowStock',       $lowStock);
        $this->view->assign('totalProducts',  $totalProducts);
        $this->view->assign('inventoryValue', $inventoryValue);

        $this->view->render('reports/index');
    }
}