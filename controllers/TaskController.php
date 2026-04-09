<?php
require_once __DIR__ . '/../models/task.php';

class TaskController {

    public function index() {
        $task = Task::getAll();
        echo json_encode($task);
    }

    public function show($id) {
        $task = Task::getById($id);
        if ($task) {
            echo json_encode($task);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
        }
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['title_task']) || !isset($data['id_user'])) {
            http_response_code(400);
            echo json_encode(['error' => 'title_task and id_user are required']);
            return;
        }

        $task = new Task(
            $data['title_task'],
            (int)($data['id_contact'] ?? 0),
            (int)$data['id_user'],
            $data['statut_task'] ?? "",
            $data['due_date'] ?? "",
            $data['descriptionT'] ?? "",
            $data['type_task'] ?? "",
            $data['priority_task'] ?? ""
        );

        if ($task->create()) {
            http_response_code(201);
            echo json_encode($task);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to create task']);
        }
    }

    public function update($id) {
        $task = Task::getById($id);
        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (isset($data['title_task'])) $task->setTitleTask($data['title_task']);
        if (isset($data['id_contact'])) $task->setIdContact((int)$data['id_contact']);
        if (isset($data['id_user'])) $task->setIdUser((int)$data['id_user']);
        if (isset($data['statut_task'])) $task->setStatutTask($data['statut_task']);
        if (isset($data['due_date'])) $task->setDueDate($data['due_date']);
        if (isset($data['descriptionT'])) $task->setDescriptionT($data['descriptionT']);
        if (isset($data['type_task'])) $task->setTypeTask($data['type_task']);
        if (isset($data['priority_task'])) $task->setPriorityTask($data['priority_task']);

        if ($task->update()) {
            echo json_encode($task);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update task']);
        }
    }

    public function delete($id) {
        $task = Task::getById($id);
        if (!$task) {
            http_response_code(404);
            echo json_encode(['error' => 'Task not found']);
            return;
        }

        if ($task->delete()) {
            echo json_encode(['message' => 'Task deleted successfully']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to delete task']);
        }
    }

    public function getByContact($contactId) {
        $tasks = Task::getByContactId((int)$contactId);
        echo json_encode($tasks);
    }
}
