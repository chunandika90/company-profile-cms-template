<?php
// Router untuk `php -S`: file statis disajikan langsung, sisanya index.php. Di hosting, .htaccess melakukan hal yang sama.
$path = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($path !== '/' && is_file(__DIR__ . $path)) return false;
require __DIR__ . '/index.php';
