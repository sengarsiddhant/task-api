<?php
require_once __DIR__ . '/Response.php';

class TaskController {
    private $repo;

    public function __construct($repo) {
        $this->repo = $repo;
    }

    public function index() {
        Response::json($this->repo->all());
    }

    public function show($id) {
        $task = $this->repo->find($id);
        if (!$task) {
            Response::json(['error' => 'Task not found'], 404);
            return;
        }
        Response::json($task->toArray());
    }

    public function store($input) {
        if (!is_array($input)) {
            Response::json(['error' => 'Invalid JSON body'], 400);
            return;
        }
        $errors = $this->validateCreate($input);
        if (!empty($errors)) { Response::json(['errors' => $errors], 400); return; }
        $task = $this->repo->create($input['title'], $input['description']);
        Response::json($task->toArray(), 201);
    }

    public function update($id, $input) {
        if (!is_array($input)) {
            Response::json(['error' => 'Invalid JSON body'], 400);
            return;
        }
        $task = $this->repo->find($id);
        if (!$task) { Response::json(['error' => 'Task not found'], 404); return; }
        $errors = $this->validateUpdate($input);
        if (!empty($errors)) { Response::json(['errors' => $errors], 400); return; }
        $updated = $this->repo->update($id, $input);
        Response::json($updated->toArray());
    }

    public function destroy($id) {
        $deleted = $this->repo->delete($id);
        if (!$deleted) { Response::json(['error' => 'Task not found'], 404); return; }
        Response::json(['message' => 'Deleted']);
    }

    private function validateCreate($input) {
        $errors = [];
        if (empty($input['title'])) $errors['title'] = 'Title is required';
        if (empty($input['description'])) $errors['description'] = 'Description is required';
        return $errors;
    }

    private function validateUpdate($input) {
        $errors = [];
        if (isset($input['status']) && !in_array($input['status'], ['pending','completed'])) $errors['status'] = 'Status must be pending or completed';
        return $errors;
    }
}
