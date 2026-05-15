<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = ['category_id', 'name', 'slug', 'description', 'price', 'image', 'is_available', 'sort_order'];

    public function getProductsWithCategory()
    {
        return $this->select('products.*, categories.name as category_name')
                    ->join('categories', 'categories.id = products.category_id')
                    ->orderBy('products.sort_order', 'ASC')
                    ->orderBy('products.name', 'ASC')
                    ->findAll();
    }

    public function getAvailableByCategory()
    {
        $products = $this->select('products.*, categories.name as category_name')
                         ->join('categories', 'categories.id = products.category_id')
                         ->where('products.is_available', 1)
                         ->where('categories.is_active', 1)
                         ->orderBy('categories.sort_order', 'ASC')
                         ->orderBy('products.sort_order', 'ASC')
                         ->findAll();

        $grouped = [];
        foreach ($products as $product) {
            $catName = $product['category_name'];
            if (!isset($grouped[$catName])) {
                $grouped[$catName] = [];
            }
            $grouped[$catName][] = $product;
        }
        return $grouped;
    }
}
