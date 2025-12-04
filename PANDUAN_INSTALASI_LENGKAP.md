# 📦 PANDUAN INSTALASI LENGKAP - BACKEND & FRONTEND

## 📋 Daftar Isi
1. [Persiapan Sistem](#persiapan-sistem)
2. [Instalasi Backend (CodeIgniter)](#instalasi-backend)
3. [Instalasi Frontend (Next.js)](#instalasi-frontend)
4. [Konfigurasi & Testing](#konfigurasi-testing)
5. [Troubleshooting](#troubleshooting)

---

## 🖥️ PERSIAPAN SISTEM

### Requirements

#### Untuk Backend (CodeIgniter):
- **PHP** >= 8.1
- **MySQL** >= 5.7 atau MariaDB
- **Composer** (PHP package manager)
- **Web Server** (Apache/Nginx) atau PHP built-in server

#### Untuk Frontend (Next.js):
- **Node.js** >= 18.x
- **npm** atau **yarn** (package manager)

#### Tools Tambahan (Opsional):
- **Git** untuk version control
- **VS Code** atau text editor favorit
- **Postman** untuk testing API

---

### 1. Install PHP

#### Windows (XAMPP):
1. Download XAMPP dari https://www.apachefriends.org/
2. Install XAMPP (pilih PHP, MySQL, Apache)
3. Jalankan XAMPP Control Panel
4. Start Apache dan MySQL

**Cek instalasi:**
```bash
php --version
# Output: PHP 8.2.12 (atau versi lainnya)
```

#### macOS (Homebrew):
```bash
brew install php@8.2
brew install mysql
```

#### Linux (Ubuntu/Debian):
```bash
sudo apt update
sudo apt install php8.2 php8.2-cli php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl
sudo apt install mysql-server
```

---

### 2. Install Composer

#### Windows:
1. Download dari https://getcomposer.org/download/
2. Jalankan installer `Composer-Setup.exe`
3. Follow wizard installation

#### macOS/Linux:
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

**Cek instalasi:**
```bash
composer --version
# Output: Composer version 2.x.x
```

---

### 3. Install Node.js & npm

#### Windows:
1. Download dari https://nodejs.org/
2. Install LTS version (Long Term Support)
3. Restart terminal setelah instalasi

#### macOS (Homebrew):
```bash
brew install node
```

#### Linux (Ubuntu/Debian):
```bash
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt-get install -y nodejs
```

**Cek instalasi:**
```bash
node --version
# Output: v22.19.0 (atau versi lainnya)

npm --version
# Output: 10.x.x
```

---


## 🔧 INSTALASI BACKEND (CodeIgniter)

### Step 1: Download/Clone Project

**Jika sudah ada project:**
```bash
cd C:\xampp\htdocs\perpus
# atau
cd /path/to/your/project
```

**Jika mulai dari awal:**
```bash
# Buat project baru dengan Composer
composer create-project codeigniter4/appstarter backend/library-backend

cd backend/library-backend
```

---

### Step 2: Install Dependencies

```bash
cd backend/library-backend
composer install
```

**Output yang diharapkan:**
```
Installing dependencies from lock file
Package operations: 50 installs, 0 updates, 0 removals
  - Installing codeigniter4/framework (v4.6.3)
  ...
Generating autoload files
```

---

### Step 3: Setup Database

#### 3.1 Buat Database

**Via phpMyAdmin:**
1. Buka http://localhost/phpmyadmin
2. Klik "New" untuk buat database baru
3. Nama database: `perpus`
4. Collation: `utf8mb4_general_ci`
5. Klik "Create"

**Via MySQL Command Line:**
```sql
mysql -u root -p
CREATE DATABASE perpus CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
EXIT;
```

#### 3.2 Konfigurasi Database

Copy file environment:
```bash
# Windows
copy env .env

# macOS/Linux
cp env .env
```

Edit file `.env`:
```env
#--------------------------------------------------------------------
# ENVIRONMENT
#--------------------------------------------------------------------
CI_ENVIRONMENT = development

#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------
database.default.hostname = localhost
database.default.database = perpus
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

**⚠️ Catatan:**
- Sesuaikan `username` dan `password` dengan MySQL Anda
- Jika menggunakan XAMPP, biasanya password kosong
- Jika menggunakan MAMP (macOS), password biasanya `root`

---

### Step 4: Jalankan Migration

Migration akan membuat tabel-tabel yang diperlukan.

```bash
php spark migrate
```

**Output yang diharapkan:**
```
Running all new migrations...
Running: 2025-11-21-095920_CreateUsersTable
Migrated: 2025-11-21-095920_CreateUsersTable
Running: 2025-11-21-100000_CreateBooksTable
Migrated: 2025-11-21-100000_CreateBooksTable
```

**Jika error "Table already exists":**
```bash
# Reset database (HATI-HATI: akan hapus semua data!)
php spark migrate:rollback
php spark migrate
```

---

### Step 5: Seed Data

Seeding akan mengisi data awal (user admin).

```bash
php spark db:seed UserSeeder
```

**Output yang diharapkan:**
```
Seeded: App\Database\Seeds\UserSeeder
```

**Data yang di-seed:**
- Username: `admin`
- Password: `admin123`

---

### Step 6: Konfigurasi CORS

File sudah ada di `app/Config/Cors.php`, pastikan isinya:

```php
public array $default = [
    'allowedOrigins' => ['*'], // Untuk development
    'allowedOriginsPatterns' => [],
    'supportsCredentials' => false,
    'allowedHeaders' => ['*'],
    'exposedHeaders' => [],
    'allowedMethods' => ['GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'],
    'maxAge' => 7200,
];
```

Pastikan CORS filter aktif di `app/Config/Filters.php`:

```php
public array $globals = [
    'before' => [
        'cors',
    ],
    'after' => [
        'cors',
    ],
];
```

---

### Step 7: Jalankan Server

```bash
php spark serve --port=8080
```

**Output yang diharapkan:**
```
CodeIgniter v4.6.3 Command Line Tool - Server Time: 2025-11-22 10:00:00 UTC+00:00
CodeIgniter development server started on http://localhost:8080
Press Control-C to stop.
```

**Test Backend:**

Buka browser atau gunakan curl:
```bash
curl http://localhost:8080/api/books
# Output: [] (array kosong karena belum ada data)
```

---


## ⚛️ INSTALASI FRONTEND (Next.js)

### Step 1: Buat Project Next.js

**Jika sudah ada project:**
```bash
cd frontend-nextjs
```

**Jika mulai dari awal:**
```bash
# Buat project baru
npx create-next-app@latest frontend-nextjs

# Pilihan saat instalasi:
# ✔ Would you like to use TypeScript? … Yes
# ✔ Would you like to use ESLint? … No
# ✔ Would you like to use Tailwind CSS? … Yes
# ✔ Would you like your code inside a `src/` directory? … No
# ✔ Would you like to use App Router? … Yes
# ✔ Would you like to use Turbopack for `next dev`? … Yes
# ✔ Would you like to customize the import alias? … No

cd frontend-nextjs
```

---

### Step 2: Install Dependencies

```bash
npm install
```

**Output yang diharapkan:**
```
added 300+ packages in 30s
```

**Jika ada error, coba:**
```bash
# Hapus node_modules dan package-lock.json
rm -rf node_modules package-lock.json

# Install ulang
npm install
```

---

### Step 3: Install Tailwind CSS v3

Next.js 16 default menggunakan Tailwind v4 (beta), kita downgrade ke v3 yang lebih stabil:

```bash
# Uninstall Tailwind v4
npm uninstall tailwindcss @tailwindcss/postcss

# Install Tailwind v3
npm install -D tailwindcss@3 postcss autoprefixer

# Generate config files
npx tailwindcss init -p
```

**Edit `tailwind.config.js`:**
```javascript
/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/**/*.{js,ts,jsx,tsx,mdx}",
    "./components/**/*.{js,ts,jsx,tsx,mdx}",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
```

**Edit `app/globals.css`:**
```css
@tailwind base;
@tailwind components;
@tailwind utilities;

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: #f5f5f5;
}
```

---

### Step 4: Buat Struktur Folder

```bash
# Buat folder untuk types, lib, dan components
mkdir types lib components
```

**Struktur folder yang diharapkan:**
```
frontend-nextjs/
├── app/
│   ├── login/
│   ├── dashboard/
│   ├── layout.tsx
│   ├── page.tsx
│   └── globals.css
├── lib/
│   └── api.ts
├── types/
│   └── index.ts
├── components/
├── public/
├── node_modules/
├── package.json
├── tsconfig.json
└── tailwind.config.js
```

---

### Step 5: Buat File-file Penting

#### 5.1 Types (`types/index.ts`)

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
```

#### 5.2 API Client (`lib/api.ts`)

```typescript
import { Book, LoginResponse } from '@/types';

const API_URL = 'http://localhost:8080/api';

export const api = {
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

  async getBooks(): Promise<Book[]> {
    const response = await fetch(`${API_URL}/books`, {
      cache: 'no-store',
    });
    return response.json();
  },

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

---


#### 5.3 Root Layout (`app/layout.tsx`)

```typescript
import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Perpustakaan App",
  description: "Sistem Manajemen Perpustakaan",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="id">
      <body>{children}</body>
    </html>
  );
}
```

#### 5.4 Home Page (`app/page.tsx`)

```typescript
import { redirect } from 'next/navigation';

export default function Home() {
  redirect('/login');
}
```

#### 5.5 Login Page (`app/login/page.tsx`)

Buat folder dan file:
```bash
mkdir app/login
```

Copy kode login page dari project yang sudah ada atau dari dokumentasi.

#### 5.6 Dashboard Page (`app/dashboard/page.tsx`)

Buat folder dan file:
```bash
mkdir app/dashboard
```

Copy kode dashboard page dari project yang sudah ada atau dari dokumentasi.

---

### Step 6: Jalankan Development Server

```bash
npm run dev
```

**Output yang diharapkan:**
```
▲ Next.js 16.0.3 (Turbopack)
- Local:        http://localhost:3000
- Network:      http://192.168.1.x:3000

✓ Starting...
✓ Ready in 3.5s
```

**Jika port 3000 sudah digunakan:**
```
⚠ Port 3000 is in use, using available port 3001 instead.
```

**Test Frontend:**

Buka browser:
```
http://localhost:3000
# atau
http://localhost:3001
```

Seharusnya redirect ke `/login`

---

### Step 7: Verifikasi Instalasi

#### Cek TypeScript Compilation:
```bash
npm run build
```

**Output yang diharapkan:**
```
✓ Compiled successfully
✓ Linting and checking validity of types
✓ Collecting page data
✓ Generating static pages
✓ Finalizing page optimization

Route (app)                              Size     First Load JS
┌ ○ /                                    137 B          87.2 kB
├ ○ /login                               5.2 kB         92.3 kB
└ ○ /dashboard                           8.5 kB         95.6 kB
```

#### Cek Dependencies:
```bash
npm list --depth=0
```

**Output yang diharapkan:**
```
frontend-nextjs@0.1.0
├── autoprefixer@10.x.x
├── next@16.0.3
├── postcss@8.x.x
├── react@19.x.x
├── react-dom@19.x.x
├── tailwindcss@3.x.x
└── typescript@5.x.x
```

---


## ✅ KONFIGURASI & TESTING

### 1. Pastikan Backend Berjalan

**Terminal 1:**
```bash
cd backend/library-backend
php spark serve --port=8080
```

**Test API:**
```bash
# Test login
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"username":"admin","password":"admin123"}'

# Expected output:
# {"message":"Login successful","user":{"id":"1","username":"admin"}}
```

---

### 2. Pastikan Frontend Berjalan

**Terminal 2:**
```bash
cd frontend-nextjs
npm run dev
```

**Test di Browser:**
1. Buka http://localhost:3000 (atau 3001)
2. Seharusnya redirect ke `/login`
3. Login dengan:
   - Username: `admin`
   - Password: `admin123`
4. Seharusnya redirect ke `/dashboard`
5. Dashboard menampilkan tabel buku (kosong jika belum ada data)

---

### 3. Test CRUD Operations

#### Test Create Book:
1. Klik FAB button (+) di kanan bawah
2. Isi form:
   - Nama Buku: "Test Book"
   - Penerbit: "Test Publisher"
   - Tahun: 2024
   - Status: Tersedia
3. Klik "Simpan"
4. Seharusnya muncul alert "Buku berhasil ditambahkan"
5. Tabel refresh dan menampilkan buku baru

#### Test Edit Book:
1. Klik tombol "Edit" pada buku
2. Ubah data
3. Klik "Simpan"
4. Seharusnya muncul alert "Buku berhasil diupdate"

#### Test Delete Book:
1. Klik tombol "Hapus" pada buku
2. Konfirmasi dengan klik "OK"
3. Seharusnya muncul alert "Buku berhasil dihapus"
4. Buku hilang dari tabel

---

### 4. Test Logout & Protected Routes

#### Test Logout:
1. Klik tombol "Logout" di header
2. Seharusnya redirect ke `/login`
3. localStorage user data terhapus

#### Test Protected Routes:
1. Logout dari dashboard
2. Ketik manual di address bar: `http://localhost:3000/dashboard`
3. Seharusnya langsung redirect ke `/login`
4. Tidak menampilkan konten dashboard

---

### 5. Cek Browser DevTools

**Buka DevTools (F12):**

#### Tab Console:
- Tidak ada error merah
- Tidak ada warning CORS

#### Tab Network:
- Request ke `/api/login` status 200
- Request ke `/api/books` status 200
- Response berisi data JSON yang benar

#### Tab Application → Local Storage:
- Setelah login, ada key `user` dengan value JSON
- Setelah logout, key `user` terhapus

---


## 🔧 TROUBLESHOOTING

### Backend Issues

#### ❌ Error: "composer: command not found"
**Solution:**
```bash
# Install Composer
# Windows: Download dari https://getcomposer.org/download/
# macOS: brew install composer
# Linux: curl -sS https://getcomposer.org/installer | php
```

---

#### ❌ Error: "php: command not found"
**Solution:**
```bash
# Tambahkan PHP ke PATH
# Windows: Tambahkan C:\xampp\php ke Environment Variables
# macOS: brew install php
# Linux: sudo apt install php
```

---

#### ❌ Error: "Access denied for user 'root'@'localhost'"
**Solution:**
```bash
# Cek username dan password MySQL
# Edit .env file:
database.default.username = root
database.default.password = your_password

# Atau reset password MySQL
mysql -u root
ALTER USER 'root'@'localhost' IDENTIFIED BY 'new_password';
FLUSH PRIVILEGES;
```

---

#### ❌ Error: "Table 'perpus.users' doesn't exist"
**Solution:**
```bash
# Jalankan migration
php spark migrate

# Jika masih error, cek database sudah dibuat
mysql -u root -p
SHOW DATABASES;
USE perpus;
SHOW TABLES;
```

---

#### ❌ Error: "Port 8080 already in use"
**Solution:**
```bash
# Gunakan port lain
php spark serve --port=8081

# Atau kill process yang menggunakan port 8080
# Windows:
netstat -ano | findstr :8080
taskkill /PID <PID> /F

# macOS/Linux:
lsof -ti:8080 | xargs kill -9
```

---

### Frontend Issues

#### ❌ Error: "npm: command not found"
**Solution:**
```bash
# Install Node.js dari https://nodejs.org/
# Restart terminal setelah instalasi
node --version
npm --version
```

---

#### ❌ Error: "Module not found: Can't resolve '@/lib/api'"
**Solution:**
```bash
# Cek tsconfig.json ada path alias
{
  "compilerOptions": {
    "paths": {
      "@/*": ["./*"]
    }
  }
}

# Restart dev server
npm run dev
```

---

#### ❌ Error: "Tailwind CSS not working / No styles"
**Solution:**
```bash
# Cek tailwind.config.js content path
content: [
  "./app/**/*.{js,ts,jsx,tsx,mdx}",
  "./components/**/*.{js,ts,jsx,tsx,mdx}",
]

# Cek globals.css ada @tailwind directives
@tailwind base;
@tailwind components;
@tailwind utilities;

# Restart dev server
npm run dev
```

---

#### ❌ CORS Error: "blocked by CORS policy"
**Solution:**
```bash
# Backend: Edit app/Config/Cors.php
'allowedOrigins' => ['*'],
'allowedHeaders' => ['*'],

# Restart backend server
php spark serve --port=8080
```

---

#### ❌ Error: "Failed to fetch" / Network Error
**Solution:**
1. Cek backend server berjalan di port 8080
2. Cek URL di `lib/api.ts` benar: `http://localhost:8080/api`
3. Cek firewall tidak block connection
4. Test API dengan curl:
   ```bash
   curl http://localhost:8080/api/books
   ```

---

#### ❌ Login Berhasil tapi Tidak Redirect
**Solution:**
```bash
# Cek browser console untuk error
# Cek localStorage ada user data
# Cek router.replace() dipanggil

# Debug di login page:
console.log('Login response:', data);
console.log('Redirecting to dashboard...');
```

---

#### ❌ Port 3000 Already in Use
**Solution:**
```bash
# Next.js otomatis gunakan port lain (3001, 3002, dst)
# Atau kill process di port 3000

# Windows:
netstat -ano | findstr :3000
taskkill /PID <PID> /F

# macOS/Linux:
lsof -ti:3000 | xargs kill -9
```

---

### Database Issues

#### ❌ Error: "Unknown database 'perpus'"
**Solution:**
```sql
# Buat database
mysql -u root -p
CREATE DATABASE perpus;
EXIT;
```

---

#### ❌ Error: "Duplicate entry 'admin' for key 'username'"
**Solution:**
```bash
# User admin sudah ada, tidak perlu seed lagi
# Atau hapus dan seed ulang:
mysql -u root -p perpus
DELETE FROM users WHERE username = 'admin';
EXIT;

php spark db:seed UserSeeder
```

---

#### ❌ Password Tidak Cocok saat Login
**Solution:**
```bash
# Cek password hash di database
mysql -u root -p perpus
SELECT * FROM users WHERE username = 'admin';

# Update password jika perlu
# Password: admin123
# Hash: $2y$10$6l6FNXjumRaUf2rqaLeKzeZGi82w4NxprQJ7SDPaO9vSkDE99QhYC

UPDATE users 
SET password = '$2y$10$6l6FNXjumRaUf2rqaLeKzeZGi82w4NxprQJ7SDPaO9vSkDE99QhYC' 
WHERE username = 'admin';
```

---


## 📊 VERIFIKASI INSTALASI LENGKAP

### Checklist Backend ✅

```bash
# 1. PHP terinstall
php --version
# ✓ PHP 8.1 atau lebih tinggi

# 2. Composer terinstall
composer --version
# ✓ Composer version 2.x

# 3. MySQL berjalan
mysql -u root -p -e "SHOW DATABASES;"
# ✓ Database 'perpus' ada dalam list

# 4. Dependencies terinstall
cd backend/library-backend
composer install
# ✓ No errors

# 5. Migration berhasil
php spark migrate
# ✓ Tables created

# 6. Seeder berhasil
php spark db:seed UserSeeder
# ✓ User admin created

# 7. Server berjalan
php spark serve --port=8080
# ✓ Server started on http://localhost:8080

# 8. API accessible
curl http://localhost:8080/api/books
# ✓ Returns [] or array of books
```

---

### Checklist Frontend ✅

```bash
# 1. Node.js terinstall
node --version
# ✓ v18.x atau lebih tinggi

# 2. npm terinstall
npm --version
# ✓ 9.x atau lebih tinggi

# 3. Dependencies terinstall
cd frontend-nextjs
npm install
# ✓ No errors

# 4. TypeScript compile
npm run build
# ✓ Compiled successfully

# 5. Dev server berjalan
npm run dev
# ✓ Server started on http://localhost:3000

# 6. Tailwind CSS working
# Buka browser, cek styling muncul
# ✓ Styles applied

# 7. API connection working
# Login dengan admin/admin123
# ✓ Login successful, redirect to dashboard

# 8. CRUD operations working
# Test create, edit, delete book
# ✓ All operations successful
```

---

### Checklist Integrasi ✅

```bash
# 1. Backend & Frontend berjalan bersamaan
# Terminal 1: php spark serve --port=8080
# Terminal 2: npm run dev
# ✓ Both running

# 2. CORS configured
# Buka browser DevTools → Network
# ✓ No CORS errors

# 3. Login working
# Username: admin, Password: admin123
# ✓ Login successful

# 4. Protected routes working
# Akses /dashboard tanpa login
# ✓ Redirect to /login

# 5. CRUD operations working
# Create, Read, Update, Delete book
# ✓ All working

# 6. Logout working
# Klik logout button
# ✓ Redirect to login, localStorage cleared

# 7. Data persistence
# Refresh browser setelah create book
# ✓ Data masih ada

# 8. Error handling working
# Login dengan password salah
# ✓ Error message displayed
```

---


## 🚀 QUICK START GUIDE

### Instalasi Cepat (Jika Semua Sudah Terinstall)

```bash
# 1. Clone/Download Project
cd /path/to/project

# 2. Setup Backend
cd backend/library-backend
composer install
cp env .env
# Edit .env untuk database config
php spark migrate
php spark db:seed UserSeeder
php spark serve --port=8080

# 3. Setup Frontend (Terminal Baru)
cd frontend-nextjs
npm install
npm run dev

# 4. Buka Browser
# http://localhost:3000
# Login: admin / admin123
```

---

### Instalasi dari Nol (Fresh Install)

#### Windows (XAMPP):

```bash
# 1. Install XAMPP
# Download dari https://www.apachefriends.org/
# Install dan start Apache + MySQL

# 2. Install Composer
# Download dari https://getcomposer.org/download/

# 3. Install Node.js
# Download dari https://nodejs.org/

# 4. Buat Database
# Buka http://localhost/phpmyadmin
# Create database: perpus

# 5. Setup Backend
cd C:\xampp\htdocs
composer create-project codeigniter4/appstarter perpus/backend/library-backend
cd perpus\backend\library-backend
copy env .env
# Edit .env
php spark migrate
php spark db:seed UserSeeder
php spark serve --port=8080

# 6. Setup Frontend (Command Prompt Baru)
cd C:\xampp\htdocs\perpus
npx create-next-app@latest frontend-nextjs
cd frontend-nextjs
npm install -D tailwindcss@3 postcss autoprefixer
npx tailwindcss init -p
# Copy file-file dari dokumentasi
npm run dev
```

#### macOS (Homebrew):

```bash
# 1. Install Homebrew (jika belum)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# 2. Install Dependencies
brew install php composer mysql node

# 3. Start MySQL
brew services start mysql

# 4. Buat Database
mysql -u root
CREATE DATABASE perpus;
EXIT;

# 5. Setup Backend
cd ~/Sites
composer create-project codeigniter4/appstarter perpus/backend/library-backend
cd perpus/backend/library-backend
cp env .env
# Edit .env
php spark migrate
php spark db:seed UserSeeder
php spark serve --port=8080

# 6. Setup Frontend (Terminal Baru)
cd ~/Sites/perpus
npx create-next-app@latest frontend-nextjs
cd frontend-nextjs
npm install -D tailwindcss@3 postcss autoprefixer
npx tailwindcss init -p
# Copy file-file dari dokumentasi
npm run dev
```

#### Linux (Ubuntu/Debian):

```bash
# 1. Update System
sudo apt update && sudo apt upgrade -y

# 2. Install Dependencies
sudo apt install php8.2 php8.2-cli php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl
sudo apt install mysql-server
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt-get install -y nodejs

# 3. Setup MySQL
sudo mysql
CREATE DATABASE perpus;
CREATE USER 'perpus_user'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON perpus.* TO 'perpus_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 4. Setup Backend
cd /var/www/html
sudo composer create-project codeigniter4/appstarter perpus/backend/library-backend
cd perpus/backend/library-backend
sudo cp env .env
# Edit .env
sudo php spark migrate
sudo php spark db:seed UserSeeder
php spark serve --port=8080

# 5. Setup Frontend (Terminal Baru)
cd /var/www/html/perpus
npx create-next-app@latest frontend-nextjs
cd frontend-nextjs
npm install -D tailwindcss@3 postcss autoprefixer
npx tailwindcss init -p
# Copy file-file dari dokumentasi
npm run dev
```

---

## 📚 RESOURCES & DOKUMENTASI

### Official Documentation
- **CodeIgniter 4:** https://codeigniter.com/user_guide/
- **Next.js:** https://nextjs.org/docs
- **TypeScript:** https://www.typescriptlang.org/docs/
- **Tailwind CSS:** https://tailwindcss.com/docs

### Video Tutorials
- **CodeIgniter 4 Tutorial:** YouTube search "CodeIgniter 4 tutorial"
- **Next.js Tutorial:** https://nextjs.org/learn
- **REST API Tutorial:** YouTube search "REST API tutorial"

### Tools
- **XAMPP:** https://www.apachefriends.org/
- **Composer:** https://getcomposer.org/
- **Node.js:** https://nodejs.org/
- **VS Code:** https://code.visualstudio.com/
- **Postman:** https://www.postman.com/

### Community
- **CodeIgniter Forum:** https://forum.codeigniter.com/
- **Next.js Discord:** https://nextjs.org/discord
- **Stack Overflow:** https://stackoverflow.com/

---

## 🎉 SELESAI!

Instalasi lengkap Backend (CodeIgniter) dan Frontend (Next.js) sudah selesai!

**Next Steps:**
1. Baca dokumentasi API: `DOKUMENTASI_API_INTEGRATION.md`
2. Explore kode di `backend/library-backend` dan `frontend-nextjs`
3. Customize sesuai kebutuhan
4. Deploy ke production

**Kredensial Default:**
- Username: `admin`
- Password: `admin123`

**Ports:**
- Backend: http://localhost:8080
- Frontend: http://localhost:3000 (atau 3001)

Happy Coding! 🚀
