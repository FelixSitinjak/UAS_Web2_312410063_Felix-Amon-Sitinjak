<?php

namespace App\Controllers;

use App\Models\SupplierModel;
use CodeIgniter\RESTful\ResourceController;

class SupplierController extends ResourceController
{
    protected $format = 'json';
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $suppliers = $this->supplierModel->findAll();
        return $this->respond([
            'status' => 'success',
            'data' => $suppliers
        ]);
    }

    public function show($id = null)
    {
        $supplier = $this->supplierModel->find($id);
        if ($supplier) {
            return $this->respond([
                'status' => 'success',
                'data' => $supplier
            ]);
        }
        return $this->failNotFound('Supplier not found');
    }

    public function create()
    {
        $data = $this->request->getJSON();
        
        if ($this->supplierModel->insert((array)$data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Supplier created successfully',
                'data' => ['id' => $this->supplierModel->getInsertID()]
            ]);
        }
        
        return $this->fail($this->supplierModel->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON();
        
        if ($this->supplierModel->update($id, (array)$data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Supplier updated successfully'
            ]);
        }
        
        return $this->fail($this->supplierModel->errors());
    }

    public function delete($id = null)
    {
        if ($this->supplierModel->delete($id)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Supplier deleted successfully'
            ]);
        }
        
        return $this->failNotFound('Supplier not found');
    }
}
