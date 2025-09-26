<?php

require_once 'init.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (preg_match('#^/users/(\d+)$#', $uri, $matches)) {
    $route = 'user_view';
    $_GET['id'] = $matches[1];
} else {
    $route = $uri;
}

switch ($route) {
    case '/':
    case '/login':
        require 'login.php';
        break;

    case '/users':
    case '/users/':
        require 'users/list.php';
        break;

    case 'user_view':
        require 'users/user.php';
        break;

    case '/users/create':
        require 'users/create.php';
        break;

    default:
        require '404.php';
        break;
}
