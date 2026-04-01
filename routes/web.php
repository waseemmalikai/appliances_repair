<?php
$uri = $_SERVER['REQUEST_URI'];
$routes = include 'routes.php';

if (array_key_exists($uri, $routes)) {
    include $routes[$uri];
    exit;
} else {
    abort();
}
