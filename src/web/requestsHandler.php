<?php

require_once '../config.php';
require_once '../endpoints.php';
require_once '../utils/render.php';

session_start();

$endpointPath = $_GET['endpoint'] ?? '';
$requestMethod = $_SERVER['REQUEST_METHOD'];
$endpoint = $endpoints[$requestMethod][$endpointPath] ?? null;

if ($endpoint) {
    list($class, $classMethod) = $endpoint;
    (new $class())->{$classMethod}();
} else {
    render('not_found');
}