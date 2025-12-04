# 📡 INTEGRASI FRONTEND: MENAMPILKAN DATA DARI API (FETCH)

## 📋 Daftar Isi
1. [Pengenalan Fetch API](#pengenalan-fetch-api)
2. [Cara Menggunakan Fetch](#cara-menggunakan-fetch)
3. [Menampilkan Data JSON ke HTML](#menampilkan-data-json-ke-html)
4. [Error Handling](#error-handling)
5. [Contoh Lengkap](#contoh-lengkap)

---

## 🎯 Pengenalan Fetch API

### Apa itu Fetch?

**Fetch API** adalah cara modern untuk melakukan HTTP request di JavaScript. Fetch menggantikan XMLHttpRequest yang lebih lama dan rumit.

**Keuntungan Fetch:**
- ✅ Syntax lebih sederhana dan mudah dibaca
- ✅ Menggunakan Promise (async/await)
- ✅ Built-in di browser modern
- ✅ Mendukung semua HTTP methods (GET, POST, PUT, DELETE)
- ✅ Otomatis handle JSON

**Syntax Dasar:**
```javascript
fetch(url, options)
  .then(response => response.json())
  .then(data => console.log(data))
  .catch(error => console.error(error));
```

---

## 🔧 Cara Menggunakan Fetch

### 1. GET Request (Mengambil Data)

**Contoh: Mengambil semua buku**

```javascript
// Cara 1: Menggunakan .then()
fetch('http://localhost:8080/api/books')
  .then(response => {
    // Cek apakah response berhasil (status 200-299)
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    // Parse JSON
    return response.json();
  })
  .then(data => {
    // Data sudah dalam bentuk JavaScript object/array
    console.log('Data buku:', data);
    // Tampilkan ke HTML
    displayBooks(data);
  })
  .catch(error => {
    // Handle error
    console.error('Error:', error);
    alert('Gagal memuat data buku');
  });
```

```javascript
// Cara 2: Menggunakan async/await (Lebih Modern)
async function loadBooks() {
  try {
    const response = await fetch('http://localhost:8080/api/books');
    
    if (!response.ok) {
      throw new Error('Network response was not ok');
    }
    
    const data = await response.json();
    console.log('Data buku:', data);
    displayBooks(data);
    
  } catch (error) {
    console.error('Error:', error);
    alert('Gagal memuat data buku');
  }
}

// Panggil function
loadBooks();
```

**Penjelasan:**
1. `fetch(url)` - Kirim request ke server
2. `response.ok` - Cek apakah status code 200-299 (sukses)
3. `response.json()` - Parse response body dari JSON string ke JavaScript object
4. `data` - Data yang sudah di-parse, siap digunakan
5. `catch` - Tangkap error jika ada masalah (network error, server error, dll)

---

### 2. POST Request (Mengirim Data)

**Contoh: Menambah buku baru**

```javascript
async function createBook() {
  // Data yang akan dikirim
  const bookData = {
    nama_buku: 'Pemrograman JavaScript',
    nama_penerbit: 'Gramedia',
    tahun: 2024,
    status: 'tersedia'
  };

  try {
    const response = await fetch('http://localhost:8080/api/books', {
      method: 'POST',                              // HTTP method
      headers: {
        'Content-Type': 'application/json'         // Tipe data yang dikirim
      },
      body: JSON.stringify(bookData)               // Convert object ke JSON string
    });

    if (!response.ok) {
      throw new Error('Failed to create book');
    }

    const result = await response.json();
    console.log('Buku berhasil ditambahkan:', result);
    alert('Buku berhasil ditambahkan!');
    
    // Reload data
    loadBooks();
    
  } catch (error) {
    console.error('Error:', error);
    alert('Gagal menambahkan buku');
  }
}
```

**Penjelasan:**
1. `method: 'POST'` - Tentukan HTTP method
2. `headers` - Set Content-Type agar server tahu kita kirim JSON
3. `JSON.stringify()` - Convert JavaScript object ke JSON string
4. `body` - Data yang dikirim ke server

---

### 3. PUT Request (Update Data)

**Contoh: Update buku**

```javascript
async function updateBook(id) {
  const updatedData = {
    nama_buku: 'Pemrograman JavaScript (Updated)',
    nama_penerbit: 'Gramedia',
    tahun: 2024,
    status: 'dipinjam'
  };

  try {
    const response = await fetch(`http://localhost:8080/api/books/${id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(updatedData)
    });

    if (!response.ok) {
      throw new Error('Failed to update book');
    }

    const result = await response.json();
    console.log('Buku berhasil diupdate:', result);
    alert('Buku berhasil diupdate!');
    loadBooks();
    
  } catch (error) {
    console.error('Error:', error);
    alert('Gagal mengupdate buku');
  }
}

// Panggil dengan ID buku
updateBook(1);
```

---

### 4. DELETE Request (Hapus Data)

**Contoh: Hapus buku**

```javascript
async function deleteBook(id) {
  // Konfirmasi dulu
  if (!confirm('Yakin ingin menghapus buku ini?')) {
    return;
  }

  try {
    const response = await fetch(`http://localhost:8080/api/books/${id}`, {
      method: 'DELETE'
    });

    if (!response.ok) {
      throw new Error('Failed to delete book');
    }

    const result = await response.json();
    console.log('Buku berhasil dihapus:', result);
    alert('Buku berhasil dihapus!');
    loadBooks();
    
  } catch (error) {
    console.error('Error:', error);
    alert('Gagal menghapus buku');
  }
}

// Panggil dengan ID buku
deleteBook(1);
```

---

## 📊 Menampilkan Data JSON ke HTML

### Contoh 1: Menampilkan ke Tabel

**HTML:**
```html
<table id="bookTable">
  <thead>
    <tr>
      <th>No</th>
      <th>Nama Buku</th>
      <th>Penerbit</th>
      <th>Tahun</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody id="bookTableBody">
    <!-- Data akan diisi oleh JavaScript -->
  </tbody>
</table>
```

**JavaScript:**
```javascript
async function loadBooks() {
  try {
    const response = await fetch('http://localhost:8080/api/books');
    const books = await response.json();
    
    // Tampilkan ke tabel
    displayBooksInTable(books);
    
  } catch (error) {
    console.error('Error:', error);
  }
}

function displayBooksInTable(books) {
  const tbody = document.getElementById('bookTableBody');
  
  // Kosongkan tabel dulu
  tbody.innerHTML = '';
  
  // Cek apakah ada data
  if (books.length === 0) {
    tbody.innerHTML = '<tr><td colspan="5">Tidak ada data</td></tr>';
    return;
  }
  
  // Loop setiap buku
  books.forEach((book, index) => {
    // Buat baris baru
    const row = document.createElement('tr');
    
    // Isi kolom-kolom
    row.innerHTML = `
      <td>${index + 1}</td>
      <td>${book.nama_buku}</td>
      <td>${book.nama_penerbit}</td>
      <td>${book.tahun}</td>
      <td>
        <span class="badge ${book.status}">
          ${book.status}
        </span>
      </td>
    `;
    
    // Tambahkan ke tbody
    tbody.appendChild(row);
  });
}

// Panggil saat halaman dimuat
document.addEventListener('DOMContentLoaded', loadBooks);
```

**Penjelasan:**
1. `fetch()` - Ambil data dari API
2. `response.json()` - Parse JSON ke array JavaScript
3. `forEach()` - Loop setiap item dalam array
4. `createElement()` - Buat element HTML baru
5. `innerHTML` - Set isi HTML
6. `appendChild()` - Tambahkan element ke DOM

---

### Contoh 2: Menampilkan ke Card/List

**HTML:**
```html
<div id="bookList" class="book-list">
  <!-- Cards akan diisi oleh JavaScript -->
</div>
```

**JavaScript:**
```javascript
function displayBooksAsCards(books) {
  const container = document.getElementById('bookList');
  container.innerHTML = '';
  
  books.forEach(book => {
    // Buat card element
    const card = document.createElement('div');
    card.className = 'book-card';
    
    card.innerHTML = `
      <h3>${book.nama_buku}</h3>
      <p><strong>Penerbit:</strong> ${book.nama_penerbit}</p>
      <p><strong>Tahun:</strong> ${book.tahun}</p>
      <p><strong>Status:</strong> 
        <span class="badge ${book.status}">${book.status}</span>
      </p>
      <div class="actions">
        <button onclick="editBook(${book.id})">Edit</button>
        <button onclick="deleteBook(${book.id})">Hapus</button>
      </div>
    `;
    
    container.appendChild(card);
  });
}
```

---

### Contoh 3: Menampilkan ke Dropdown/Select

**HTML:**
```html
<select id="bookSelect">
  <option value="">-- Pilih Buku --</option>
</select>
```

**JavaScript:**
```javascript
async function loadBooksToDropdown() {
  try {
    const response = await fetch('http://localhost:8080/api/books');
    const books = await response.json();
    
    const select = document.getElementById('bookSelect');
    
    // Filter hanya buku yang tersedia
    const availableBooks = books.filter(book => book.status === 'tersedia');
    
    availableBooks.forEach(book => {
      const option = document.createElement('option');
      option.value = book.id;
      option.textContent = book.nama_buku;
      select.appendChild(option);
    });
    
  } catch (error) {
    console.error('Error:', error);
  }
}
```

---


## ⚠️ Error Handling & Troubleshooting

### 1. CORS Error

**Error Message:**
```
Access to fetch at 'http://localhost:8080/api/books' from origin 
'http://localhost:3000' has been blocked by CORS policy
```

**Penyebab:**
- Browser memblokir request dari domain berbeda untuk keamanan
- Backend belum mengizinkan origin frontend

**Solusi:**

**Backend (CodeIgniter) - `app/Config/Cors.php`:**
```php
public array $default = [
    'allowedOrigins' => ['*'],  // Izinkan semua origin (development)
    // Atau spesifik:
    // 'allowedOrigins' => ['http://localhost:3000', 'http://localhost:3001'],
    'allowedHeaders' => ['*'],
    'allowedMethods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
];
```

**Backend - `app/Config/Filters.php`:**
```php
public array $globals = [
    'before' => ['cors'],
    'after' => ['cors'],
];
```

**Restart backend server setelah perubahan!**

---

### 2. URL Salah

**Error Message:**
```
GET http://localhost:8080/api/book 404 (Not Found)
```

**Penyebab:**
- Typo di URL (book vs books)
- Endpoint tidak ada di backend
- Port salah

**Solusi:**
```javascript
// ❌ SALAH
fetch('http://localhost:8080/api/book')  // Harusnya 'books'

// ✅ BENAR
fetch('http://localhost:8080/api/books')

// Cek endpoint yang tersedia:
// GET  /api/books      - Get all books
// POST /api/books      - Create book
// GET  /api/books/:id  - Get single book
// PUT  /api/books/:id  - Update book
// DELETE /api/books/:id - Delete book
```

**Tips:**
- Gunakan konstanta untuk URL
```javascript
const API_URL = 'http://localhost:8080/api';

fetch(`${API_URL}/books`)
fetch(`${API_URL}/books/${id}`)
```

---

### 3. Network Error / Failed to Fetch

**Error Message:**
```
TypeError: Failed to fetch
```

**Penyebab:**
- Backend server tidak berjalan
- Firewall/antivirus block connection
- Internet/network issue

**Solusi:**
1. **Cek backend server berjalan:**
```bash
# Terminal
cd backend/library-backend
php spark serve --port=8080
```

2. **Test API dengan browser:**
```
http://localhost:8080/api/books
```
Jika muncul data JSON, berarti backend OK.

3. **Cek firewall:**
- Windows: Allow PHP di Windows Firewall
- Antivirus: Whitelist localhost

---

### 4. JSON Parse Error

**Error Message:**
```
SyntaxError: Unexpected token < in JSON at position 0
```

**Penyebab:**
- Response bukan JSON (mungkin HTML error page)
- Backend return error HTML

**Solusi:**
```javascript
async function loadBooks() {
  try {
    const response = await fetch('http://localhost:8080/api/books');
    
    // Cek content-type
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
      throw new Error('Response bukan JSON');
    }
    
    const data = await response.json();
    displayBooks(data);
    
  } catch (error) {
    console.error('Error:', error);
    // Tampilkan error ke user
    document.getElementById('bookList').innerHTML = 
      '<div class="error">Gagal memuat data. Cek console untuk detail.</div>';
  }
}
```

---

### 5. Status Code Error (400, 401, 404, 500)

**Error Messages:**
- `400 Bad Request` - Data yang dikirim tidak valid
- `401 Unauthorized` - Tidak terautentikasi
- `404 Not Found` - Endpoint tidak ditemukan
- `500 Internal Server Error` - Error di backend

**Solusi:**
```javascript
async function createBook(bookData) {
  try {
    const response = await fetch('http://localhost:8080/api/books', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(bookData)
    });

    // Handle berbagai status code
    if (response.status === 400) {
      const error = await response.json();
      alert('Data tidak valid: ' + error.message);
      return;
    }
    
    if (response.status === 401) {
      alert('Anda harus login terlebih dahulu');
      window.location.href = '/login.html';
      return;
    }
    
    if (response.status === 404) {
      alert('Endpoint tidak ditemukan. Cek URL API.');
      return;
    }
    
    if (response.status === 500) {
      alert('Server error. Coba lagi nanti.');
      return;
    }
    
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    const result = await response.json();
    alert('Buku berhasil ditambahkan!');
    
  } catch (error) {
    console.error('Error:', error);
    alert('Terjadi kesalahan: ' + error.message);
  }
}
```

---

### 6. Timeout Error

**Penyebab:**
- Request terlalu lama
- Backend lambat
- Network lambat

**Solusi:**
```javascript
// Tambahkan timeout
async function fetchWithTimeout(url, options = {}, timeout = 5000) {
  const controller = new AbortController();
  const id = setTimeout(() => controller.abort(), timeout);
  
  try {
    const response = await fetch(url, {
      ...options,
      signal: controller.signal
    });
    clearTimeout(id);
    return response;
  } catch (error) {
    clearTimeout(id);
    if (error.name === 'AbortError') {
      throw new Error('Request timeout');
    }
    throw error;
  }
}

// Gunakan
try {
  const response = await fetchWithTimeout('http://localhost:8080/api/books', {}, 5000);
  const data = await response.json();
} catch (error) {
  if (error.message === 'Request timeout') {
    alert('Request terlalu lama. Coba lagi.');
  }
}
```

---

### 7. Data Tidak Muncul di HTML

**Penyebab:**
- Selector salah
- Data belum di-parse
- Timing issue

**Solusi:**
```javascript
async function loadBooks() {
  try {
    const response = await fetch('http://localhost:8080/api/books');
    const books = await response.json();
    
    // Debug: Cek data
    console.log('Books data:', books);
    console.log('Jumlah buku:', books.length);
    
    // Cek apakah element ada
    const container = document.getElementById('bookList');
    if (!container) {
      console.error('Element #bookList tidak ditemukan!');
      return;
    }
    
    // Cek apakah data array
    if (!Array.isArray(books)) {
      console.error('Data bukan array:', books);
      return;
    }
    
    // Tampilkan
    displayBooks(books);
    
  } catch (error) {
    console.error('Error:', error);
  }
}

// Pastikan DOM sudah ready
document.addEventListener('DOMContentLoaded', loadBooks);
```

---

## 📝 Contoh Lengkap: CRUD Books

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Books dengan Fetch API</title>
    <style>
        .error { color: red; padding: 10px; background: #fee; }
        .success { color: green; padding: 10px; background: #efe; }
        .loading { color: blue; padding: 10px; }
    </style>
</head>
<body>
    <h1>Daftar Buku</h1>
    
    <div id="message"></div>
    
    <!-- Form Tambah Buku -->
    <form id="bookForm">
        <input type="text" id="nama_buku" placeholder="Nama Buku" required>
        <input type="text" id="nama_penerbit" placeholder="Penerbit" required>
        <input type="number" id="tahun" placeholder="Tahun" required>
        <select id="status">
            <option value="tersedia">Tersedia</option>
            <option value="dipinjam">Dipinjam</option>
        </select>
        <button type="submit">Tambah Buku</button>
    </form>
    
    <!-- Tabel Buku -->
    <table id="bookTable">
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
        <tbody id="bookTableBody">
            <tr><td colspan="6" class="loading">Memuat data...</td></tr>
        </tbody>
    </table>

    <script>
        const API_URL = 'http://localhost:8080/api/books';
        
        // Load books saat halaman dimuat
        document.addEventListener('DOMContentLoaded', loadBooks);
        
        // Handle form submit
        document.getElementById('bookForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            await createBook();
        });
        
        // Function: Load Books
        async function loadBooks() {
            try {
                showMessage('Memuat data...', 'loading');
                
                const response = await fetch(API_URL);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const books = await response.json();
                displayBooks(books);
                showMessage('Data berhasil dimuat', 'success');
                
            } catch (error) {
                console.error('Error:', error);
                showMessage('Gagal memuat data: ' + error.message, 'error');
            }
        }
        
        // Function: Display Books
        function displayBooks(books) {
            const tbody = document.getElementById('bookTableBody');
            tbody.innerHTML = '';
            
            if (books.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6">Tidak ada data</td></tr>';
                return;
            }
            
            books.forEach((book, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${book.nama_buku}</td>
                    <td>${book.nama_penerbit}</td>
                    <td>${book.tahun}</td>
                    <td>${book.status}</td>
                    <td>
                        <button onclick="deleteBook(${book.id})">Hapus</button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }
        
        // Function: Create Book
        async function createBook() {
            const bookData = {
                nama_buku: document.getElementById('nama_buku').value,
                nama_penerbit: document.getElementById('nama_penerbit').value,
                tahun: parseInt(document.getElementById('tahun').value),
                status: document.getElementById('status').value
            };
            
            try {
                showMessage('Menyimpan data...', 'loading');
                
                const response = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(bookData)
                });
                
                if (!response.ok) {
                    const error = await response.json();
                    throw new Error(error.message || 'Gagal menyimpan');
                }
                
                showMessage('Buku berhasil ditambahkan!', 'success');
                document.getElementById('bookForm').reset();
                loadBooks();
                
            } catch (error) {
                console.error('Error:', error);
                showMessage('Gagal menambahkan buku: ' + error.message, 'error');
            }
        }
        
        // Function: Delete Book
        async function deleteBook(id) {
            if (!confirm('Yakin ingin menghapus buku ini?')) return;
            
            try {
                showMessage('Menghapus data...', 'loading');
                
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE'
                });
                
                if (!response.ok) {
                    throw new Error('Gagal menghapus');
                }
                
                showMessage('Buku berhasil dihapus!', 'success');
                loadBooks();
                
            } catch (error) {
                console.error('Error:', error);
                showMessage('Gagal menghapus buku: ' + error.message, 'error');
            }
        }
        
        // Function: Show Message
        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = type;
            
            if (type === 'success') {
                setTimeout(() => {
                    messageDiv.textContent = '';
                    messageDiv.className = '';
                }, 3000);
            }
        }
    </script>
</body>
</html>
```

---

## 🎯 Best Practices

### 1. Gunakan Async/Await
```javascript
// ✅ BAIK - Mudah dibaca
async function loadBooks() {
  const response = await fetch(url);
  const data = await response.json();
  return data;
}

// ❌ KURANG BAIK - Callback hell
fetch(url)
  .then(r => r.json())
  .then(data => {
    // ...
  });
```

### 2. Centralized API Functions
```javascript
// api.js
const API_URL = 'http://localhost:8080/api';

export const api = {
  async getBooks() {
    const response = await fetch(`${API_URL}/books`);
    return response.json();
  },
  
  async createBook(data) {
    const response = await fetch(`${API_URL}/books`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    return response.json();
  }
};

// Gunakan di file lain
import { api } from './api.js';
const books = await api.getBooks();
```

### 3. Error Handling yang Baik
```javascript
async function loadBooks() {
  try {
    const response = await fetch(url);
    
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }
    
    const data = await response.json();
    return data;
    
  } catch (error) {
    console.error('Error:', error);
    // Tampilkan ke user
    showErrorMessage(error.message);
    // Return default value
    return [];
  }
}
```

### 4. Loading State
```javascript
async function loadBooks() {
  setLoading(true);
  try {
    const data = await fetch(url).then(r => r.json());
    displayBooks(data);
  } catch (error) {
    showError(error);
  } finally {
    setLoading(false);
  }
}
```

---

## 📚 Kesimpulan

**Fetch API** adalah cara modern untuk:
- ✅ Mengambil data dari server (GET)
- ✅ Mengirim data ke server (POST)
- ✅ Update data (PUT)
- ✅ Hapus data (DELETE)

**Key Points:**
1. Gunakan `async/await` untuk code yang lebih bersih
2. Selalu handle error dengan `try/catch`
3. Cek `response.ok` sebelum parse JSON
4. Gunakan `JSON.stringify()` untuk kirim data
5. Gunakan `response.json()` untuk parse response
6. Handle CORS di backend
7. Tampilkan loading state ke user
8. Berikan feedback yang jelas (success/error)

**Next Steps:**
- Baca dokumentasi: [MDN Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API)
- Practice dengan project nyata
- Explore advanced features (AbortController, Request/Response objects)

---

**Happy Coding! 🚀**
