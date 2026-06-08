<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SupplierModel;
use CodeIgniter\RESTful\ResourceController;

class ProductController extends ResourceController
{
    protected $format = 'json';
    protected $productModel;
    protected $categoryModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $products = $this->productModel->select('products.*, categories.name as category_name, suppliers.name as supplier_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('suppliers', 'suppliers.id = products.supplier_id', 'left')
            ->findAll();
        
        return $this->respond([
            'status' => 'success',
            'data' => $products
        ]);
    }

    public function show($id = null)
    {
        $product = $this->productModel->select('products.*, categories.name as category_name, suppliers.name as supplier_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('suppliers', 'suppliers.id = products.supplier_id', 'left')
            ->find($id);
        
        if ($product) {
            return $this->respond([
                'status' => 'success',
                'data' => $product
            ]);
        }
        return $this->failNotFound('Product not found');
    }

    public function create()
    {
        $data = $this->request->getJSON();
        
        if ($this->productModel->insert((array)$data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Product created successfully',
                'data' => ['id' => $this->productModel->getInsertID()]
            ]);
        }
        
        return $this->fail($this->productModel->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON();
        
        if ($this->productModel->update($id, (array)$data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Product updated successfully'
            ]);
        }
        
        return $this->fail($this->productModel->errors());
    }

    public function delete($id = null)
    {
        if ($this->productModel->delete($id)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Product deleted successfully'
            ]);
        }
        
        return $this->failNotFound('Product not found');
    }

    public function statistics()
    {
        $totalProducts = $this->productModel->countAll();
        $lowStock = $this->productModel->where('stock <= min_stock')->countAllResults();
        $totalStock = $this->productModel->selectSum('stock')->get()->getRow()->stock ?? 0;
        
        return $this->respond([
            'status' => 'success',
            'data' => [
                'total_products' => $totalProducts,
                'low_stock' => $lowStock,
                'total_stock' => $totalStock
            ]
        ]);
    }
}
