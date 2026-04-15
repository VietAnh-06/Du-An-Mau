<?php

class CategoryController
{
    private Category $categoryModel;
    public function __construct(){
        $this->categoryModel = new Category();
    }

    public function index(){
        $categories = $this->categoryModel->getAll();
        $title = 'Categories';
        $view  = 'categories/index';
        require_once PATH_VIEW_MAIN;
    }

    public function delete(){
        $id = $_GET['id'] ?? NULL;
        $category = $this->categoryModel->getById($id);
        if(!$category){
            $_SESSION['error'] = 'Category not found';
            header('Location: ' . BASE_URL . '?action=categories');
            exit();
        }
        else{
            $this->categoryModel->delete($id);
            $_SESSION['success'] = 'Category deleted successfully';
            header('Location: ' . BASE_URL . '?action=categories');
            exit();
        }
    }

    public function create(){
        $title = 'Create Category';
        $categories = $this->categoryModel->getAll();
        $view  = 'categories/create';
        require_once PATH_VIEW_MAIN;
    }
    public function store(){
        // var_dump($_POST);
        // die;
        $errors = $this->validate($_POST);
        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . '?action=categories/create');
            exit();
        }
        else{
            $data = [
                'name' => $_POST['name'],
                'status' => $_POST['status'],
            ];
            if($this->categoryModel->create($data)){
                $_SESSION['success'] = 'Category created successfully';
                header('Location: ' . BASE_URL . '?action=categories');
                exit();
            }
            else{
                $_SESSION['error'] = 'Category creation failed';
                header('Location: ' . BASE_URL . '?action=categories/create');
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


        $status = trim((string)($data['status'] ?? ''));
        if ($status === '') {
            $errors['status'] = 'Status is required';
        }
        return $errors;
    }

    public function edit(){
        $id = $_GET['id'] ?? NULL;
        $category = $this->categoryModel->getById($id);
        if(!$category){
            $_SESSION['error'] = 'Category not found';
            header('Location: ' . BASE_URL . '?action=categories');
                exit();
            }
        else{
            $title = 'Edit Category';
            $view  = 'categories/edit';
            require_once PATH_VIEW_MAIN;
        }
    }

    public function update(){
        $id = $_POST['id'] ?? NULL;
        $category = $this->categoryModel->getById($id);
        if(!$category){
            $_SESSION['error'] = 'Category not found';
            header('Location: ' . BASE_URL . '?action=categories');
            exit();
        }
        $errors = $this->validate($_POST);
        if(!empty($errors)){
            $_SESSION['errors'] = $errors;
            header('Location: ' . BASE_URL . '?action=categories/edit&id=' . $id);
            exit();
        }
        else{
            $data = [
                'id' => $id,
                'name' => $_POST['name'],
                'status' => $_POST['status'],
            ];
        }
        if($this->categoryModel->update($data)){
            $_SESSION['success'] = 'Category updated successfully';
            header('Location: ' . BASE_URL . '?action=categories');
            exit();
        }
        else{
            $_SESSION['error'] = 'Category update failed';
            header('Location: ' . BASE_URL . '?action=categories/edit&id=' . $id);
            exit();
        }
    }
}