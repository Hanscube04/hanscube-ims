<?php
/**
 * UserController (OOP: Inheritance, Polymorphism)
 * Admin-only controller for managing system users/customers.
 */
class UserController extends Controller {

    private User $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }

    public function index(): void {
        $this->requireAdmin();

        $keyword        = trim($_GET['search'] ?? '');
        $users          = $keyword
                        ? $this->userModel->searchUsers($keyword)
                        : $this->userModel->getAllUsers();

        $totalAdmins    = $this->userModel->countByRole('admin');
        $totalCustomers = $this->userModel->countByRole('user');

        $this->view->assign('flash',           $this->getFlash());
        $this->view->assign('users',           $users);
        $this->view->assign('total_admins',    $totalAdmins);
        $this->view->assign('total_customers', $totalCustomers);
        $this->view->assign('keyword',         $keyword);
        $this->view->assign('isSuperAdmin',    $this->isSuperAdmin());
        $this->view->render('users/index');
    }

    public function create(): void {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $role = $_POST['role'] ?? 'user';

                if ($role === 'admin' && !$this->isSuperAdmin()) {
                    throw new RuntimeException('Only the super admin can create admin accounts.');
                }

                $data = [
                    'username'          => trim($_POST['username']          ?? ''),
                    'email'             => trim($_POST['email']             ?? ''),
                    'password'          => $_POST['password']               ?? '',
                    'full_name'         => trim($_POST['full_name']         ?? ''),
                    'phone'             => trim($_POST['phone']             ?? ''),
                    'address'           => trim($_POST['address']           ?? ''),
                    'role'              => $role,
                    'security_question' => trim($_POST['security_question'] ?? ''),
                    'security_answer'   => trim($_POST['security_answer']   ?? ''),
                ];

                $this->userModel->register($data);
                $this->logActivity(
                    'CREATE',
                    'Users',
                    "Created new user '{$data['username']}' with role '{$data['role']}'."
                );
                $this->flash('success', 'User created successfully.');
                $this->redirect('users');

            } catch (Exception $e) {
                $this->view->assign('error', $e->getMessage());
                $this->view->assign('old',   $_POST);
            }
        }

        $this->view->assign('isSuperAdmin', $this->isSuperAdmin());
        $this->view->render('users/create');
    }

    public function edit(int $id): void {
        $this->requireAdmin();

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('users');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $role = $_POST['role'] ?? 'user';

                if ($role === 'admin' && !$this->isSuperAdmin()) {
                    throw new RuntimeException('Only the super admin can assign admin role.');
                }

                $data = [
                    'username'  => trim($_POST['username']  ?? ''),
                    'email'     => trim($_POST['email']     ?? ''),
                    'full_name' => trim($_POST['full_name'] ?? ''),
                    'phone'     => trim($_POST['phone']     ?? ''),
                    'address'   => trim($_POST['address']   ?? ''),
                    'role'      => $role,
                    'password'  => $_POST['password']       ?? '',
                ];

                $this->userModel->updateUser($id, $data);
                $this->logActivity(
                    'UPDATE',
                    'Users',
                    "Updated user '{$user['username']}' (ID: {$id})."
                );
                $this->flash('success', 'User updated successfully.');
                $this->redirect('users');

            } catch (Exception $e) {
                $this->view->assign('error', $e->getMessage());
                $this->view->assign('old',   $_POST);
            }
        }

        $this->view->assign('user',         $user);
        $this->view->assign('isSuperAdmin', $this->isSuperAdmin());
        $this->view->render('users/edit');
    }

    public function delete(int $id): void {
        $this->requireAdmin();

        $user = $this->userModel->find($id);
        if (!$user) {
            $this->flash('error', 'User not found.');
            $this->redirect('users');
            return;
        }

        // Zuia kufuta super admin kabisa
        if (($user['is_super_admin'] ?? 0) == 1) {
            $this->flash('error', 'Cannot delete the super admin account.');
            $this->redirect('users');
            return;
        }

        // Super admin peke yake anaweza kufuta admin wengine
        if ($user['role'] === 'admin' && !$this->isSuperAdmin()) {
            $this->flash('error', 'Only the super admin can delete other admin accounts.');
            $this->redirect('users');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view->assign('user', $user);
            $this->view->render('users/delete_confirm');
            return;
        }

        try {
            $this->userModel->deleteUser($id);
            $this->logActivity(
                'DELETE',
                'Users',
                "Deleted user '{$user['username']}' (ID: {$id}, Role: {$user['role']})."
            );
            $this->flash('success', 'User deleted successfully.');
        } catch (Exception $e) {
            $this->flash('error', $e->getMessage());
        }

        $this->redirect('users');
    }
}