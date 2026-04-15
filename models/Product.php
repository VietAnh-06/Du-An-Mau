<?php
class Product extends BaseModel{

    protected $table = 'products';

    public function getAll()
    {
        $sql = "SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function search($name)
    {
        $sql = "SELECT products.*, categories.name as category_name FROM products LEFT JOIN categories ON products.category_id = categories.id WHERE products.name LIKE :name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['name' => '%' . $name . '%']);
        return $stmt->fetchAll();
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
        $sql = "INSERT INTO {$this->table} (name, price, stock, image, description, category_id) 
        VALUES (:name, :price, :stock, :image, :description, :category_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'name' => $data['name'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $data['image'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
        ]);
    }

    public function update($data)
    {
        $sql = "UPDATE {$this->table} SET name = :name, price = :price, stock = :stock,
         image = :image, description = :description, category_id = :category_id WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'id' => $data['id'],
            'name' => $data['name'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'image' => $data['image'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
        ]);
    }
}
?>