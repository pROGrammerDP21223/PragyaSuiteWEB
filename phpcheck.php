<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/form.php';
require_once __DIR__ . '/helpers/mailer.php';
echo 'All OK. CSRF token: ' . csrf_token();
