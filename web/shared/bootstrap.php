<?php
require_once __DIR__ . '/config.php';
date_default_timezone_set('Asia/Jakarta');
mb_internal_encoding('UTF-8');
error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('display_errors', APP_ENV === 'production' ? '0' : '1');
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/office.php';
require_once __DIR__ . '/auth.php';
