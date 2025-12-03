<?php
require_once __DIR__ . '/../app/controllers/authcontroller.php';

$controller = new AuthController();
$controller->logout();
