<?php
// Simple router for Task API
require_once __DIR__ . '/../src/Response.php';
require_once __DIR__ . '/../src/Task.php';
require_once __DIR__ . '/../src/TaskRepository.php';
require_once __DIR__ . '/../src/TaskController.php';

$repo = new TaskRepository(__DIR__ . '/../data/tasks.json');
$controller = new TaskController($repo);

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $path)));

if (count($segments) === 1 && $segments[0] === 'tasks') {
    if ($method === 'GET') {
        $controller->index();
    } elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $controller->store($input);
    } else {
        Response::json(['error' => 'Method not allowed'], 405);
    }
} elseif (count($segments) === 2 && $segments[0] === 'tasks' && is_numeric($segments[1])) {
    $id = (int)$segments[1];
    if ($method === 'GET') {
        $controller->show($id);
    } elseif ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);
        $controller->update($id, $input);
    } elseif ($method === 'DELETE') {
        $controller->destroy($id);
    } else {
        Response::json(['error' => 'Method not allowed'], 405);
    }
} else {
    Response::json(['error' => 'Not found'], 404);
}
