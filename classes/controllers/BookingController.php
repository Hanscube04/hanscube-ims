<?php
/**
 * BookingController (OOP: Inheritance, Polymorphism)
 * Handles product pre-orders / bookings.
 * - User: can create, view own bookings, cancel own bookings
 * - Admin: can view all bookings, cancel any booking
 */
class BookingController extends Controller {

    private Booking $bookingModel;
    private Product $productModel;

    public function __construct() {
        parent::__construct();
        $this->bookingModel = new Booking();
        $this->productModel = new Product();
        // Auto-expire old bookings on every request
        $this->bookingModel->expireOldBookings();
    }

    //New booking form 
    public function create(): void {
        $this->requireLogin();

        // Pre-fill product if coming from product detail page
        $preProductId = (int) ($_GET['product_id'] ?? 0);
        $preProduct   = $preProductId ? $this->productModel->find($preProductId) : null;
        $products     = $this->productModel->findAll(['quantity > 0' => null], 'name ASC');
        // Get all products with stock > 0
        $sql      = "SELECT * FROM products WHERE quantity > 0 ORDER BY name ASC";
        $products = $this->bookingModel->db->query($sql, [])->fetchAll();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $phone = trim($_POST['customer_phone'] ?? '');
                if (!empty($phone) && !preg_match('/^\+\d{7,15}$/', $phone)) {
                    throw new InvalidArgumentException('Namba ya simu si sahihi. Lazima iwe na country code.');
                }

                $data = [
                    'user_id'        => $this->currentUserId(),
                    'product_id'     => (int) ($_POST['product_id'] ?? 0),
                    'quantity'       => max(1, (int) ($_POST['quantity'] ?? 1)),
                    'customer_name'  => trim($_POST['customer_name']  ?? ''),
                    'customer_phone' => $phone,
                    'notes'          => trim($_POST['notes'] ?? ''),
                ];

                if (empty($data['customer_name'])) {
                    throw new InvalidArgumentException('Jina la mteja linahitajika.');
                }
                if ($data['product_id'] <= 0) {
                    throw new InvalidArgumentException('Tafadhali chagua bidhaa.');
                }

                $bookingId = $this->bookingModel->createBooking($data);
                $this->flash('success',
                    "Booking #$bookingId imerekodiwa! Itadumu kwa masaa 72. Kamilisha malipo ndani ya muda huo."
                );
                $this->redirect('bookings/' . $bookingId);

            } catch (Exception $e) {
                $this->view->assign('error', $e->getMessage());
            }
        }

        $this->view->assign('products',   $products);
        $this->view->assign('preProduct', $preProduct);
        $this->view->render('bookings/create');
    }

    //My bookings list
    public function index(): void {
        $this->requireLogin();

        $isAdmin = $this->currentUserRole() === 'admin';

        if ($isAdmin) {
            $bookings = $this->bookingModel->getAllWithDetails();
        } else {
            $bookings = $this->bookingModel->getByUser($this->currentUserId());
        }

        $this->view->assign('flash',    $this->getFlash());
        $this->view->assign('bookings', $bookings);
        $this->view->assign('isAdmin',  $isAdmin);
        $this->view->render('bookings/index');
    }

    // Booking detail 
    public function detail(int $id): void {
        $this->requireLogin();

        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            $this->flash('error', 'Booking haikupatikana.');
            $this->redirect('bookings');
        }

        // User can only see their own booking
        if ($this->currentUserRole() !== 'admin' && $booking['user_id'] != $this->currentUserId()) {
            $this->flash('error', 'Huna ruhusa kuona booking hii.');
            $this->redirect('bookings');
        }

        // Get product info
        $product = $this->productModel->findWithCategory((int) $booking['product_id']);

        $this->view->assign('flash',   $this->getFlash());
        $this->view->assign('booking', $booking);
        $this->view->assign('product', $product);
        $this->view->render('bookings/detail');
    }

    // Cancel booking 
    public function cancel(int $id): void {
        $this->requireLogin();

        try {
            $this->bookingModel->cancelBooking($id, $this->currentUserId());
            $this->flash('success', 'Booking imefutwa. Bidhaa imerudishwa kwenye stock.');
        } catch (Exception $e) {
            $this->flash('error', $e->getMessage());
        }
        $this->redirect('bookings');
    }
}
