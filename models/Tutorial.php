<?php

class Tutorial {

    private $conn;
    private $table = "tutorials";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM $this->table ORDER BY created_at DESC";
        return $this->conn->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO $this->table (title, videoUrl, content, category) 
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data["title"],
            $data["videoUrl"],
            $data["content"],
            $data["category"]
        ]);
    }

    public function update($id, $data) {
        $sql = "UPDATE $this->table 
                SET title=?, videoUrl=?, content=?, category=? 
                WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $data["title"],
            $data["videoUrl"],
            $data["content"],
            $data["category"],
            $id
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM $this->table WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
