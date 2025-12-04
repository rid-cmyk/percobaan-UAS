# 📘 Panduan Migrasi ke Next.js

## ✅ Step 1: Install Next.js (SELESAI)
Project Next.js sudah dibuat di folder `frontend-nextjs`

## 📁 Step 2: Struktur Folder Next.js
```
frontend-nextjs/
├── app/
│   ├── login/
│   │   └── page.tsx          # Halaman login
│   ├── dashboard/
│   │   └── page.tsx          # Halaman dashboard
│   ├── layout.tsx            # Layout utama
│   ├── page.tsx              # Home page (redirect ke login)
│   └── globals.css           # Global CSS
├── components/
│   ├── Header.tsx            # Component header
│   ├── BookTable.tsx         # Component tabel buku
│   └── BookModal.tsx         # Component modal form
├── lib/
│   └── api.ts                # API functions
└── types/
    └── index.ts              # TypeScript types
```

## 🔧 Step 3: Fitur yang Akan Dibuat
1. ✅ Login page dengan authentication
2. ✅ Dashboard dengan tabel buku
3. ✅ CRUD operations (Create, Read, Update, Delete)
4. ✅ FAB button untuk tambah buku
5. ✅ Modal form untuk edit/tambah
6. ✅ Protected routes (harus login dulu)
7. ✅ Responsive design

## 🚀 Step 4: Cara Menjalankan
```bash
cd frontend-nextjs
npm run dev
```
Buka browser: http://localhost:3000

## 📝 Step 5: Perbedaan dengan HTML Biasa
- **Routing**: Otomatis berdasarkan folder structure
- **Components**: Reusable dan modular
- **TypeScript**: Type safety
- **API Routes**: Bisa buat API di Next.js (opsional)
- **Server Components**: Rendering di server untuk performa lebih baik
- **Client Components**: Untuk interaktivitas (useState, useEffect, dll)

## 🔐 Kredensial Login
- Username: admin
- Password: admin123
- Backend API: http://localhost:8080/api

## ⚙️ Backend
Backend CodeIgniter tetap digunakan, tidak perlu diubah.
Pastikan backend server berjalan di port 8080.
