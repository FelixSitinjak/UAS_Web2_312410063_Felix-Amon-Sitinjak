<?php

namespace App\Controllers;

use App\Models\StockHistoryModel;
use App\Models\ProductModel;
use CodeIgniter\RESTful\ResourceController;

class StockHistoryController extends ResourceController
{
    protected $format = 'json';
    protected $stockHistoryModel;
    protected $productModel;

    public function __construct()
    {
        $this->stockHistoryModel = new StockHistoryModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $history = $this->stockHistoryModel->select('stock_history.*, products.name as product_name, products.sku')
            ->join('products', 'products.id = stock_history.product_id')
            ->orderBy('stock_history.created_at', 'DESC')
            ->findAll();
        
        return $this->respond([
            'status' => 'success',
            'data' => $history
        ]);
    }

    public function create()
    {
        $data = $this->request->getJSON();
        
        $product = $this->productModel->find($data->product_id);
        if (!$product) {
            return $this->failNotFound('Product not found');
        }

        // Update product stock
        if ($data->type === 'in') {
            $newStock = $product['stock'] + $data->quantity;
        } else {
            $newStock = $product['stock'] - $data->quantity;
            if ($newStock < 0) {
                return $this->fail('Insufficient stock');
            }
        }
        
        $this->productModel->update($data->product_id, ['stock' => $newStock]);
        
        // Create stock history record
        if ($this->stockHistoryModel->insert((array)$data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Stock history created successfully',
                'data' => ['id' => $this->stockHistoryModel->getInsertID()]
            ]);
        }
        
        return $this->fail($this->stockHistoryModel->errors());
    }

    public function show($id = null)
    {
        $history = $this->stockHistoryModel->select('stock_history.*, products.name as product_name, products.sku')
            ->join('products', 'products.id = stock_history.product_id')
            ->find($id);
        
        if ($history) {
            return $this->respond([
                'status' => 'success',
                'data' => $history
            ]);
        }
        return $this->failNotFound('Stock history not found');
    }
}
