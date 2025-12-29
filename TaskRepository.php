<?php
require_once __DIR__ . '/Task.php';

class TaskRepository {
    private $file;
    private $data;

    public function __construct($file) {
        $this->file = $file;
        if (!file_exists(dirname($file))) mkdir(dirname($file), 0777, true);
        if (!file_exists($file)) file_put_contents($file, json_encode(['last_id' => 0, 'tasks' => []]));
        $this->load();
    }

    private function load() {
        $json = file_get_contents($this->file);
        $this->data = json_decode($json, true);
        if (!isset($this->data['last_id'])) $this->data['last_id'] = 0;
        if (!isset($this->data['tasks'])) $this->data['tasks'] = [];
    }

    private function persist() {
        $tmp = $this->file . '.tmp';
        // write atomically
        file_put_contents($tmp, json_encode($this->data, JSON_PRETTY_PRINT));
        // ensure rename is atomic on the platform
        rename($tmp, $this->file);
    }

    public function all() {
        return array_map(function($t){ return Task::fromArray($t)->toArray(); }, array_values($this->data['tasks']));
    }

    public function find($id) {
        $id = (int)$id;
        if (isset($this->data['tasks'][$id])) {
            return Task::fromArray($this->data['tasks'][$id]);
        }
        return null;
    }

    public function create($title, $description) {
        $this->data['last_id']++;
        $id = $this->data['last_id'];
        $task = new Task($id, $title, $description, 'pending');
        $this->data['tasks'][$id] = $task->toArray();
        $this->persist();
        return $task;
    }

    public function update($id, $fields) {
        $id = (int)$id;
        if (!isset($this->data['tasks'][$id])) return null;
        $task = $this->data['tasks'][$id];
        foreach (['title','description','status'] as $f) {
            if (isset($fields[$f])) $task[$f] = $fields[$f];
        }
        $this->data['tasks'][$id] = $task;
        $this->persist();
        return Task::fromArray($task);
    }

    public function delete($id) {
        $id = (int)$id;
        if (!isset($this->data['tasks'][$id])) return false;
        unset($this->data['tasks'][$id]);
        $this->persist();
        return true;
    }
}
