<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user'])) {
    echo json_encode(["status" => "error", "message" => "Не авторизован"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';
$tasksFile = 'tasks.json';

$data = file_get_contents($tasksFile);
$tasks = json_decode($data, true) ?? [];

if ($action === 'get') {
    $userTasks = [];
    foreach ($tasks as $task) {
        if ($task['user'] === $_SESSION['user']) {
            $userTasks[] = $task;
        }
    }
    echo json_encode(["status" => "success", "tasks" => $userTasks]);
    
} elseif ($action === 'add') {
    $text = trim($input['text'] ?? '');
    if ($text !== '') {
        $newTask = [
            'id' => time(),
            'user' => $_SESSION['user'],
            'text' => $text
        ];
        $tasks[] = $newTask;
        file_put_contents($tasksFile, json_encode($tasks, JSON_PRETTY_PRINT));
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Пустая задача"]);
    }
    
} elseif ($action === 'delete') {
    $id = $input['id'] ?? 0;
    foreach ($tasks as $key => $task) {
        if ($task['id'] == $id && $task['user'] === $_SESSION['user']) {
            unset($tasks[$key]);
        }
    }
    $tasks = array_values($tasks);
    file_put_contents($tasksFile, json_encode($tasks, JSON_PRETTY_PRINT));
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => "Неизвестное действие"]);
}
?>