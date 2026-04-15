<?php
class Category extends BaseModel{

    protected $table = 'categories';

    public function getAll()
    {
        $sql = "SELECT * FROM {$this->table}";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return$stmt->execute(['id' => $id]);
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (name, status) VALUES (:name, :status)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'status' => $data['status'],
        ]);
    }

    public function update($data)
    {
        $sql = "UPDATE {$this->table} SET name = :name, status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $data['id'],
            'name' => $data['name'],
            'status' => $data['status'],
        ]);
    }
}
?>