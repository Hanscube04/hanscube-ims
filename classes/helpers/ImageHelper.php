<?php
/**
 * ImageHelper
 * Handles product image uploads securely.
 * Allowed: JPG, PNG, WEBP — max 2MB
 */
class ImageHelper {

    private string $uploadDir;
    private int    $maxSize   = 2 * 1024 * 1024;   // 2 MB
    private array  $allowed   = ['image/jpeg', 'image/png', 'image/webp'];
    private array  $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

    public function __construct() {
        $this->uploadDir = APP_ROOT . '/public/assets/images/products/';
    }

    /**
     * Process an uploaded file from $_FILES['image']
     * Returns the filename to store in DB, or throws on error.
     */
    public function upload(array $file): string {
        // No file chosen
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Upload error code: ' . $file['error']);
        }

        // Size check
        if ($file['size'] > $this->maxSize) {
            throw new RuntimeException('Image too large. Maximum size is 2MB.');
        }

        // MIME type check (read actual file, not just extension)
        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowed)) {
            throw new RuntimeException('Invalid file type. Only JPG, PNG, and WEBP are allowed.');
        }

        // Extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExt)) {
            throw new RuntimeException('Invalid file extension.');
        }

        // Generate unique filename
        $filename = 'product_' . uniqid() . '_' . time() . '.' . $ext;
        $dest     = $this->uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Failed to save image. Check folder permissions.');
        }

        return $filename;
    }

    /**
     * Delete an old product image from disk.
     */
    public function delete(string $filename): void {
        if (empty($filename)) return;
        $path = $this->uploadDir . basename($filename);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    /**
     * Return the public URL for a product image.
     * Falls back to a placeholder if no image.
     */
    public static function url(?string $filename): string {
        if (!empty($filename)) {
            return APP_URL . '/assets/images/products/' . htmlspecialchars($filename);
        }
        // Simple grey placeholder via placehold.co
        return 'https://placehold.co/300x300/e2e8f0/94a3b8?text=No+Image';
    }
}
