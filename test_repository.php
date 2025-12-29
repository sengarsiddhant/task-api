<?php
require_once __DIR__ . '/../src/TaskRepository.php';

function assert_eq($a, $b, $msg = '') {
    if ($a !== $b) {
        echo "FAIL: $msg\n";
        exit(1);
    }
}

$tmp = sys_get_temp_dir() . '/tasks_test_' . uniqid() . '.json';
$r = new TaskRepository($tmp);
$t1 = $r->create('t1', 'd1');
assert_eq($t1->id, 1, 'id 1');
assert_eq($t1->title, 't1', 'title');
$r->update(1, ['status' => 'completed']);
$t = $r->find(1);
assert_eq($t->status, 'completed', 'status updated');
$r->delete(1);
assert_eq($r->find(1), null, 'deleted');

echo "OK\n";
