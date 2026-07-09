<?php
/**
 * CategoryController (OOP: Inheritance, Polymorphism)
 */
class CategoryController extends Controller {

    private Category $categoryModel;

    public function __construct() {
        parent::__construct();
        $this->categoryModel = new Category();
    }

    public function index(): void {
        $this->requireAdmin();
        $this->view->assign('flash',      $this->getFlash());
        $this->view->assign('categories', $this->categoryModel->getAll());
        $this->view->render('categories/index');
    }

    public function create(): void {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                $this->view->assign('error', 'Category name is required.');
            } else {
                $this->categoryModel->create([
                    'name'        => $name,
                    'description' => trim($_POST['description'] ?? ''),
                ]);
                $this->logActivity('CREATE', 'Categories', "Added new category '{$name}'.");
                $this->flash('success', 'Category added.');
                $this->redirect('categories');
            }
        }
        $this->view->render('categories/create');
    }

    public function edit(int $id): void {
        $this->requireAdmin();

        $cat = $this->categoryModel->find($id);
        if (!$cat) {
            $this->flash('error', 'Not found.');
            $this->redirect('categories');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->categoryModel->update($id, [
                'name'        => trim($_POST['name']        ?? ''),
                'description' => trim($_POST['description'] ?? ''),
            ]);
            $this->logActivity('UPDATE', 'Categories', "Updated category '{$cat['name']}' (ID: {$id}).");
            $this->flash('success', 'Category updated.');
            $this->redirect('categories');
        }

        $this->view->assign('category', $cat);
        $this->view->render('categories/edit');
    }

    public function delete(int $id): void {
        $this->requireAdmin();

        $productModel = new Product();
        $count        = $productModel->count(['category_id' => $id]);
        $cat          = $this->categoryModel->find($id);

        if (!$cat) {
            $this->flash('error', 'Category not found.');
            $this->redirect('categories');
            return;
        }

        // GET - onyesha confirm page
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view->assign('category',      $cat);
            $this->view->assign('product_count', $count);
            $this->view->render('categories/delete_confirm');
            return;
        }

        // POST - admin amechagua
        $deleteProducts = ($_POST['delete_products'] ?? 'no') === 'yes';
        $db             = Database::getInstance();

        try {
            // Zima foreign key checks kwanza
            $db->query("SET FOREIGN_KEY_CHECKS = 0", []);

            if ($count > 0) {
                if ($deleteProducts) {
                    // Futa sale_items zinazohusiana na products za category hii
                    $products = $db->query(
                        "SELECT id FROM products WHERE category_id = ?", [$id]
                    )->fetchAll();

                    foreach ($products as $product) {
                        $db->query(
                            "DELETE FROM sale_items WHERE product_id = ?",
                            [$product['id']]
                        );
                        $db->query(
                            "DELETE FROM bookings WHERE product_id = ?",
                            [$product['id']]
                        );
                    }

                    // Futa products zote za category hii
                    $db->query("DELETE FROM products WHERE category_id = ?", [$id]);
                    $this->logActivity(
                        'DELETE',
                        'Categories',
                        "Deleted category '{$cat['name']}' and its {$count} product(s)."
                    );
                } else {
                    // Acha products zipo, ondoa tu category_id
                    $db->query(
                        "UPDATE products SET category_id = NULL WHERE category_id = ?",
                        [$id]
                    );
                    $this->logActivity(
                        'DELETE',
                        'Categories',
                        "Deleted category '{$cat['name']}', {$count} product(s) unlinked."
                    );
                }
            } else {
                $this->logActivity(
                    'DELETE',
                    'Categories',
                    "Deleted category '{$cat['name']}' (ID: {$id})."
                );
            }

            // Futa category
            $this->categoryModel->delete($id);

            // Washa tena foreign key checks
            $db->query("SET FOREIGN_KEY_CHECKS = 1", []);

            $this->flash('success', 'Category deleted successfully.');

        } catch (Throwable $e) {
            // Hakikisha foreign key checks zinarudishwa hata kama kuna error
            $db->query("SET FOREIGN_KEY_CHECKS = 1", []);
            $this->flash('error', 'Failed to delete category: ' . $e->getMessage());
        }

        $this->redirect('categories');
    }
}