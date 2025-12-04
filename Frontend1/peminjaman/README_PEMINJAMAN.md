# 📚 Sistem Peminjaman Buku

Interface untuk mengelola peminjaman dan pengembalian buku di perpustakaan.

## 🎯 Fitur

### 1. Dashboard Statistik
- ✅ Total Peminjaman
- ✅ Sedang Dipinjam
- ✅ Sudah Dikembalikan
- ✅ Terlambat

### 2. Pinjam Buku Baru
- ✅ Form input data peminjam
- ✅ Pilih buku dari dropdown (buku tersedia)
- ✅ Set tanggal pinjam & tanggal kembali
- ✅ Validasi form

### 3. Daftar Peminjaman
- ✅ Tabel dengan data lengkap
- ✅ Search peminjam/buku
- ✅ Filter berdasarkan status
- ✅ Badge status (Dipinjam/Dikembalikan/Terlambat)

### 4. Pengembalian Buku
- ✅ Form pengembalian
- ✅ Input tanggal dikembalikan
- ✅ Pilih kondisi buku
- ✅ Catatan tambahan

### 5. Laporan
- ✅ Statistik peminjaman
- ✅ Buku paling sering dipinjam
- ✅ Peminjam paling aktif

---

## 🚀 Cara Menggunakan

### 1. Buka Halaman Peminjaman

```
Frontend1/peminjaman/peminjaman.html
```

Atau dari dashboard, klik menu "Peminjaman"

### 2. Pinjam Buku Baru

1. Klik tombol **"➕ Pinjam Buku Baru"**
2. Isi form:
   - Nama Peminjam
   - Nomor Identitas (KTP/NIM)
   - Pilih Buku (dropdown otomatis load dari API)
   - Tanggal Pinjam (default: hari ini)
   - Tanggal Harus Kembali (default: 7 hari dari sekarang)
3. Klik **"Simpan Peminjaman"**
4. Data tersimpan di localStorage

### 3. Kembalikan Buku

1. Cari peminjaman dengan status "Dipinjam"
2. Klik tombol **"Kembalikan"**
3. Isi form pengembalian:
   - Tanggal Dikembalikan (default: hari ini)
   - Kondisi Buku (Baik/Rusak Ringan/Rusak Berat/Hilang)
   - Catatan (opsional)
4. Klik **"Proses Pengembalian"**
5. Status berubah menjadi "Dikembalikan"

### 4. Lihat Detail

1. Untuk peminjaman yang sudah dikembalikan
2. Klik tombol **"Detail"**
3. Muncul popup dengan informasi lengkap

### 5. Search & Filter

**Search:**
- Ketik nama peminjam, nama buku, atau nomor identitas
- Hasil otomatis terfilter

**Filter Status:**
- Pilih dropdown: Semua/Dipinjam/Dikembalikan/Terlambat
- Tabel otomatis terfilter

### 6. Lihat Laporan

1. Klik tombol **"📊 Laporan Peminjaman"**
2. Muncul popup dengan:
   - Total statistik
   - Buku paling sering dipinjam (top 3)
   - Peminjam paling aktif (top 3)

---

## 💾 Penyimpanan Data

### LocalStorage
Data peminjaman disimpan di browser localStorage dengan key: `peminjamanData`

**Format Data:**
```javascript
{
  id: 1,
  namaPeminjam: "John Doe",
  nomorIdentitas: "1234567890",
  bukuId: 1,
  namaBuku: "Pemrograman Web",
  tanggalPinjam: "2024-11-20",
  tanggalKembali: "2024-11-27",
  tanggalDikembalikan: null,
  status: "dipinjam",
  kondisiBuku: null,
  catatan: null
}
```

### Integrasi dengan API Books
- Dropdown buku otomatis load dari API: `http://localhost:8080/api/books`
- Hanya menampilkan buku dengan status "tersedia"
- Jika API tidak tersedia, menggunakan sample data

---

## 🎨 Struktur File

```
Frontend1/peminjaman/
├── peminjaman.html       # HTML interface
├── peminjaman.js         # JavaScript logic
└── README_PEMINJAMAN.md  # Dokumentasi ini
```

**CSS:** Menggunakan `../style.css` (shared dengan dashboard)

---

## 🔧 Konfigurasi

### API Endpoint
Edit di `peminjaman.js`:
```javascript
const API_URL = 'http://localhost:8080/api/books';
```

### Default Durasi Peminjaman
Edit di `peminjaman.js`:
```javascript
// Default 7 hari, ubah sesuai kebutuhan
nextWeek.setDate(nextWeek.getDate() + 7);
```

---

## 📊 Status Peminjaman

| Status | Deskripsi | Badge Color |
|--------|-----------|-------------|
| **dipinjam** | Buku sedang dipinjam | 🟡 Kuning |
| **dikembalikan** | Buku sudah dikembalikan | 🟢 Hijau |
| **terlambat** | Melewati tanggal kembali | 🔴 Merah |

---

## 🔄 Flow Peminjaman

```
1. User klik "Pinjam Buku Baru"
   ↓
2. Isi form peminjaman
   ↓
3. Submit form
   ↓
4. Data tersimpan di localStorage
   ↓
5. Status buku: "dipinjam"
   ↓
6. Tampil di tabel dengan tombol "Kembalikan"
   ↓
7. User klik "Kembalikan"
   ↓
8. Isi form pengembalian
   ↓
9. Submit form
   ↓
10. Status berubah: "dikembalikan"
    ↓
11. Tampil di tabel dengan tombol "Detail"
```

---

## 🎯 Validasi

### Form Peminjaman
- ✅ Nama peminjam: Required
- ✅ Nomor identitas: Required
- ✅ Buku: Required (harus pilih dari dropdown)
- ✅ Tanggal pinjam: Required
- ✅ Tanggal kembali: Required (harus > tanggal pinjam)

### Form Pengembalian
- ✅ Tanggal dikembalikan: Required
- ✅ Kondisi buku: Required
- ✅ Catatan: Optional

---

## 🚨 Deteksi Keterlambatan

Sistem otomatis mendeteksi keterlambatan:
- Jika status = "dipinjam"
- Dan tanggal hari ini > tanggal kembali
- Maka status badge = "terlambat"
- Counter "Terlambat" di statistik bertambah

---

## 📱 Responsive Design

Interface responsive untuk berbagai ukuran layar:
- ✅ Desktop (1200px+)
- ✅ Tablet (768px - 1199px)
- ✅ Mobile (< 768px)

---

## 🔮 Future Enhancements

### Backend Integration (Opsional)
Jika ingin menyimpan ke database:

1. **Buat tabel peminjaman:**
```sql
CREATE TABLE peminjaman (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_peminjam VARCHAR(100),
  nomor_identitas VARCHAR(50),
  buku_id INT,
  tanggal_pinjam DATE,
  tanggal_kembali DATE,
  tanggal_dikembalikan DATE,
  status ENUM('dipinjam', 'dikembalikan', 'terlambat'),
  kondisi_buku VARCHAR(50),
  catatan TEXT,
  FOREIGN KEY (buku_id) REFERENCES books(id)
);
```

2. **Buat API endpoints:**
- `GET /api/peminjaman` - Get all
- `POST /api/peminjaman` - Create
- `PUT /api/peminjaman/:id` - Update (pengembalian)
- `DELETE /api/peminjaman/:id` - Delete

3. **Update JavaScript:**
Replace localStorage dengan fetch API calls

---

## 💡 Tips

1. **Backup Data:**
   - Export localStorage: `localStorage.getItem('peminjamanData')`
   - Import: `localStorage.setItem('peminjamanData', data)`

2. **Clear Data:**
   ```javascript
   localStorage.removeItem('peminjamanData');
   ```

3. **Sample Data:**
   - Sudah include 2 sample data
   - Bisa dihapus atau ditambah sesuai kebutuhan

4. **Integrasi Dashboard:**
   - Tambahkan link di dashboard: `<a href="../peminjaman/peminjaman.html">Peminjaman</a>`

---

## 🎉 Selesai!

Interface peminjaman buku sudah siap digunakan!

**Fitur Lengkap:**
- ✅ Pinjam buku baru
- ✅ Kembalikan buku
- ✅ Lihat daftar peminjaman
- ✅ Search & filter
- ✅ Statistik
- ✅ Laporan
- ✅ Responsive design

**Buka sekarang:**
```
Frontend1/peminjaman/peminjaman.html
```
