<?php

require_once dirname(__DIR__) . '/Controllers/DomaineController.php';

$controller = new DomaineController();
$controller->handleRequest(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['PATH_INFO'] ?? '/domaines'
);