<?php
require_once '../app/controllers/TaskController.php';

$controller = new TaskController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'store':
        $controller->store();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'toggle':
        $controller->toggle();
        break;
    default:
        $controller->index();
}
