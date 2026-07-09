<?php
/**
 * generate_admin_hash.php
 * Run once to get the correct bcrypt hash for the admin password.
 * Open in browser: http://localhost/hanscube_ims/generate_admin_hash.php
 * Then copy the hash into schema.sql and delete this file.
 */
$password = 'Admin@1234';
echo '<pre>';
echo 'Password: ' . $password . "\n";
echo 'Bcrypt hash: ' . password_hash($password, PASSWORD_DEFAULT) . "\n";
echo "\nCopy the hash above and replace the hash in database/schema.sql users INSERT.\n";
echo "Then delete this file!\n";
echo '</pre>';
