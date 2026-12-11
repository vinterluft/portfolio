<?php
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($request) {
    case '':
    case '/':
        require __DIR__ . '/landing.php';
        exit();

    default:
        http_response_code(404);
        require __DIR__ . '/404.html';
}
?>