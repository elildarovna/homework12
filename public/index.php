<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;

$controller = new HomeController();

$response = $controller->index();

http_response_code($response['status']);

echo $response['message'];