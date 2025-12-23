<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// จำลอง POST
$_POST = [
    'runner_id' => 1,
    'category_id' => 1,
    'price_id' => 1,
    'shipping_id' => 1,
    'shirt_size' => 'M'
];

// จำลอง URL GET (อันนี้คนพลาดบ่อย)
$_GET['controller'] = 'registration';
$_GET['action'] = 'store';

// เรียก front controller
require_once __DIR__ . "/index.php";
