<?php

namespace App\Models;

use CodeIgniter\Model;

class StockHistoryModel extends Model
{
    protected $table = 'stock_history';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['product_id', 'type', 'quantity', 'reference', 'notes'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';

    public function getProduct()
    {
        return $this->belongsTo('App\Models\ProductModel', 'product_id');
    }
}
