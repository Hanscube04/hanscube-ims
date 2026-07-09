<?php
/**
 * setup.php — Run ONCE to create the admin account
 * Open: http://localhost/hanscube_ims/public/setup.php
 * DELETE THIS FILE after setup is complete!
 */

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_ROOT . '/config/database.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $adminPassword = 'Admin@1234';
    $hash          = password_hash($adminPassword, PASSWORD_DEFAULT);

    // Upsert admin
    $stmt = $pdo->prepare(
        "INSERT INTO users (username, email, password, full_name, role)
         VALUES ('admin', 'admin@hanscube.co.tz', ?, 'System Administrator', 'admin')
         ON DUPLICATE KEY UPDATE password = ?"
    );
    $stmt->execute([$hash, $hash]);

    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;max-width:500px;margin:80px auto;">';
    echo '<h2 style="color:green">✅ Setup Complete!</h2>';
    echo '<p><strong>Admin account ready:</strong></p>';
    echo '<ul>';
    echo '<li>Email: <code>admin@hanscube.co.tz</code></li>';
    echo '<li>Password: <code>' . $adminPassword . '</code></li>';
    echo '</ul>';
    echo '<p style="color:red;font-weight:bold;">⚠️ DELETE this file now: <code>public/setup.php</code></p>';
    echo '<a href="' . APP_URL . '/auth/login" style="display:inline-block;padding:10px 20px;background:#1a56db;color:#fff;text-decoration:none;border-radius:6px;">Go to Login →</a>';
    echo '</body></html>';

} catch (PDOException $e) {
    echo '<pre style="color:red;">Database error: ' . htmlspecialchars($e->getMessage()) . '</pre>';
    echo '<p>Make sure you have imported <strong>database/schema.sql</strong> first via phpMyAdmin.</p>';
}
