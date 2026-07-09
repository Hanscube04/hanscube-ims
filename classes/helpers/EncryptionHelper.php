<?php
class EncryptionHelper {

    private string $key;
    private string $cipher;

    public function __construct() {
        $this->key    = substr(hash('sha256', ENCRYPTION_KEY, true), 0, 32);
        $this->cipher = ENCRYPTION_CIPHER;
    }

    public function encrypt(string $plaintext): string {
        if (empty(trim($plaintext))) return $plaintext;

        $iv         = random_bytes(openssl_cipher_iv_length($this->cipher));
        $ciphertext = openssl_encrypt($plaintext, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);

        if ($ciphertext === false) {
            throw new RuntimeException('Encryption failed.');
        }

        return base64_encode($iv . $ciphertext);
    }

    public function decrypt(string $encoded): string {
        if (empty(trim($encoded))) return $encoded;

        $raw = base64_decode($encoded, true);
        if ($raw === false) return $encoded;

        $ivLength = openssl_cipher_iv_length($this->cipher);

        // Check kama data ina urefu wa kutosha
        if (strlen($raw) <= $ivLength) {
            return $encoded;
        }

        $iv     = substr($raw, 0, $ivLength);
        $cipher = substr($raw, $ivLength);

        // Hakikisha IV ina urefu sahihi kabla ya decrypt
        if (strlen($iv) !== $ivLength) {
            return $encoded;
        }

        $plaintext = openssl_decrypt($cipher, $this->cipher, $this->key, OPENSSL_RAW_DATA, $iv);

        return $plaintext !== false ? $plaintext : $encoded;
    }

    public function encryptFields(array $data, array $fields): array {
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->encrypt((string) $data[$field]);
            }
        }
        return $data;
    }

    public function decryptFields(array $data, array $fields): array {
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $data[$field] = $this->decrypt((string) $data[$field]);
            }
        }
        return $data;
    }

    public function decryptRows(array $rows, array $fields): array {
        return array_map(fn($row) => $this->decryptFields($row, $fields), $rows);
    }
}