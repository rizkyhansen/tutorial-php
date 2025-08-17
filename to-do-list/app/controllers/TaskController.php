<?php
// app/controllers/TaskController.php

require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private $taskModel;

    public function __construct()
    {
        $this->taskModel = new Task();
    }

    public function index()
    {
        $tasks = $this->taskModel->getAll();
        include __DIR__ . '/../views/tasks/index.php';
    }

    public function store()
    {
        if (isset($_POST['title']) && !empty(trim($_POST['title']))) {
            $title = htmlspecialchars(trim($_POST['title']));
            $this->taskModel->add($title);
        }
        header('Location: index.php');
    }

    public function delete()
    {
        if (isset($_GET['delete'])) {
            $id = (int) $_GET['delete'];
            $this->taskModel->delete($id);
        }
        header('Location: index.php');
    }

    public function toggle()
    {
        if (isset($_GET['toggle'])) {
            $id = (int) $_GET['toggle'];
            $this->taskModel->toggleStatus($id);
        }
        header('Location: index.php');
    }
}
