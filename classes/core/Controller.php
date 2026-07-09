<?php
/**
 * Controller — Abstract base class (OOP: Abstraction + Encapsulation)
 * All concrete controllers extend this and inherit session/auth helpers.
 */
abstract class Controller {

    protected View $view;

    public function __construct() {
        $this->view = new View();
    }

    // Response helpers 

    protected function redirect(string $path): void {
        header('Location: ' . APP_URL . '/' . ltrim($path, '/'));
        exit();
    }

    protected function jsonResponse(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }

    // Auth helpers 

    protected function isLoggedIn(): bool {
        return !empty($_SESSION['user_id']);
    }

    protected function requireLogin(): void {
        if (!$this->isLoggedIn()) {
            $this->redirect('auth/login');
        }
    }

    protected function requireAdmin(): void {
        $this->requireLogin();
        if (($_SESSION['user_role'] ?? '') !== 'admin') {
            $this->redirect('dashboard');
        }
    }

    protected function currentUserId(): int {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    protected function currentUserRole(): string {
        return $_SESSION['user_role'] ?? 'user';
    }

    protected function currentUsername(): string {
        return $_SESSION['username'] ?? 'unknown';
    }

    protected function isSuperAdmin(): bool {
        return !empty($_SESSION['is_super_admin']) && $_SESSION['is_super_admin'] == 1;
    }

    //  Activity Log helper 

    protected function logActivity(
        string $action,
        string $module,
        string $description
    ): void {
        try {
            (new ActivityLog())->log(
                $this->currentUserId(),
                $this->currentUsername(),
                $action,
                $module,
                $description
            );
        } catch (Throwable $e) {
            // Log failure haisimamishe operation kuu
        }
    }

    //  Flash messages 

    protected function flash(string $type, string $message): void {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function getFlash(): ?array {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }
}