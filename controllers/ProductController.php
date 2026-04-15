<?php

class ProductController
{
    private Product $productModel;
    private Category $categoryModel;
    public function __construct(){
        $this->productModel = new Product();
        $this->categoryModel = new Category();
    }

    public function index(){
        $products = $this->productModel->getAll();
        $title = 'Products';
        $view  = 'products/index';
        require_once PATH_VIEW_MAIN;
    }

    public function search(){
        $searchName = trim($_GET['name'] ?? '');
        if(empty($searchName)){
            $_SESSION['error'] = 'Search name is required';
            header('Location: ' . BASE_URL . '?action=products');
            exit();
        }
        $products = $this->productModel->search($searchName);
        $title = 'Products';
        $view  = 'products/index';
        require_once PATH_VIEW_MAIN;
    }

    public function delete(){
        $id = $_GET['id'] ?? NULL;
        $product = $this->productModel->getById($id);
        if(!$product){
            $_SESSION['error'] = 'Product not found';
            header('Location: ' . BASE_URL . '?action=products');
            exit();
        }
        else{
            $this->productModel->delete($id);
            $_SESSION['success'] = 'Product deleted successfully';
            header('Location: ' . BASE_URL . '?action=products');
            exit();
        }
    }

    public function create(){
        $title = 'Create Product';
        $categories = $this->categoryModel->getAll();
        $view  = 'products/create';
        require_once PATH_VIEW_MAIN;
    }
    public function store(){
        // var_dump($_POST);
        // die;
        $errors = $this->validate($_POST);
        $imageErrors = $this->validateImage($_FILES);
        if(!empty($errors) || !empty($imageErrors)){
            $errors = array_merge($errors, $imageErrors);
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . '?action=products/create');
            exit();
        }
        else{
            $data = [
                'name' => $_POST['name'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'description' => $_POST['description'],
                'category_id' => $_POST['category_id'],
            ];
            try{
                $uploadFile = upload_file('products', $_FILES['image']);
                $data['image'] = $uploadFile;
            }
            catch(Exception $e){
                $_SESSION['error'] = $e->getMessage();
                header('Location: ' . BASE_URL . '?action=products/create');
                exit();
            }
            if($this->productModel->create($data)){
                $_SESSION['success'] = 'Product created successfully';
                header('Location: ' . BASE_URL . '?action=products');
                exit();
            }
            else{
                $_SESSION['error'] = 'Product creation failed';
                header('Location: ' . BASE_URL . '?action=products/create');
                exit();
            }
        }
    }

    private function validate($data){
        $errors = [];
        $strlen = function(string $value): int {
            if (function_exists('mb_strlen')) {
                return mb_strlen($value, 'UTF-8');
            }
            return strlen($value);
        };

        $name = trim($data['name'] ?? '');
        if ($name === '') {
            $errors['name'] = 'Name is required';
        } else {
            $nameLen = $strlen($name);
            if ($nameLen < 3) {
                $errors['name'] = 'Name must be at least 3 characters';
            } elseif ($nameLen > 255) {
                $errors['name'] = 'Name must not exceed 255 characters';
            }
        }

        $price = trim((string)($data['price'] ?? ''));
        if ($price === '') {
            $errors['price'] = 'Price is required';
        } else {
            if (!is_numeric($price)) {
                $errors['price'] = 'Price must be a number';
            } elseif ((float)$price < 0) {
                $errors['price'] = 'Price must be >= 0';
            } else {
                $digits = preg_replace('/\D/', '', $price);
                if (strlen($digits) > 11) {
                    $errors['price'] = 'Price must not exceed 11 digits';
                }
            }
        }

        $stock = trim((string)($data['stock'] ?? ''));
        if ($stock === '') {
            $errors['stock'] = 'Stock is required';
        } else {
            if (!is_numeric($stock)) {
                $errors['stock'] = 'Stock must be a number';
            } elseif ((float)$stock < 0) {
                $errors['stock'] = 'Stock must be >= 0';
            } else {
                $parts = preg_split('/[.,]/', $stock, 2);
                $intPart = $parts[0] ?? '';
                $digits = preg_replace('/\D/', '', $intPart);
                if (strlen($digits) > 11) {
                    $errors['stock'] = 'Stock must not exceed 11 digits';
                }
            }
        }


        $description = trim($data['description'] ?? '');
        if ($description === '') {
            $errors['description'] = 'Description is required';
        } else {
            if ($strlen($description) < 5) {
                $errors['description'] = 'Description must be at least 5 characters';
            }
        }

        $categoryId = trim((string)($data['category_id'] ?? ''));
        if ($categoryId === '') {
            $errors['category_id'] = 'Category is required';
        }
        return $errors;
    }
    private function validateImage($data = []): array{
        $errors = [];

        if (empty($data['image']['name'])){
            $errors['image'] = 'Image is required';
        }
        else{
            $allowed = ['image/jpg', 'image/jpeg', 'image/gif', 'image/webp', 'image/png'];
            if(!in_array($data['image']['type'], $allowed)){
                $errors['image'] = 'Image must be jpg, jpeg, gif, webp, or png';

            }
            $maxSize = 5 * 1024 * 1024; // 5MB
            if($data['image']['size'] > $maxSize){
                $errors['image'] = 'Image size must not exceed 5MB';

            }
        }
        return $errors;
    }

    public function edit(){
        $id = $_GET['id'] ?? NULL;
        $product = $this->productModel->getById($id);
        if(!$product){
            $_SESSION['error'] = 'Product not found';
            header('Location: ' . BASE_URL . '?action=products');
                exit();
            }
        else{
            $title = 'Edit Product';
            $categories = $this->categoryModel->getAll();
            $view  = 'products/edit';
            require_once PATH_VIEW_MAIN;
        }
    }

    public function update(){
        $id = $_POST['id'] ?? NULL;
        $product = $this->productModel->getById($id);
        if(!$product){
            $_SESSION['error'] = 'Product not found';
            header('Location: ' . BASE_URL . '?action=products');
            exit();
        }
        $errors = $this->validate($_POST);
        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . '?action=products/edit&id=' . $id);
            exit();
        }
        else{
            $data = [
                'id' => $id,
                'name' => $_POST['name'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'description' => $_POST['description'],
                'category_id' => $_POST['category_id'],
            ];
        }
        if(!empty($_FILES['image']['name'])){
            $imageErrors = $this->validateImage($_FILES);
            if(!empty($imageErrors)){
                $_SESSION['errors'] = $imageErrors;
                header('Location: ' . BASE_URL . '?action=products/edit&id=' . $id);
                exit();
            }
            try{
                $uploadFile = upload_file('products', $_FILES['image']);
                $data['image'] = $uploadFile;
            }
            catch(Exception $e){
                $_SESSION['error'] = $e->getMessage();
                header('Location: ' . BASE_URL . '?action=products/edit&id=' . $id);
                exit();
            }
        }else{
            $data['image'] = $product['image'];
        }
        if($this->productModel->update($data)){
            $_SESSION['success'] = 'Product updated successfully';
            header('Location: ' . BASE_URL . '?action=products');
            exit();
        }
        else{
            $_SESSION['error'] = 'Product update failed';
            header('Location: ' . BASE_URL . '?action=products/edit&id=' . $id);
            exit();
        }
    }
}