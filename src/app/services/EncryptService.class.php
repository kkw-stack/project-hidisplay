<?php
class EncryptService
{
    private $iv;
    private $secret;

    public function __construct(Config $config)
    {
        $this->secret = substr(hash('sha256', trim(file_get_contents($config->get('encrypt'))), true), 0, 32);

        // Initial Vector(IV)는 128 bit(16 byte)입니다.
        $this->iv = chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0) . chr(0x0);
    }

    public function hash($text)
    {
        return (!empty($text) ? hash('sha256', $text) : null);
    }

    public function encode($text)
    {
        return (!empty($text) ? base64_encode(openssl_encrypt($text, 'aes-256-cbc', $this->secret, OPENSSL_RAW_DATA, $this->iv)) : null);
    }

    public function decode($text)
    {
        return (!empty($text) ? openssl_decrypt(base64_decode($text), 'aes-256-cbc', $this->secret, OPENSSL_RAW_DATA, $this->iv) : null);
    }

    public function random($length = 5)
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[mt_rand(0, strlen($chars) - 1)];
        }

        return $result;
    }

    public function mask($input)
    {
        if (strlen($input) < 2) {
            return $input;
        } elseif (strlen($input) == 2) {
            return substr_replace($input, str_repeat('*', strlen($input) - 1), 1, 1);
        }
        return substr_replace($input, str_repeat('*', strlen($input) - 2), 1, -1);
    }

    public function maskEmail($email)
    {
        list($id, $domain) = explode('@', $email);

        if (strlen($id) > 3) {
            $id = substr_replace($id, str_repeat('*', 2), 1, 2);
        } elseif (strlen($id) == 3) {
            $id = substr_replace($id, str_repeat('*', 1), 1, 1);
        } elseif (strlen($id) == 2) {
            $id = substr_replace($id, str_repeat('*', 1), 1, 1);
        }

        return implode('@', [$id, $domain]);
    }
}
