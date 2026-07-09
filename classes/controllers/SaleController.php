<?php
/**
 * SaleController (OOP: Inheritance, Polymorphism)
 * - Admin: sees ALL sales, cannot create new sales
 * - User: sees ONLY their own sales, can create new sales
 */
class SaleController extends Controller {

    private Sale    $saleModel;
    private Product $productModel;

    public function __construct() {
        parent::__construct();
        $this->saleModel    = new Sale();
        $this->productModel = new Product();
    }

    //  New Sale (POS) 

    public function create(): void {
        $this->requireLogin();

        if ($this->currentUserRole() === 'admin') {
            $this->flash('error', 'Admins cannot create sales. This action is for customers only.');
            $this->redirect('sales');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $productIds = $_POST['product_id'] ?? [];
                $quantities = $_POST['quantity']    ?? [];
                $unitPrices = $_POST['unit_price']  ?? [];

                if (empty($productIds)) {
                    throw new InvalidArgumentException('Ongeza bidhaa angalau moja.');
                }

                $items       = [];
                $totalAmount = 0;
                $itemNames   = []; // kwa logging

                foreach ($productIds as $i => $pid) {
                    $pid   = (int) $pid;
                    $qty   = (int)   ($quantities[$i] ?? 0);
                    $price = (float) ($unitPrices[$i] ?? 0);
                    if ($pid <= 0 || $qty <= 0) continue;

                    $subtotal     = $qty * $price;
                    $totalAmount += $subtotal;
                    $items[]      = [
                        'product_id' => $pid,
                        'quantity'   => $qty,
                        'unit_price' => $price,
                        'subtotal'   => $subtotal,
                    ];

                    // Pata jina la product kwa log
                    $prod = $this->productModel->find($pid);
                    if ($prod) {
                        $itemNames[] = "{$prod['name']} x{$qty}";
                    }
                }

                if (empty($items)) {
                    throw new InvalidArgumentException('Hakuna bidhaa sahihi kwenye mauzo.');
                }

                $phone = trim($_POST['customer_phone'] ?? '');
                if (!empty($phone) && !preg_match('/^\+\d{7,15}$/', $phone)) {
                    throw new InvalidArgumentException('Namba ya simu si sahihi. Lazima iwe na country code, mfano +255XXXXXXXXX');
                }

                $customerName = trim($_POST['customer_name'] ?? '');
                $saleData = [
                    'user_id'        => $this->currentUserId(),
                    'customer_name'  => $customerName,
                    'customer_phone' => $phone,
                    'total_amount'   => $totalAmount,
                    'payment_method' => $_POST['payment_method'] ?? 'cash',
                    'notes'          => trim($_POST['notes'] ?? ''),
                    'sale_date'      => date('Y-m-d H:i:s'),
                ];

                $saleId = $this->saleModel->createSale($saleData, $items);

                // Log sale
                $this->logActivity(
                    'CREATE',
                    'Sales',
                    "New sale #$saleId recorded. Customer: '{$customerName}', Items: " .
                    implode(', ', $itemNames) .
                    ", Total: TZS " . number_format($totalAmount, 0) .
                    ", Payment: {$saleData['payment_method']}."
                );

                $this->flash('success', "Sale #$saleId imerekodiwa. Jumla: TZS " . number_format($totalAmount, 0));
                $this->redirect('sales/' . $saleId);

            } catch (Exception $e) {
                $this->view->assign('error', $e->getMessage());
            }
        }

        $products = $this->productModel->findAll([], 'name ASC');
        $this->view->assign('products', $products);
        $this->view->render('sales/create');
    }

    // Sales list 

    public function index(): void {
        $this->requireLogin();

        $isAdmin = $this->currentUserRole() === 'admin';
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $limit   = 15;
        $offset  = ($page - 1) * $limit;
        $enc     = new EncryptionHelper();

        if ($isAdmin) {
            $sql   = "SELECT s.*, u.username AS cashier
                      FROM sales s JOIN users u ON s.user_id = u.id
                      ORDER BY s.sale_date DESC
                      LIMIT ? OFFSET ?";
            $sales = $this->saleModel->db->query($sql, [$limit, $offset])->fetchAll();
            $total = $this->saleModel->count();
        } else {
            $sql   = "SELECT s.*, u.username AS cashier
                      FROM sales s JOIN users u ON s.user_id = u.id
                      WHERE s.user_id = ?
                      ORDER BY s.sale_date DESC
                      LIMIT ? OFFSET ?";
            $sales = $this->saleModel->db->query($sql, [$this->currentUserId(), $limit, $offset])->fetchAll();
            $total = $this->saleModel->count(['user_id' => $this->currentUserId()]);
        }

        $sales = $enc->decryptRows($sales, ['customer_name', 'customer_phone']);

        $this->view->assign('flash',   $this->getFlash());
        $this->view->assign('sales',   $sales);
        $this->view->assign('total',   $total);
        $this->view->assign('page',    $page);
        $this->view->assign('limit',   $limit);
        $this->view->assign('isAdmin', $isAdmin);
        $this->view->render('sales/index');
    }

    // Sale detail / receipt

    public function detail(int $id): void {
        $this->requireLogin();

        $sale = $this->saleModel->getWithItems($id);
        if (!$sale) {
            $this->flash('error', 'Sale record not found.');
            $this->redirect('sales');
        }

        if ($this->currentUserRole() !== 'admin' && $sale['user_id'] != $this->currentUserId()) {
            $this->flash('error', 'Huna ruhusa kuona record hii.');
            $this->redirect('sales');
        }

        $this->view->assign('flash', $this->getFlash());
        $this->view->assign('sale',  $sale);
        $this->view->render('sales/detail');
    }
}