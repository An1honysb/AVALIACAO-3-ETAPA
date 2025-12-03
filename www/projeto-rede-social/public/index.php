<?php
// public/index.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/controllers/authcontroller.php';

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->login();
} else {
    $sucesso = '';
    if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'ok') {
        $sucesso = 'Cadastro realizado com sucesso! Faça login.';
    }
    $controller->showLogin('', $sucesso);
}
