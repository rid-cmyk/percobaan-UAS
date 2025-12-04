# 📡 Dokumentasi Integrasi API - Frontend & Backend

## 🎯 Arsitektur Aplikasi

```
┌─────────────────────────────────────────────────────────────┐
│                    BROWSER (Client)                         │
│  ┌───────────────────────────────────────────────────────┐  │
│  │         Next.js Frontend (Port 3001)                  │  │
│  │  - Login Page                                         │  │
│  │  - Dashboard Page                                     │  │
│  │  - API Client Functions                               │  │
│  └───────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            │
                            │ HTTP Requests
                            │ (fetch API)
                            ▼
┌─────────────────────────────────────────────────────────────┐
│              CodeIgniter Backend (Port 8080)                │
│  ┌───────────────────────────────────────────────────────┐  │
│  │  API Controller (app/Controllers/Api.php)             │  │
│  │  - POST /api/login                                    │  │
│  │  - GET /api/books                                     │  │
│  │  - POST /api/books                                    │  │
│  │  - PUT /api/books/:id                                 │  │
│  │  - DELETE /api/books/:id                              │  │
│  └───────────────────────────────────────────────────────┘  │
│                            │                                │
│                            ▼                                │
│  ┌───────────────────────────────────────────────────────┐  │
│  │         MySQL Database (perpus)                       │  │
│  │  - users table                                        │  │
│  │  - books table                                        │  │
│  └───────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
```

---

## 📂 Struktur File

### Frontend (Next.js)
```
frontend-nextjs/
├── lib/
│   └── api.ts              # ⭐ API Client Functions
├── types/
│   └── index.ts            # TypeScript Interfaces
├── app/
│   ├── login/
│   │   └── page.tsx        # Login Page (menggunakan api.login)
│   └── dashboard/
│       └── page.tsx        # Dashboard (menggunakan api CRUD)
```

### Backend (CodeIgniter)
```
backend/library-backend/
├── app/
│   ├── Controllers/
│   │   └── Api.php         # ⭐ API Controller
│   ├── Config/
│   │   ├── Routes.php      # API Routes
│   │   ├── Cors.php        # CORS Configuration
│   │   └── Filters.php     # CORS Filter
│   └── Models/
│       └── Book.php        # Book Model
```

---


## 🔧 BAGIAN 1: BACKEND (CodeIgniter)

### 1.1 API Controller (`app/Controllers/Api.php`)

**Lokasi:** `backend/library-backend/app/Controllers/Api.php`

**Fungsi:** Menangani semua request API dari frontend

#### Endpoint yang Tersedia:

##### 1️⃣ POST /api/login
**Fungsi:** Autentikasi user

**Request Body:**
```json
{
  "username": "admin",
  "password": "admin123"
}
```

**Response Success (200):**
```json
{
  "message": "Login successful",
  "user": {
    "id": "1",
    "username": "admin"
  }
}
```

**Response Error (401):**
```json
{
  "status": 401,
  "error": 401,
  "messages": {
    "error": "Invalid credentials"
  }
}
```

**Kode di Controller:**
```php
public function login()
{
    $json = $this->request->getJSON();
    $username = $json ? $json->username : $this->request->getVar('username');
    $password = $json ? $json->password : $this->request->getVar('password');

    if (!$username || !$password) {
        return $this->fail('Username and password are required', 400);
    }

    $user = $this->db->table('users')->where('username', $username)->get()->getRow();

    if (!$user) {
        return $this->fail('Invalid credentials', 401);
    }

    if (!password_verify($password, $user->password)) {
        return $this->fail('Invalid credentials', 401);
    }

    return $this->respond([
        'message' => 'Login successful', 
        'user' => [
            'id' => $user->id, 
            'username' => $user->username
        ]
    ]);
}
```

---


##### 2️⃣ GET /api/books
**Fungsi:** Mengambil semua data buku

**Request:** Tidak ada body

**Response Success (200):**
```json
[
  {
    "id": 1,
    "nama_buku": "Pemrograman Web",
    "nama_penerbit": "Gramedia",
    "tahun": 2023,
    "status": "tersedia"
  },
  {
    "id": 2,
    "nama_buku": "Database MySQL",
    "nama_penerbit": "Elex Media",
    "tahun": 2022,
    "status": "dipinjam"
  }
]
```

**Kode di Controller:**
```php
public function index()
{
    $data = $this->model->orderBy('id', 'DESC')->findAll();
    return $this->respond($data);
}
```

---

##### 3️⃣ POST /api/books
**Fungsi:** Menambah buku baru

**Request Body:**
```json
{
  "nama_buku": "Belajar Next.js",
  "nama_penerbit": "Informatika",
  "tahun": 2024,
  "status": "tersedia"
}
```

**Response Success (201):**
```json
{
  "status": "success",
  "data": {
    "nama_buku": "Belajar Next.js",
    "nama_penerbit": "Informatika",
    "tahun": 2024,
    "status": "tersedia"
  }
}
```

**Kode di Controller:**
```php
public function create()
{
    $json = $this->request->getJSON(true);
    
    if (!$json || empty($json['nama_buku']) || empty($json['nama_penerbit']) || empty($json['tahun'])) {
        return $this->failValidationErrors("Nama Buku, Penerbit dan Tahun wajib di isi");
    }

    $this->model->insert([
        'nama_buku' => $json['nama_buku'],
        'nama_penerbit' => $json['nama_penerbit'],
        'tahun' => $json['tahun'],
        'status' => $json['status'] ?? 'tersedia',
    ]);
    
    return $this->respondCreated(['status' => 'success', 'data' => $json]);
}
```

---


##### 4️⃣ PUT /api/books/:id
**Fungsi:** Update data buku

**URL:** `/api/books/1` (1 adalah ID buku)

**Request Body:**
```json
{
  "nama_buku": "Pemrograman Web Updated",
  "nama_penerbit": "Gramedia",
  "tahun": 2024,
  "status": "dipinjam"
}
```

**Response Success (200):**
```json
{
  "status": "success",
  "message": "Data berhasil di update"
}
```

**Kode di Controller:**
```php
public function update($id = null)
{
    $json = $this->request->getJSON(true);

    if (!$id || !$json) {
        return $this->fail("Data tidak ditemukan", 404);
    }
    
    if (empty($json['nama_buku']) || empty($json['nama_penerbit']) || empty($json['tahun'])) {
        return $this->failValidationErrors("Nama Buku, Penerbit dan Tahun wajib di isi");
    }
    
    $exist = $this->model->find($id);
    if (!$exist) {
        return $this->failNotFound("Data tidak ditemukan");
    }
    
    $this->model->update($id, [
        'nama_buku' => $json['nama_buku'],
        'nama_penerbit' => $json['nama_penerbit'],
        'tahun' => $json['tahun'],
        'status' => $json['status'] ?? 'tersedia',
    ]);
    
    return $this->respond([
        'status' => 'success',
        'message' => 'Data berhasil di update',
    ]);
}
```

---

##### 5️⃣ DELETE /api/books/:id
**Fungsi:** Hapus data buku

**URL:** `/api/books/1` (1 adalah ID buku)

**Request:** Tidak ada body

**Response Success (200):**
```json
{
  "status": "success",
  "message": "Data berhasil di hapus"
}
```

**Kode di Controller:**
```php
public function delete($id = null)
{
    if (!$id) {
        return $this->fail("id tidak boleh kosong", 400);
    }
    
    $data = $this->model->find($id);
    if (!$data) {
        return $this->failNotFound("Data tidak ditemukan");
    }
    
    $this->model->delete($id);
    
    return $this->respondDeleted([
        'status' => 'success',
        'message' => 'Data berhasil di hapus',
    ]);
}
```

---


### 1.2 Routes Configuration (`app/Config/Routes.php`)

**Lokasi:** `backend/library-backend/app/Config/Routes.php`

**Fungsi:** Mendefinisikan URL endpoint API

```php
$routes->group('api', function($routes) {
    // Login endpoint
    $routes->post('login', 'Api::login');
    $routes->post('auth/login', 'Api::login');
    
    // CORS preflight untuk login
    $routes->options('login', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    // CRUD Books - menggunakan resource routing
    $routes->resource('books', ['controller' => 'Api']);
    
    // CORS preflight untuk books
    $routes->options('books', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
    
    $routes->options('books/(:num)', function (): mixed {
        $response = service(name: 'response');
        return $response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Content-Type, Accept, X-Requested-With, Authorization')
            ->setStatusCode(200);
    });
});
```

**Penjelasan:**
- `$routes->group('api', ...)` - Semua route dalam group ini akan memiliki prefix `/api`
- `$routes->post('login', 'Api::login')` - POST request ke `/api/login` akan dihandle oleh method `login()` di controller `Api`
- `$routes->resource('books', ...)` - Otomatis membuat route untuk CRUD:
  - GET `/api/books` → `index()`
  - POST `/api/books` → `create()`
  - GET `/api/books/:id` → `show($id)`
  - PUT `/api/books/:id` → `update($id)`
  - DELETE `/api/books/:id` → `delete($id)`
- `$routes->options(...)` - Handle CORS preflight request (browser mengirim OPTIONS request sebelum POST/PUT/DELETE)

---


### 1.3 CORS Configuration (`app/Config/Cors.php`)

**Lokasi:** `backend/library-backend/app/Config/Cors.php`

**Fungsi:** Mengizinkan frontend dari domain berbeda untuk mengakses API

```php
public array $default = [
    'allowedOrigins' => ['*'], // Izinkan semua origin (untuk development)
    'allowedOriginsPatterns' => [],
    'supportsCredentials' => false,
    'allowedHeaders' => ['*'], // Izinkan semua headers
    'exposedHeaders' => [],
    'allowedMethods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
    'maxAge' => 7200,
];
```

**Penjelasan:**
- `allowedOrigins: ['*']` - Mengizinkan request dari semua domain
  - Untuk production, ganti dengan domain spesifik: `['https://yourdomain.com']`
- `allowedHeaders: ['*']` - Mengizinkan semua HTTP headers
- `allowedMethods` - HTTP methods yang diizinkan
- `maxAge: 7200` - Browser akan cache CORS preflight response selama 2 jam

**⚠️ PENTING untuk Production:**
```php
// Ganti dengan domain production Anda
'allowedOrigins' => ['https://yourdomain.com', 'https://www.yourdomain.com'],
'allowedHeaders' => ['Content-Type', 'Authorization', 'X-Requested-With'],
```

---

### 1.4 CORS Filter (`app/Config/Filters.php`)

**Lokasi:** `backend/library-backend/app/Config/Filters.php`

**Fungsi:** Mengaktifkan CORS filter untuk semua request

```php
public array $globals = [
    'before' => [
        'cors',  // ⭐ CORS filter dijalankan sebelum request
    ],
    'after' => [
        'cors',  // ⭐ CORS filter dijalankan setelah response
    ],
];
```

**Penjelasan:**
- Filter `cors` akan menambahkan CORS headers ke setiap response
- Dijalankan di `before` dan `after` untuk memastikan CORS headers selalu ada

---


## 🎨 BAGIAN 2: FRONTEND (Next.js)

### 2.1 TypeScript Types (`types/index.ts`)

**Lokasi:** `frontend-nextjs/types/index.ts`

**Fungsi:** Mendefinisikan tipe data untuk TypeScript

```typescript
export interface User {
  id: string;
  username: string;
}

export interface Book {
  id: number;
  nama_buku: string;
  nama_penerbit: string;
  tahun: number;
  status: 'tersedia' | 'dipinjam';
}

export interface LoginResponse {
  message: string;
  user: User;
}

export interface ApiResponse<T> {
  status: string;
  data?: T;
  message?: string;
}
```

**Penjelasan:**
- `User` - Tipe data untuk user yang login
- `Book` - Tipe data untuk buku (sesuai dengan struktur database)
- `LoginResponse` - Tipe data response dari API login
- `ApiResponse<T>` - Generic type untuk response API (bisa digunakan untuk berbagai data)

**Keuntungan TypeScript:**
- Auto-completion di editor
- Type checking saat compile
- Menghindari error karena typo atau tipe data salah

---


### 2.2 API Client Functions (`lib/api.ts`)

**Lokasi:** `frontend-nextjs/lib/api.ts`

**Fungsi:** Fungsi-fungsi untuk berkomunikasi dengan backend API

```typescript
import { Book, LoginResponse } from '@/types';

const API_URL = 'http://localhost:8080/api';

export const api = {
  // 1️⃣ Login Function
  async login(username: string, password: string): Promise<LoginResponse> {
    const response = await fetch(`${API_URL}/login`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username, password }),
    });
    
    if (!response.ok) {
      const error = await response.json();
      throw new Error(error.message || 'Login failed');
    }
    
    return response.json();
  },

  // 2️⃣ Get All Books
  async getBooks(): Promise<Book[]> {
    const response = await fetch(`${API_URL}/books`, {
      cache: 'no-store', // Tidak cache, selalu ambil data terbaru
    });
    return response.json();
  },

  // 3️⃣ Create Book
  async createBook(book: Omit<Book, 'id'>): Promise<void> {
    const response = await fetch(`${API_URL}/books`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(book),
    });
    
    if (!response.ok) {
      throw new Error('Failed to create book');
    }
  },

  // 4️⃣ Update Book
  async updateBook(id: number, book: Omit<Book, 'id'>): Promise<void> {
    const response = await fetch(`${API_URL}/books/${id}`, {
      method: 'PUT',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(book),
    });
    
    if (!response.ok) {
      throw new Error('Failed to update book');
    }
  },

  // 5️⃣ Delete Book
  async deleteBook(id: number): Promise<void> {
    const response = await fetch(`${API_URL}/books/${id}`, {
      method: 'DELETE',
    });
    
    if (!response.ok) {
      throw new Error('Failed to delete book');
    }
  },
};
```

**Penjelasan Detail:**

#### `fetch()` API
- Native JavaScript function untuk HTTP request
- Menggantikan XMLHttpRequest atau axios
- Return Promise yang resolve dengan Response object

#### Headers
```typescript
headers: { 'Content-Type': 'application/json' }
```
- Memberitahu server bahwa kita mengirim data JSON
- Server akan parse body sebagai JSON

#### Body
```typescript
body: JSON.stringify({ username, password })
```
- Convert JavaScript object ke JSON string
- Dikirim sebagai request body

#### Error Handling
```typescript
if (!response.ok) {
  throw new Error('...');
}
```
- `response.ok` adalah `true` jika status code 200-299
- Jika error, throw exception yang bisa di-catch di component

#### TypeScript Types
```typescript
async login(username: string, password: string): Promise<LoginResponse>
```
- Parameter `username` dan `password` harus string
- Return value adalah Promise yang resolve dengan `LoginResponse`
- TypeScript akan error jika kita salah menggunakan function ini

---


### 2.3 Login Page (`app/login/page.tsx`)

**Lokasi:** `frontend-nextjs/app/login/page.tsx`

**Fungsi:** Halaman login yang menggunakan API login

```typescript
'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { api } from '@/lib/api';

export default function LoginPage() {
  const router = useRouter();
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const [checking, setChecking] = useState(true);

  // Check if already logged in
  useEffect(() => {
    const userData = localStorage.getItem('user');
    if (userData) {
      router.replace('/dashboard');
    } else {
      setChecking(false);
    }
  }, [router]);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setLoading(true);

    try {
      // ⭐ Panggil API login
      const data = await api.login(username, password);
      
      // ⭐ Simpan user data ke localStorage
      localStorage.setItem('user', JSON.stringify(data.user));
      
      // ⭐ Redirect ke dashboard
      router.replace('/dashboard');
    } catch (err: any) {
      setError(err.message || 'Login failed');
    } finally {
      setLoading(false);
    }
  };

  if (checking) {
    return <div>Loading...</div>;
  }

  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-100">
      <div className="bg-white p-8 rounded-lg shadow-lg w-full max-w-md">
        <h2 className="text-2xl font-bold text-center mb-6">Login Admin</h2>
        
        <form onSubmit={handleSubmit}>
          <div className="mb-4">
            <label>Username</label>
            <input
              type="text"
              value={username}
              onChange={(e) => setUsername(e.target.value)}
              required
            />
          </div>

          <div className="mb-6">
            <label>Password</label>
            <input
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              required
            />
          </div>

          {error && <p className="text-red-500">{error}</p>}

          <button type="submit" disabled={loading}>
            {loading ? 'Loading...' : 'Masuk'}
          </button>
        </form>
      </div>
    </div>
  );
}
```

**Penjelasan Flow:**

1. **Check Authentication (useEffect)**
   ```typescript
   useEffect(() => {
     const userData = localStorage.getItem('user');
     if (userData) {
       router.replace('/dashboard'); // Sudah login, redirect ke dashboard
     }
   }, []);
   ```

2. **Handle Form Submit**
   ```typescript
   const handleSubmit = async (e: React.FormEvent) => {
     e.preventDefault(); // Prevent default form submission
     
     try {
       const data = await api.login(username, password);
       localStorage.setItem('user', JSON.stringify(data.user));
       router.replace('/dashboard');
     } catch (err) {
       setError(err.message);
     }
   };
   ```

3. **State Management**
   - `username`, `password` - Input values
   - `error` - Error message jika login gagal
   - `loading` - Loading state saat request API
   - `checking` - Loading state saat check authentication

---


### 2.4 Dashboard Page (`app/dashboard/page.tsx`)

**Lokasi:** `frontend-nextjs/app/dashboard/page.tsx`

**Fungsi:** Halaman dashboard dengan CRUD operations

```typescript
'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { api } from '@/lib/api';
import { Book, User } from '@/types';

export default function DashboardPage() {
  const router = useRouter();
  const [user, setUser] = useState<User | null>(null);
  const [books, setBooks] = useState<Book[]>([]);
  const [loading, setLoading] = useState(true);
  const [isAuthenticated, setIsAuthenticated] = useState(false);

  // 1️⃣ Check Authentication
  useEffect(() => {
    const userData = localStorage.getItem('user');
    if (!userData) {
      router.replace('/login'); // Belum login, redirect ke login
      return;
    }
    setUser(JSON.parse(userData));
    setIsAuthenticated(true);
    loadBooks(); // Load data buku
  }, [router]);

  // 2️⃣ Load Books from API
  const loadBooks = async () => {
    try {
      const data = await api.getBooks();
      setBooks(data);
    } catch (error) {
      console.error('Failed to load books:', error);
    } finally {
      setLoading(false);
    }
  };

  // 3️⃣ Create Book
  const handleCreate = async (formData) => {
    try {
      await api.createBook(formData);
      alert('Buku berhasil ditambahkan');
      loadBooks(); // Reload data
    } catch (error) {
      alert('Gagal menyimpan data');
    }
  };

  // 4️⃣ Update Book
  const handleUpdate = async (id: number, formData) => {
    try {
      await api.updateBook(id, formData);
      alert('Buku berhasil diupdate');
      loadBooks(); // Reload data
    } catch (error) {
      alert('Gagal menyimpan data');
    }
  };

  // 5️⃣ Delete Book
  const handleDelete = async (id: number) => {
    if (!confirm('Yakin ingin menghapus buku ini?')) return;
    
    try {
      await api.deleteBook(id);
      alert('Buku berhasil dihapus');
      loadBooks(); // Reload data
    } catch (error) {
      alert('Gagal menghapus buku');
    }
  };

  // 6️⃣ Logout
  const handleLogout = () => {
    localStorage.removeItem('user');
    router.replace('/login');
  };

  // Protected route check
  if (!isAuthenticated || !user) {
    return <div>Checking authentication...</div>;
  }

  return (
    <div>
      <header>
        <h1>📚 Perpustakaan</h1>
        <span>{user.username}</span>
        <button onClick={handleLogout}>Logout</button>
      </header>

      <main>
        <h2>Data Buku</h2>
        
        {loading ? (
          <div>Memuat data...</div>
        ) : (
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Buku</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {books.map((book, index) => (
                <tr key={book.id}>
                  <td>{index + 1}</td>
                  <td>{book.nama_buku}</td>
                  <td>{book.nama_penerbit}</td>
                  <td>{book.tahun}</td>
                  <td>{book.status}</td>
                  <td>
                    <button onClick={() => openEditModal(book)}>Edit</button>
                    <button onClick={() => handleDelete(book.id)}>Hapus</button>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </main>

      <button className="fab" onClick={openAddModal}>+</button>
    </div>
  );
}
```

**Penjelasan Flow:**

1. **Authentication Check**
   - Cek localStorage untuk user data
   - Jika tidak ada, redirect ke login
   - Jika ada, load data buku

2. **Load Books**
   - Panggil `api.getBooks()`
   - Simpan hasil ke state `books`
   - Tampilkan di tabel

3. **Create Book**
   - User klik FAB button
   - Tampilkan modal form
   - Submit form → panggil `api.createBook()`
   - Reload data dengan `loadBooks()`

4. **Update Book**
   - User klik tombol Edit
   - Tampilkan modal form dengan data existing
   - Submit form → panggil `api.updateBook(id, data)`
   - Reload data

5. **Delete Book**
   - User klik tombol Hapus
   - Konfirmasi dengan `confirm()`
   - Panggil `api.deleteBook(id)`
   - Reload data

6. **Logout**
   - Hapus user data dari localStorage
   - Redirect ke login

---


## 🔄 BAGIAN 3: FLOW KOMUNIKASI API

### 3.1 Flow Login

```
┌─────────────┐                                    ┌─────────────┐
│   Browser   │                                    │   Backend   │
│  (Next.js)  │                                    │(CodeIgniter)│
└─────────────┘                                    └─────────────┘
       │                                                   │
       │  1. User input username & password               │
       │      dan klik tombol "Masuk"                     │
       │                                                   │
       │  2. POST /api/login                              │
       │     Headers: Content-Type: application/json      │
       │     Body: {"username":"admin","password":"..."}  │
       ├──────────────────────────────────────────────────>│
       │                                                   │
       │                                3. Cek di database │
       │                                   users table     │
       │                                4. Verify password │
       │                                                   │
       │  5. Response 200 OK                              │
       │     {"message":"Login successful",               │
       │      "user":{"id":"1","username":"admin"}}       │
       │<──────────────────────────────────────────────────┤
       │                                                   │
       │  6. Simpan user data ke localStorage             │
       │     localStorage.setItem('user', ...)            │
       │                                                   │
       │  7. Redirect ke /dashboard                       │
       │                                                   │
```

**Kode yang Terlibat:**

**Frontend (Login Page):**
```typescript
const data = await api.login(username, password);
localStorage.setItem('user', JSON.stringify(data.user));
router.replace('/dashboard');
```

**Frontend (API Client):**
```typescript
async login(username: string, password: string) {
  const response = await fetch('http://localhost:8080/api/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ username, password }),
  });
  return response.json();
}
```

**Backend (Controller):**
```php
public function login() {
    $json = $this->request->getJSON();
    $user = $this->db->table('users')
        ->where('username', $json->username)
        ->get()->getRow();
    
    if (password_verify($json->password, $user->password)) {
        return $this->respond([
            'message' => 'Login successful',
            'user' => ['id' => $user->id, 'username' => $user->username]
        ]);
    }
}
```

---


### 3.2 Flow Get Books (Read)

```
┌─────────────┐                                    ┌─────────────┐
│   Browser   │                                    │   Backend   │
└─────────────┘                                    └─────────────┘
       │                                                   │
       │  1. User buka halaman dashboard                  │
       │                                                   │
       │  2. GET /api/books                               │
       ├──────────────────────────────────────────────────>│
       │                                                   │
       │                                3. Query database  │
       │                                   SELECT * FROM   │
       │                                   books ORDER BY  │
       │                                   id DESC         │
       │                                                   │
       │  4. Response 200 OK                              │
       │     [{"id":1,"nama_buku":"...","status":"..."},  │
       │      {"id":2,"nama_buku":"...","status":"..."}]  │
       │<──────────────────────────────────────────────────┤
       │                                                   │
       │  5. Simpan ke state: setBooks(data)              │
       │                                                   │
       │  6. Render tabel dengan data                     │
       │                                                   │
```

**Kode:**

**Frontend:**
```typescript
const loadBooks = async () => {
  const data = await api.getBooks();
  setBooks(data);
};

useEffect(() => {
  loadBooks();
}, []);
```

**Backend:**
```php
public function index() {
    $data = $this->model->orderBy('id', 'DESC')->findAll();
    return $this->respond($data);
}
```

---

### 3.3 Flow Create Book

```
┌─────────────┐                                    ┌─────────────┐
│   Browser   │                                    │   Backend   │
└─────────────┘                                    └─────────────┘
       │                                                   │
       │  1. User klik FAB button (+)                     │
       │  2. Tampilkan modal form                         │
       │  3. User isi form dan klik "Simpan"              │
       │                                                   │
       │  4. POST /api/books                              │
       │     Headers: Content-Type: application/json      │
       │     Body: {"nama_buku":"...","nama_penerbit":    │
       │            "...","tahun":2024,"status":"..."}    │
       ├──────────────────────────────────────────────────>│
       │                                                   │
       │                                5. Validasi data   │
       │                                6. INSERT INTO     │
       │                                   books table     │
       │                                                   │
       │  7. Response 201 Created                         │
       │     {"status":"success","data":{...}}            │
       │<──────────────────────────────────────────────────┤
       │                                                   │
       │  8. Tutup modal                                  │
       │  9. Reload data: loadBooks()                     │
       │                                                   │
       │  10. GET /api/books (untuk refresh data)         │
       ├──────────────────────────────────────────────────>│
       │<──────────────────────────────────────────────────┤
       │                                                   │
```

**Kode:**

**Frontend:**
```typescript
const handleSubmit = async (e) => {
  e.preventDefault();
  await api.createBook(formData);
  alert('Buku berhasil ditambahkan');
  setShowModal(false);
  loadBooks(); // Reload data
};
```

**Backend:**
```php
public function create() {
    $json = $this->request->getJSON(true);
    
    $this->model->insert([
        'nama_buku' => $json['nama_buku'],
        'nama_penerbit' => $json['nama_penerbit'],
        'tahun' => $json['tahun'],
        'status' => $json['status'] ?? 'tersedia',
    ]);
    
    return $this->respondCreated(['status' => 'success', 'data' => $json]);
}
```

---


### 3.4 Flow Update Book

```
┌─────────────┐                                    ┌─────────────┐
│   Browser   │                                    │   Backend   │
└─────────────┘                                    └─────────────┘
       │                                                   │
       │  1. User klik tombol "Edit" pada buku ID 5       │
       │  2. Tampilkan modal dengan data existing         │
       │  3. User ubah data dan klik "Simpan"             │
       │                                                   │
       │  4. PUT /api/books/5                             │
       │     Headers: Content-Type: application/json      │
       │     Body: {"nama_buku":"Updated","..."}          │
       ├──────────────────────────────────────────────────>│
       │                                                   │
       │                                5. Cek ID exists   │
       │                                6. UPDATE books    │
       │                                   SET ... WHERE   │
       │                                   id = 5          │
       │                                                   │
       │  7. Response 200 OK                              │
       │     {"status":"success","message":"..."}         │
       │<──────────────────────────────────────────────────┤
       │                                                   │
       │  8. Tutup modal                                  │
       │  9. Reload data: loadBooks()                     │
       │                                                   │
```

**Kode:**

**Frontend:**
```typescript
const handleUpdate = async (id: number, formData) => {
  await api.updateBook(id, formData);
  alert('Buku berhasil diupdate');
  setShowModal(false);
  loadBooks();
};
```

**Backend:**
```php
public function update($id = null) {
    $json = $this->request->getJSON(true);
    
    $exist = $this->model->find($id);
    if (!$exist) {
        return $this->failNotFound("Data tidak ditemukan");
    }
    
    $this->model->update($id, [
        'nama_buku' => $json['nama_buku'],
        'nama_penerbit' => $json['nama_penerbit'],
        'tahun' => $json['tahun'],
        'status' => $json['status'],
    ]);
    
    return $this->respond(['status' => 'success', 'message' => 'Data berhasil di update']);
}
```

---

### 3.5 Flow Delete Book

```
┌─────────────┐                                    ┌─────────────┐
│   Browser   │                                    │   Backend   │
└─────────────┘                                    └─────────────┘
       │                                                   │
       │  1. User klik tombol "Hapus" pada buku ID 5      │
       │  2. Tampilkan konfirmasi: "Yakin hapus?"         │
       │  3. User klik "OK"                               │
       │                                                   │
       │  4. DELETE /api/books/5                          │
       ├──────────────────────────────────────────────────>│
       │                                                   │
       │                                5. Cek ID exists   │
       │                                6. DELETE FROM     │
       │                                   books WHERE     │
       │                                   id = 5          │
       │                                                   │
       │  7. Response 200 OK                              │
       │     {"status":"success","message":"..."}         │
       │<──────────────────────────────────────────────────┤
       │                                                   │
       │  8. Alert: "Buku berhasil dihapus"               │
       │  9. Reload data: loadBooks()                     │
       │                                                   │
```

**Kode:**

**Frontend:**
```typescript
const handleDelete = async (id: number) => {
  if (!confirm('Yakin ingin menghapus buku ini?')) return;
  
  await api.deleteBook(id);
  alert('Buku berhasil dihapus');
  loadBooks();
};
```

**Backend:**
```php
public function delete($id = null) {
    $data = $this->model->find($id);
    if (!$data) {
        return $this->failNotFound("Data tidak ditemukan");
    }
    
    $this->model->delete($id);
    
    return $this->respondDeleted([
        'status' => 'success',
        'message' => 'Data berhasil di hapus',
    ]);
}
```

---


## 🔐 BAGIAN 4: SECURITY & BEST PRACTICES

### 4.1 CORS (Cross-Origin Resource Sharing)

**Apa itu CORS?**
Browser memblokir request dari domain berbeda untuk keamanan. CORS mengizinkan request dari domain tertentu.

**Contoh:**
- Frontend: `http://localhost:3001`
- Backend: `http://localhost:8080`
- Tanpa CORS: Browser akan block request
- Dengan CORS: Backend mengirim header yang mengizinkan request

**CORS Headers:**
```
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS
Access-Control-Allow-Headers: Content-Type, Authorization
```

**Preflight Request:**
Browser mengirim OPTIONS request sebelum POST/PUT/DELETE untuk cek apakah diizinkan.

```
Browser → OPTIONS /api/books → Backend
Backend → 200 OK + CORS headers → Browser
Browser → POST /api/books → Backend (actual request)
```

---

### 4.2 Authentication & Authorization

**Current Implementation:**
- Login → Backend verify password → Return user data
- Frontend simpan user data di localStorage
- Setiap page check localStorage untuk authentication

**⚠️ Kelemahan:**
- localStorage bisa dimanipulasi
- Tidak ada token/session validation
- Tidak ada expiry time

**✅ Recommended (untuk production):**

1. **JWT (JSON Web Token)**
   ```typescript
   // Backend return JWT token
   return {
     token: 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...',
     user: { id: 1, username: 'admin' }
   };
   
   // Frontend simpan token
   localStorage.setItem('token', data.token);
   
   // Kirim token di setiap request
   headers: {
     'Authorization': `Bearer ${token}`
   }
   ```

2. **Backend Verify Token**
   ```php
   // Middleware untuk verify JWT
   $token = $request->getHeaderLine('Authorization');
   $decoded = JWT::decode($token, $key);
   ```

3. **Token Expiry**
   ```typescript
   // Token expire setelah 1 jam
   const token = jwt.sign(
     { userId: user.id },
     secretKey,
     { expiresIn: '1h' }
   );
   ```

---


### 4.3 Error Handling

**Frontend Error Handling:**

```typescript
try {
  const data = await api.login(username, password);
  // Success
} catch (error) {
  // Error dari backend atau network error
  if (error.message) {
    setError(error.message); // Tampilkan ke user
  } else {
    setError('Network error'); // Connection failed
  }
}
```

**Backend Error Responses:**

```php
// 400 Bad Request - Invalid input
return $this->fail('Username and password are required', 400);

// 401 Unauthorized - Invalid credentials
return $this->fail('Invalid credentials', 401);

// 404 Not Found - Data tidak ditemukan
return $this->failNotFound('Data tidak ditemukan');

// 422 Validation Error
return $this->failValidationErrors('Nama Buku wajib diisi');

// 500 Internal Server Error
return $this->failServerError('Something went wrong');
```

**HTTP Status Codes:**
- `200 OK` - Request berhasil
- `201 Created` - Data berhasil dibuat
- `400 Bad Request` - Input tidak valid
- `401 Unauthorized` - Tidak terautentikasi
- `403 Forbidden` - Tidak ada permission
- `404 Not Found` - Data tidak ditemukan
- `422 Unprocessable Entity` - Validation error
- `500 Internal Server Error` - Server error

---

### 4.4 Input Validation

**Frontend Validation:**
```typescript
// HTML5 validation
<input type="text" required minLength={3} maxLength={100} />
<input type="number" min={1900} max={2100} />

// JavaScript validation
if (!formData.nama_buku || formData.nama_buku.trim() === '') {
  alert('Nama buku wajib diisi');
  return;
}
```

**Backend Validation:**
```php
// Check required fields
if (empty($json['nama_buku']) || empty($json['nama_penerbit'])) {
    return $this->failValidationErrors('Nama Buku dan Penerbit wajib diisi');
}

// Validate data type
if (!is_numeric($json['tahun'])) {
    return $this->fail('Tahun harus berupa angka', 400);
}

// Validate range
if ($json['tahun'] < 1900 || $json['tahun'] > 2100) {
    return $this->fail('Tahun tidak valid', 400);
}
```

---

### 4.5 SQL Injection Prevention

**✅ AMAN - Menggunakan Query Builder:**
```php
// CodeIgniter Query Builder otomatis escape input
$this->db->table('users')
    ->where('username', $username)
    ->get();

// Model method juga aman
$this->model->find($id);
$this->model->insert($data);
```

**❌ TIDAK AMAN - Raw Query:**
```php
// JANGAN LAKUKAN INI!
$query = "SELECT * FROM users WHERE username = '$username'";
// Vulnerable to SQL injection: admin' OR '1'='1
```

---


## 🚀 BAGIAN 5: TESTING & DEBUGGING

### 5.1 Testing API dengan Browser DevTools

**1. Buka DevTools (F12)**

**2. Tab Network:**
- Lihat semua HTTP requests
- Klik request untuk melihat detail:
  - Headers (request & response)
  - Payload (request body)
  - Response (data yang diterima)
  - Timing (berapa lama request)

**3. Tab Console:**
- Lihat console.log() output
- Lihat error messages
- Test API manual:
  ```javascript
  // Test di console
  fetch('http://localhost:8080/api/books')
    .then(r => r.json())
    .then(data => console.log(data));
  ```

---

### 5.2 Testing API dengan cURL

**Login:**
```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'
```

**Get Books:**
```bash
curl http://localhost:8080/api/books
```

**Create Book:**
```bash
curl -X POST http://localhost:8080/api/books \
  -H "Content-Type: application/json" \
  -d '{"nama_buku":"Test Book","nama_penerbit":"Test","tahun":2024,"status":"tersedia"}'
```

**Update Book:**
```bash
curl -X PUT http://localhost:8080/api/books/1 \
  -H "Content-Type: application/json" \
  -d '{"nama_buku":"Updated Book","nama_penerbit":"Test","tahun":2024,"status":"tersedia"}'
```

**Delete Book:**
```bash
curl -X DELETE http://localhost:8080/api/books/1
```

---

### 5.3 Testing API dengan Postman

**1. Install Postman** (https://www.postman.com/)

**2. Create Collection:** "Perpustakaan API"

**3. Add Requests:**

**Login:**
- Method: POST
- URL: `http://localhost:8080/api/login`
- Headers: `Content-Type: application/json`
- Body (raw JSON):
  ```json
  {
    "username": "admin",
    "password": "admin123"
  }
  ```

**Get Books:**
- Method: GET
- URL: `http://localhost:8080/api/books`

**Create Book:**
- Method: POST
- URL: `http://localhost:8080/api/books`
- Headers: `Content-Type: application/json`
- Body (raw JSON):
  ```json
  {
    "nama_buku": "Test Book",
    "nama_penerbit": "Test Publisher",
    "tahun": 2024,
    "status": "tersedia"
  }
  ```

---


### 5.4 Common Issues & Solutions

#### ❌ CORS Error
**Error:**
```
Access to fetch at 'http://localhost:8080/api/login' from origin 
'http://localhost:3001' has been blocked by CORS policy
```

**Solution:**
1. Cek `app/Config/Cors.php` - pastikan origin diizinkan
2. Cek `app/Config/Filters.php` - pastikan CORS filter aktif
3. Restart backend server

---

#### ❌ 404 Not Found
**Error:**
```
Can't find a route for 'POST: api/books'
```

**Solution:**
1. Cek `app/Config/Routes.php` - pastikan route terdaftar
2. Cek method di controller - pastikan nama method benar
3. Cek HTTP method - POST/GET/PUT/DELETE harus sesuai

---

#### ❌ Network Error / Failed to Fetch
**Error:**
```
TypeError: Failed to fetch
```

**Solution:**
1. Cek backend server berjalan di port 8080
2. Cek URL di `lib/api.ts` - pastikan benar
3. Cek firewall/antivirus - mungkin block connection
4. Cek browser console untuk detail error

---

#### ❌ 401 Unauthorized
**Error:**
```
{"status":401,"error":"Invalid credentials"}
```

**Solution:**
1. Cek username dan password benar
2. Cek password hash di database
3. Cek function `password_verify()` di backend

---

#### ❌ Data Tidak Muncul di Dashboard
**Solution:**
1. Buka DevTools → Network tab
2. Cek apakah request GET /api/books berhasil (status 200)
3. Cek response data - apakah ada data?
4. Cek console untuk error JavaScript
5. Cek state management - apakah `setBooks()` dipanggil?

---


## 📊 BAGIAN 6: DEPLOYMENT

### 6.1 Environment Variables

**Frontend (.env.local):**
```env
NEXT_PUBLIC_API_URL=https://api.yourdomain.com/api
```

**Update `lib/api.ts`:**
```typescript
const API_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8080/api';
```

**Backend (.env):**
```env
CI_ENVIRONMENT = production

database.default.hostname = your-db-host
database.default.database = your-db-name
database.default.username = your-db-user
database.default.password = your-db-password
```

---

### 6.2 CORS untuk Production

**Update `app/Config/Cors.php`:**
```php
public array $default = [
    'allowedOrigins' => [
        'https://yourdomain.com',
        'https://www.yourdomain.com'
    ],
    'allowedOriginsPatterns' => [],
    'supportsCredentials' => false,
    'allowedHeaders' => ['Content-Type', 'Authorization', 'X-Requested-With'],
    'exposedHeaders' => [],
    'allowedMethods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
    'maxAge' => 7200,
];
```

---

### 6.3 Build & Deploy

**Frontend (Next.js):**
```bash
# Build production
npm run build

# Start production server
npm run start

# Or deploy to Vercel (recommended)
vercel deploy
```

**Backend (CodeIgniter):**
```bash
# Upload ke server via FTP/SSH
# Set permissions
chmod -R 755 writable/
chmod -R 755 public/

# Update .env untuk production
CI_ENVIRONMENT = production
```

---

## 📚 BAGIAN 7: RESOURCES

### Documentation
- **Next.js:** https://nextjs.org/docs
- **CodeIgniter 4:** https://codeigniter.com/user_guide/
- **Fetch API:** https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API
- **TypeScript:** https://www.typescriptlang.org/docs/

### Tools
- **Postman:** https://www.postman.com/
- **VS Code:** https://code.visualstudio.com/
- **Chrome DevTools:** Built-in browser

### Learning
- **REST API:** https://restfulapi.net/
- **HTTP Methods:** https://developer.mozilla.org/en-US/docs/Web/HTTP/Methods
- **CORS:** https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS

---

## ✅ CHECKLIST

### Backend Setup
- [ ] CodeIgniter installed
- [ ] Database created & migrated
- [ ] User seeded (admin/admin123)
- [ ] CORS configured
- [ ] API routes defined
- [ ] Server running on port 8080

### Frontend Setup
- [ ] Next.js installed
- [ ] TypeScript configured
- [ ] Tailwind CSS working
- [ ] API client functions created
- [ ] Login page working
- [ ] Dashboard page working
- [ ] Server running on port 3001

### Testing
- [ ] Login berhasil
- [ ] Get books berhasil
- [ ] Create book berhasil
- [ ] Update book berhasil
- [ ] Delete book berhasil
- [ ] Logout berhasil
- [ ] Protected routes working

---

## 🎉 SELESAI!

Dokumentasi lengkap integrasi API antara Frontend (Next.js) dan Backend (CodeIgniter) sudah selesai!

**Quick Start:**
```bash
# Terminal 1 - Backend
cd backend/library-backend
php spark serve --port=8080

# Terminal 2 - Frontend
cd frontend-nextjs
npm run dev
```

**Access:**
- Frontend: http://localhost:3001
- Backend API: http://localhost:8080/api
- Login: admin / admin123

Happy Coding! 🚀
