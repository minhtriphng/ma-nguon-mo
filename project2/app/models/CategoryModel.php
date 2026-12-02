<?php
class CategoryModel
{
    private $conn;
    private $table_name = "category";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function find($id)
    {
        $stmt = $this->conn->prepare('SELECT * FROM category WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function save($name, $description, $id = null)
    {
        if ($id === null) {
            $stmt = $this->conn->prepare('INSERT INTO category (name, description) VALUES (?, ?)');
            return $stmt->execute([$name, $description]);
        }
        $stmt = $this->conn->prepare('UPDATE category SET name = ?, description = ? WHERE id = ?');
        return $stmt->execute([$name, $description, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM category WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function getCategories()
    {
        $query = "SELECT id, name, description FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);
        return $result;
    }
}
?>