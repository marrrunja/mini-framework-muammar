<?php 


namespace App\Config;

class Session {

    public static function setFlashData(string $key, string $value)
    {
        $_SESSION[$key] = $value;
    }


    public static function has(string $key)
    {
        return !empty($_SESSION[$key]);
    }

    public static function destroySession(string $key):void 
    {
        unset($_SESSION[$key]);
    }

    public static function destroyAllSession()
    {
        session_unset();
        session_destroy();
        $_SESSION = [];
    }

    public static function put(string $key, string $value):void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key):mixed
    {
        return $_SESSION[$key];
    }

    public static function getFlashData(string $key):mixed
    {
        $value = $_SESSION[$key] ?? null;
        self::destroySession($key);

        return $value;

    }
}
