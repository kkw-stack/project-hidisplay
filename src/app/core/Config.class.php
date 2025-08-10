<?php
class Config
{
    private $config = array();

    public function __construct()
    {
        $this->config = require (!empty($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] . '/../config.php' : __DIR__ . '/../../config.php');
    }

    public function get($key, $default = null)
    {
        if (array_key_exists($key, $this->config) && !empty($this->config[$key])) {
            return $this->config[$key];
        }

        return $default;
    }
}
