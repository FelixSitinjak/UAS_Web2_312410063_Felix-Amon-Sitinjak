<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->group('api', function($routes) {
    // Public routes
    $routes->post('auth/login', 'AuthController::login');
    $routes->get('statistics', 'ProductController::statistics');
    
    // Protected routes (require authentication)
    $routes->group('', ['filter' => 'auth'], function($routes) {
        $routes->post('auth/logout', 'AuthController::logout');
        
        // Categories CRUD
        $routes->resource('categories', ['controller' => 'CategoryController']);
        
        // Products CRUD
        $routes->resource('products', ['controller' => 'ProductController']);
        
        // Suppliers CRUD
        $routes->resource('suppliers', ['controller' => 'SupplierController']);
        
        // Stock History
        $routes->resource('stock-history', ['controller' => 'StockHistoryController', 'only' => ['index', 'show', 'create']]);
    });
});
