<?php
namespace Api\config;

class Config {

    // Reads the private settings from config.php in the project folder
    public static function load() {
        $file = __DIR__ . '/../../config.php';

        if (!is_file($file)) {
            throw new \RuntimeException('config.php is missing. Copy config.example.php to config.php.');
        }

        return require $file;
    }

}
