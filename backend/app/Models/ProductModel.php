<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'sku', 'category_id', 'supplier_id', 'description', 'stock', 'min_stock', 'price', 'image'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getCategory()
    {
        return $this->belongsTo('App\Models\CategoryModel', 'category_id');
    }

    public function getSupplier()
    {
        return $this->belongsTo('App\Models\SupplierModel', 'supplier_id');
    }
}
