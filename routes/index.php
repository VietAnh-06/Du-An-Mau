<?php

$action = $_GET['action'] ?? '/';

match ($action) {
    '/'         => (new HomeController)->index(),
    'products'  => (new ProductController)->index(),
    'products/search' => (new ProductController)->search(),
    'products/delete' => (new ProductController)->delete(),
    'products/create' => (new ProductController)->create(),
    'products/store' => (new ProductController)->store(),
    'products/edit' => (new ProductController)->edit(),
    'products/update' => (new ProductController)->update(),
    'categories'  => (new CategoryController)->index(),
    'categories/delete' => (new CategoryController)->delete(),
    'categories/create' => (new CategoryController)->create(),
    'categories/store' => (new CategoryController)->store(),
    'categories/edit' => (new CategoryController)->edit(),
    'categories/update' => (new CategoryController)->update(),
    default     => (new HomeController)->index()
};