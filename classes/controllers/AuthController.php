<?php
/**
 * AuthController (OOP: Inheritance, Polymorphism)
 */
class AuthController extends Controller {

    private User $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User();
    }

    //  Login 

    public function login(): void {
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email']    ?? '');
            $password = trim($_POST['password'] ?? '');

            if (empty($email) || empty($password)) {
                $this->view->assign('error', 'Email and password are required.');
            } else {
                $user = $this->userModel->authenticate($email, $password);

                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user_id']        = $user['id'];
                    $_SESSION['username']        = $user['username'];
                    $_SESSION['user_role']       = $user['role'];
                    $_SESSION['is_super_admin']  = $user['is_super_admin'] ?? 0;

                    $this->logActivity('LOGIN', 'Auth', "User '{$user['username']}' logged in.");
                    $this->flash('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '!');
                    $this->redirect('dashboard');
                } else {
                    $this->view->assign('error', 'Invalid email or password. Please try again.');
                }
            }
        }

        $this->view->setLayout('auth');
        $this->view->assign('flash', $this->getFlash());
        $this->view->render('auth/login');
    }

    // Register

    public function register(): void {
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'username'          => trim($_POST['username']          ?? ''),
                    'email'             => trim($_POST['email']             ?? ''),
                    'password'          => $_POST['password']               ?? '',
                    'full_name'         => trim($_POST['full_name']         ?? ''),
                    'phone'             => trim($_POST['phone']             ?? ''),
                    'address'           => trim($_POST['address']           ?? ''),
                    'security_question' => trim($_POST['security_question'] ?? ''),
                    'security_answer'   => trim($_POST['security_answer']   ?? ''),
                    'role'              => 'user',
                ];

                $this->userModel->register($data);
                $this->flash('success', 'Account created successfully! Please log in.');
                $this->redirect('auth/login');

            } catch (Exception $e) {
                $this->view->assign('error', $e->getMessage());
                $this->view->assign('old',   $_POST);
            }
        }

        $this->view->setLayout('auth');
        $this->view->render('auth/register');
    }

    // Forgot Password 

    public function forgot(): void {
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $step = $_POST['step'] ?? 'email';

            if ($step === 'email') {
                $email = trim($_POST['email'] ?? '');
                if (empty($email)) {
                    $this->view->assign('error', 'Email is required.');
                } else {
                    $user = $this->userModel->findByEmail($email);
                    if (!$user) {
                        $this->view->assign('error', 'No account found with that email.');
                    } else {
                        $this->view->assign('step',     'answer');
                        $this->view->assign('email',    $email);
                        $this->view->assign('question', $user['security_question']);
                        $this->view->assign('user_id',  $user['id']);
                        $this->view->setLayout('auth');
                        $this->view->render('auth/forgot');
                        return;
                    }
                }
            }

            if ($step === 'answer') {
                $userId = (int) ($_POST['user_id'] ?? 0);
                $answer = trim($_POST['security_answer'] ?? '');

                if (empty($answer)) {
                    $this->view->assign('error',    'Security answer is required.');
                    $this->view->assign('step',     'answer');
                    $this->view->assign('email',    $_POST['email'] ?? '');
                    $this->view->assign('question', $_POST['question'] ?? '');
                    $this->view->assign('user_id',  $userId);
                } elseif (!$this->userModel->verifySecurityAnswer($userId, $answer)) {
                    $this->view->assign('error',    'Incorrect answer. Please try again.');
                    $this->view->assign('step',     'answer');
                    $this->view->assign('email',    $_POST['email'] ?? '');
                    $this->view->assign('question', $_POST['question'] ?? '');
                    $this->view->assign('user_id',  $userId);
                } else {
                    $token = $this->userModel->generateResetToken($userId);
                    $this->redirect('auth/reset/' . $token);
                    return;
                }
            }
        }

        $this->view->setLayout('auth');
        $this->view->assign('step', 'email');
        $this->view->render('auth/forgot');
    }

    // Reset Password 

    public function reset(string $token): void {
        if ($this->isLoggedIn()) {
            $this->redirect('dashboard');
        }

        $user = $this->userModel->findByResetToken($token);
        if (!$user) {
            $this->flash('error', 'Invalid or expired reset link. Please try again.');
            $this->redirect('auth/forgot');
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password']         ?? '';
            $confirm  = $_POST['password_confirm'] ?? '';

            if (empty($password) || strlen($password) < 6) {
                $this->view->assign('error', 'Password must be at least 6 characters.');
            } elseif ($password !== $confirm) {
                $this->view->assign('error', 'Passwords do not match.');
            } else {
                $this->userModel->resetPassword($user['id'], $password);
                $this->flash('success', 'Password reset successfully! Please log in.');
                $this->redirect('auth/login');
                return;
            }
        }

        $this->view->assign('token', $token);
        $this->view->assign('user',  $user);
        $this->view->setLayout('auth');
        $this->view->render('auth/reset');
    }

    // Logout

    public function logout(): void {
        $this->logActivity('LOGOUT', 'Auth', "User '{$this->currentUsername()}' logged out.");
        session_unset();
        session_destroy();
        $this->redirect('auth/login');
    }
}