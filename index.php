<?php
require_once 'controllers/ProductController.php';

$controller = new ProductController();
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $controller->form();
        break;
    case 'edit':
        $controller->form($id);
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}