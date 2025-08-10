<?php
class Session
{
    public static function get($key = '', $default = null)
    {
        if (!session_id()) {
            session_start();
        }

        return (!empty($key) ? Utils::get($key, $_SESSION, $default) : $_SESSION);
    }

    public static function the($key, $default = null)
    {
        echo (string) static::get($key, $default);
    }

    public static function set($key, $value)
    {
        if (!session_id()) {
            session_start();
        }

        $result = $_SESSION[$key] = $value;

        return $result;
    }

    public static function remove($key)
    {
        if (!session_id()) {
            session_start();
        }

        if (array_key_exists($key, $_SESSION)) {
            unset($_SESSION[$key]);
        }
    }
}
