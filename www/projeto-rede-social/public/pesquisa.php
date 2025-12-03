<?php
require_once __DIR__ . '/../app/controllers/searchcontroller.php';

$controller = new SearchController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->toggleFollow();
} else {
    $controller->index();
}
