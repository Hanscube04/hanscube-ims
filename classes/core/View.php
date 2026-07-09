<?php
/**
 * View — Template renderer with layout support
 * (OOP: Encapsulation)
 */
class View {

    private array  $data   = [];
    private string $layout = 'main';

    public function setLayout(string $layout): static {
        $this->layout = $layout;
        return $this;
    }

    public function assign(string $key, mixed $value): static {
        $this->data[$key] = $value;
        return $this;
    }

    public function render(string $view, array $extra = []): void {
        $data = array_merge($this->data, $extra);
        extract($data, EXTR_SKIP);

        // Render the inner view into $content
        ob_start();
        $viewFile = APP_ROOT . "/views/{$view}.php";
        if (!file_exists($viewFile)) {
            ob_end_clean();
            die("<h3>View not found: {$viewFile}</h3>");
        }
        require $viewFile;
        $content = ob_get_clean();

        // Wrap in layout
        $layoutFile = APP_ROOT . "/views/layouts/{$this->layout}.php";
        if (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    /** Render a partial snippet (no layout) */
    public function partial(string $name, array $data = []): void {
        extract($data, EXTR_SKIP);
        $file = APP_ROOT . "/views/partials/{$name}.php";
        if (file_exists($file)) require $file;
    }

    public function escape(string $s): string {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}
