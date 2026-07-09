<?php
/**
 * ProductController (OOP: Inheritance, Polymorphism)
 * Full CRUD for inventory products — admin only for write operations.
 */
class ProductController extends Controller {

    private Product     $productModel;
    private Category    $categoryModel;
    private ImageHelper $imageHelper;

    public function __construct() {
        parent::__construct();
        $this->productModel  = new Product();
        $this->categoryModel = new Category();
        $this->imageHelper   = new ImageHelper();
    }

    // List / Search 

    public function index(): void {
        $this->requireLogin();

        $page     = max(1, (int) ($_GET['page']     ?? 1));
        $limit    = 10;
        $offset   = ($page - 1) * $limit;
        $category = $_GET['category'] ?? '';
        $search   = trim($_GET['search'] ?? '');

        if ($search !== '') {
            $products = $this->productModel->search($search, $category);
            $total    = count($products);
            $products = array_slice($products, $offset, $limit);
        } else {
            $total    = $this->productModel->count($category ? ['category_id' => $category] : []);
            $products = $this->productModel->getPaginated($limit, $offset, $category);
        }

        $this->view->assign('flash',      $this->getFlash());
        $this->view->assign('products',   $products);
        $this->view->assign('categories', $this->categoryModel->getAll());
        $this->view->assign('total',      $total);
        $this->view->assign('page',       $page);
        $this->view->assign('limit',      $limit);
        $this->view->assign('search',     $search);
        $this->view->assign('category',   $category);
        $this->view->assign('userRole',   $this->currentUserRole());
        $this->view->render('products/index');
    }

    // Create

    public function create(): void {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->extractProductData();
                $this->validateProduct($data);

                if (!empty($_FILES['image']['name'])) {
                    $data['image'] = $this->imageHelper->upload($_FILES['image']);
                }

                $id = $this->productModel->create($data);
                $this->logActivity(
                    'CREATE',
                    'Products',
                    "Added new product '{$data['name']}' (SKU: {$data['sku']}, Qty: {$data['quantity']}, Price: TZS {$data['selling_price']})."
                );
                $this->flash('success', 'Product added successfully.');
                $this->redirect('products');

            } catch (Exception $e) {
                $this->view->assign('error', $e->getMessage());
                $this->view->assign('old',   $_POST);
            }
        }

        $this->view->assign('categories', $this->categoryModel->getAll());
        $this->view->render('products/create');
    }

    // Edit 

    public function edit(int $id): void {
        $this->requireAdmin();

        $product = $this->productModel->find($id);
        if (!$product) {
            $this->flash('error', 'Product not found.');
            $this->redirect('products');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = $this->extractProductData();
                $this->validateProduct($data);

                if (!empty($_FILES['image']['name'])) {
                    if (!empty($product['image'])) {
                        $this->imageHelper->delete($product['image']);
                    }
                    $data['image'] = $this->imageHelper->upload($_FILES['image']);
                }

                if (!empty($_POST['remove_image']) && empty($_FILES['image']['name'])) {
                    $this->imageHelper->delete($product['image'] ?? '');
                    $data['image'] = '';
                }

                $this->productModel->update($id, $data);
                $this->logActivity(
                    'UPDATE',
                    'Products',
                    "Updated product '{$product['name']}' (ID: {$id}) → Name: '{$data['name']}', SKU: {$data['sku']}, Qty: {$data['quantity']}, Price: TZS {$data['selling_price']}."
                );
                $this->flash('success', 'Product updated successfully.');
                $this->redirect('products');

            } catch (Exception $e) {
                $this->view->assign('error',   $e->getMessage());
                $this->view->assign('product', array_merge($product, $_POST));
            }
        }

        $this->view->assign('product',    $product);
        $this->view->assign('categories', $this->categoryModel->getAll());
        $this->view->render('products/edit');
    }

    //Delete 

    public function delete(int $id): void {
        $this->requireAdmin();

        $product = $this->productModel->find($id);
        if (!$product) {
            $this->flash('error', 'Product not found.');
            $this->redirect('products');
            return;
        }

        $salesCount = $this->productModel->db->query(
            "SELECT COUNT(*) as total FROM sale_items WHERE product_id = ?", [$id]
        )->fetch();

        if ((int)($salesCount['total'] ?? 0) > 0) {
            $this->flash('error',
                'Cannot delete "' . $product['name'] . '" because it has ' .
                $salesCount['total'] . ' sale record(s) linked to it. ' .
                'You can set its stock to 0 instead.'
            );
            $this->redirect('products');
            return;
        }

        $bookingsCount = $this->productModel->db->query(
            "SELECT COUNT(*) as total FROM bookings WHERE product_id = ? AND status = 'pending'", [$id]
        )->fetch();

        if ((int)($bookingsCount['total'] ?? 0) > 0) {
            $this->flash('error',
                'Cannot delete "' . $product['name'] . '" — it has ' .
                $bookingsCount['total'] . ' active booking(s). Cancel all bookings first.'
            );
            $this->redirect('products');
            return;
        }

        if (!empty($product['image'])) {
            $this->imageHelper->delete($product['image']);
        }

        $this->productModel->db->query(
            "DELETE FROM bookings WHERE product_id = ? AND status IN ('expired','cancelled')", [$id]
        );

        $this->productModel->delete($id);
        $this->logActivity(
            'DELETE',
            'Products',
            "Deleted product '{$product['name']}' (SKU: {$product['sku']}, ID: {$id})."
        );
        $this->flash('success', 'Product "' . $product['name'] . '" deleted successfully.');
        $this->redirect('products');
    }

    //  View detail 

    public function detail(int $id): void {
        $this->requireLogin();

        $product = $this->productModel->findWithCategory($id);
        if (!$product) {
            $this->flash('error', 'Product not found.');
            $this->redirect('products');
        }
        $this->view->assign('product', $product);
        $this->view->render('products/detail');
    }

    //  Helpers 

    private function extractProductData(): array {
        return [
            'name'           => trim($_POST['name']           ?? ''),
            'sku'            => trim($_POST['sku']            ?? ''),
            'description'    => trim($_POST['description']    ?? ''),
            'category_id'    => (int)   ($_POST['category_id']    ?? 0),
            'quantity'       => (int)   ($_POST['quantity']        ?? 0),
            'buying_price'   => (float) ($_POST['buying_price']    ?? 0),
            'selling_price'  => (float) ($_POST['selling_price']   ?? 0),
            'supplier_name'  => trim($_POST['supplier_name']  ?? ''),
            'specifications' => trim($_POST['specifications'] ?? ''),
        ];
    }

    private function validateProduct(array $data): void {
        if (empty($data['name']))         throw new InvalidArgumentException('Product name is required.');
        if (empty($data['sku']))          throw new InvalidArgumentException('SKU is required.');
        if ($data['category_id'] <= 0)    throw new InvalidArgumentException('Please select a category.');
        if ($data['quantity'] < 0)        throw new InvalidArgumentException('Quantity cannot be negative.');
        if ($data['selling_price'] <= 0)  throw new InvalidArgumentException('Selling price must be greater than 0.');
        if ($data['buying_price'] < 0)    throw new InvalidArgumentException('Buying price cannot be negative.');
    }
}