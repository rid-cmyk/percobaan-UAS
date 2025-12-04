<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Api::loginInfo');


// ========================================
// API GROUP - Semua route di sini punya prefix '/api'
// ========================================
$routes->group('api', function($routes) {
    
    // ========================================
    // 1. LOGIN ROUTES
    // ========================================
    
    // GET /api/login - Untuk testing di browser (lihat data users)
    $routes->get('login', 'Api::loginInfo');
    
    // POST /api/login - Actual login endpoint
    // Frontend kirim: {"username":"admin","password":"admin123"}
    $routes->post('login', 'Api::login');
    
    // POST /api/auth/login - Alternative login endpoint
    $routes->post('auth/login', 'Api::login');
    
    // OPTIONS /api/login - CORS preflight request
    // Browser otomatis kirim OPTIONS sebelum POST untuk cek CORS
    $routes->options('login', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    // ========================================
    // 2. BOOKS ROUTES (CRUD)
    // ========================================
    
    // Resource routing - Otomatis membuat semua route CRUD
    // Ini akan membuat:
    // - GET    /api/books           → Api::index()      (Get all books)
    // - GET    /api/books/5         → Api::show(5)      (Get book ID 5)
    // - POST   /api/books           → Api::create()     (Create new book)
    // - PUT    /api/books/5         → Api::update(5)    (Update book ID 5) ⭐ PERLU ID!
    // - DELETE /api/books/5         → Api::delete(5)    (Delete book ID 5) ⭐ PERLU ID!
    $routes->resource('books', ['controller' => 'Api']);
    
    
    // OPTIONS /api/books - CORS preflight untuk books
    $routes->options('books', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    // OPTIONS /api/books/:id - CORS preflight untuk specific book
    // (:num) = placeholder untuk angka (ID)
    $routes->options('books/(:num)', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    // ========================================
    // 3. PEMINJAMAN ROUTES
    // ========================================
    
    // GET /api/users - Get all users/santri untuk dropdown
    $routes->get('users', 'Api::users');
    
    // GET /api/books-available - Get buku yang tersedia (status = 'tersedia')
    $routes->get('books-available', 'Api::booksAvailable');
    
    // GET /api/books-stats - Get statistik buku (total, tersedia, dipinjam)
    $routes->get('books-stats', 'Api::booksStats');
    
    // GET /api/peminjaman - Get all peminjaman dengan detail buku
    $routes->get('peminjaman', 'Api::peminjaman');
    
    // GET /api/peminjaman/5 - Get peminjaman by ID
    // (:num) = placeholder untuk angka (ID peminjaman)
    // $1 = parameter pertama (nilai dari (:num))
    // Contoh: /api/peminjaman/5 → peminjamanDetail(5)
    $routes->get('peminjaman/(:num)', 'Api::peminjamanDetail/$1');
    
    // POST /api/peminjaman - Create new peminjaman
    // Frontend kirim: {user_id, tanggal_pinjam, books: [{buku_id, jumlah}]}
    $routes->post('peminjaman', 'Api::createPeminjaman');
    
    // OPTIONS /api/peminjaman - CORS preflight
    $routes->options('peminjaman', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    // ========================================
    // 4. DEBUG ROUTES (Hapus di production!)
    // ========================================
    $routes->get('debug/users', 'DebugAuth::listUsers');
    $routes->post('debug/test-login', 'DebugAuth::testLogin');
    $routes->post('debug/create-user', 'DebugAuth::createUser');
    $routes->post('debug/reset-admin', 'DebugAuth::resetAdmin');
});
