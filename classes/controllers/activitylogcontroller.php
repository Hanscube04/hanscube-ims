<?php
/**
 * ActivityLogController (OOP: Inheritance)
 * Admin-only - view all system activity logs.
 */
class ActivityLogController extends Controller {

    private ActivityLog $logModel;

    public function __construct() {
        parent::__construct();
        $this->logModel = new ActivityLog();
    }

    public function index(): void {
        $this->requireAdmin();

        $keyword = trim($_GET['search']  ?? '');
        $module  = trim($_GET['module']  ?? '');
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $limit   = 20;
        $offset  = ($page - 1) * $limit;

        if ($keyword) {
            $logs  = $this->logModel->search($keyword);
            $total = count($logs);
        } elseif ($module) {
            $logs  = $this->logModel->getByModule($module);
            $total = count($logs);
        } else {
            $logs  = $this->logModel->getAllLogs($limit, $offset);
            $total = $this->logModel->countAll();
        }

        $this->view->assign('flash',   $this->getFlash());
        $this->view->assign('logs',    $logs);
        $this->view->assign('total',   $total);
        $this->view->assign('page',    $page);
        $this->view->assign('limit',   $limit);
        $this->view->assign('keyword', $keyword);
        $this->view->assign('module',  $module);
        $this->view->render('activity_logs/index');
    }
}