<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Phpseclib_loader {
    public function __construct() {
        spl_autoload_register(function ($class) {
            $prefix = 'phpseclib3\\';
            $base_dir = APPPATH . 'third_party/phpseclib3/'; // Ruta donde la subiste

            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) return;

            $relative_class = substr($class, $len);
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

            if (file_exists($file)) {
                require_once $file;
            }
        });
    }
}