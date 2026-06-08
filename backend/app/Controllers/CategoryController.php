<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\RESTful\ResourceController;

class CategoryController extends ResourceController
{
    protected $format = 'json';
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $categories = $this->categoryModel->findAll();
        return $this->respond([
            'status' => 'success',
            'data' => $categories
        ]);
    }

    public function show($id = null)
    {
        $category = $this->categoryModel->find($id);
        if ($category) {
            return $this->respond([
                'status' => 'success',
                'data' => $category
            ]);
        }
        return $this->failNotFound('Category not found');
    }

    public function create()
    {
        $data = $this->request->getJSON();
        
        if ($this->categoryModel->insert((array)$data)) {
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Category created successfully',
                'data' => ['id' => $this->categoryModel->getInsertID()]
            ]);
        }
        
        return $this->fail($this->categoryModel->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON();
        
        if ($this->categoryModel->update($id, (array)$data)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Category updated successfully'
            ]);
        }
        
        return $this->fail($this->categoryModel->errors());
    }

    public function delete($id = null)
    {
        if ($this->categoryModel->delete($id)) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Category deleted successfully'
            ]);
        }
        
        return $this->failNotFound('Category not found');
    }
}
