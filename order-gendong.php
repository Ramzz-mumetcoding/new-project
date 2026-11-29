<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

$service = 'gendong';
$pageTitle = 'Pesan Joki Gendong';
$activePage = 'gendong';
$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = validate_order($_POST, $service);
    if (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')) {
        json_response($result);
    }
}
require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/order-form.php';
require __DIR__ . '/includes/footer.php';
