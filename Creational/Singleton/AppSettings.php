<?php
namespace creational\Singleton;

class AppSettings
{
    private static array $config;
    private static ?self $instance = null;
    private function __construct()
    {
        self::$config = parse_ini_file(__DIR__ . '/config.ini',true);
    }

    public static function getInstance():self
    {
        if (is_null(self::$instance))
        {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __clone(){} //انا هنا عملت ال clone برايفت عشان مقدرش استخدمها

    public static function getConfig(string $key)
    {
        return self::$config[$key] ?? null;
    }
}