<?php
class Task {
    public $id;
    public $title;
    public $description;
    public $status;

    public function __construct($id, $title, $description, $status = 'pending') {
        $this->id = (int)$id;
        $this->title = $title;
        $this->description = $description;
        $this->status = $status;
    }

    public function toArray() {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
        ];
    }

    public static function fromArray($arr) {
        return new self($arr['id'], $arr['title'], $arr['description'], $arr['status']);
    }
}
