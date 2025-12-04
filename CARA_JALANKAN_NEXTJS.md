# 🚀 Cara Menjalankan Aplikasi Next.js

## ✅ Status: SIAP DIGUNAKAN!

Aplikasi Next.js sudah dibuat dan berjalan di **http://localhost:3001**

---

## 📋 Langkah-langkah:

### 1️⃣ Jalankan Backend (CodeIgniter)
```bash
cd backend/library-backend
php spark serve --port=8080
```
✅ Backend sudah berjalan di: http://localhost:8080

### 2️⃣ Jalankan Frontend (Next.js)
```bash
cd frontend-nextjs
npm run dev
```
✅ Frontend sudah berjalan di: http://localhost:3001

### 3️⃣ Buka Browser
```
http://localhost:3001
```

---

## 🔐 Login Credentials
- **Username**: `admin`
- **Password**: `admin123`

---

## ✨ Fitur yang Sudah Dibuat

### Login Page (`/login`)
- Form login dengan validation
- Error handling
- Redirect ke dashboard setelah login

### Dashboard Page (`/dashboard`)
- Header dengan info user dan logout button
- Tabel data buku dengan kolom:
  - No
  - Nama Buku
  - Penerbit
  - Tahun
  - Status (badge dengan warna)
  - Aksi (Edit & Hapus)
- FAB (Floating Action Button) hijau untuk tambah buku
- Modal form untuk tambah/edit buku
- CRUD operations lengkap

### Protected Routes
- Otomatis redirect ke login jika belum login
- User data disimpan di localStorage

---

## 🎨 Teknologi yang Digunakan

### Frontend (Next.js)
- **Next.js 15** - React framework dengan App Router
- **TypeScript** - Type safety
- **Tailwind CSS** - Utility-first CSS framework
- **Client Components** - Untuk interaktivity

### Backend (CodeIgniter 4)
- Tetap menggunakan backend yang sudah ada
- API REST di port 8080
- CORS sudah dikonfigurasi

---

## 📁 Struktur Project Next.js

```
frontend-nextjs/
├── app/
│   ├── login/
│   │   └── page.tsx          # Halaman login
│   ├── dashboard/
│   │   └── page.tsx          # Halaman dashboard
│   ├── layout.tsx            # Root layout
│   ├── page.tsx              # Home (redirect ke login)
│   └── globals.css           # Global CSS
├── lib/
│   └── api.ts                # API functions (login, CRUD books)
├── types/
│   └── index.ts              # TypeScript interfaces
├── components/               # (untuk component reusable)
├── package.json
└── tsconfig.json
```

---

## 🔄 Perbedaan dengan HTML Biasa

| Aspek | HTML Biasa | Next.js |
|-------|-----------|---------|
| **Routing** | Manual dengan link | Otomatis berdasarkan folder |
| **State Management** | localStorage + vanilla JS | React hooks (useState, useEffect) |
| **Styling** | CSS file terpisah | Tailwind CSS (utility classes) |
| **Type Safety** | Tidak ada | TypeScript |
| **Hot Reload** | Manual refresh | Otomatis |
| **Code Organization** | Semua dalam 1 file | Modular (components, lib, types) |
| **Performance** | Client-side only | Server + Client components |
| **SEO** | Terbatas | Built-in optimization |

---

## 🛠️ Development Commands

```bash
# Development server
npm run dev

# Production build
npm run build

# Run production server
npm run start

# Type checking
npm run type-check
```

---

## 📝 Next Steps (Opsional)

Jika ingin mengembangkan lebih lanjut:

1. **Tambah fitur pencarian** di tabel buku
2. **Pagination** untuk data banyak
3. **Filter** berdasarkan status
4. **Export data** ke Excel/PDF
5. **Dark mode** toggle
6. **Toast notifications** (react-hot-toast)
7. **Form validation** dengan Zod atau Yup
8. **Loading skeleton** untuk UX lebih baik

---

## ❓ Troubleshooting

### Port sudah digunakan?
Jika port 3000 sudah digunakan, Next.js otomatis menggunakan port lain (3001, 3002, dst)

### CORS error?
Pastikan backend sudah berjalan dan CORS filter aktif

### Login gagal?
- Cek backend berjalan di port 8080
- Cek username: admin, password: admin123
- Cek console browser (F12) untuk error detail

---

## 🎉 Selesai!

Aplikasi perpustakaan dengan Next.js sudah siap digunakan!
Buka **http://localhost:3001** dan login dengan kredensial di atas.
