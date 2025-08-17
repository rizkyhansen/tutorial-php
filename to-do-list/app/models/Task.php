<?php
// app/models/Task.php

require_once __DIR__ . '/../core/Database.php';

class Task extends Database
{
    public function getAll()
    {
        $stmt = $this->conn->prepare("SELECT * FROM tasks ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($title)
    {
        $stmt = $this->conn->prepare("INSERT INTO tasks (title) VALUES (:title)");
        $stmt->bindParam(':title', $title);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function toggleStatus($id)
    {
        $stmt = $this->conn->prepare("UPDATE tasks SET is_done = NOT is_done WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
