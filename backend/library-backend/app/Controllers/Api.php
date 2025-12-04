<?php

namespace App\Controllers;

use App\Models\Book;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\Database\ConnectionInterface;

class Api extends ResourceController
{
    protected $modelName = 'App\Models\Book';
    protected $format    = 'json';
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // GET /api/login - Display real data from database
    public function loginInfo()
    {
        $users = $this->db->table('users')->select('id, username, created_at')->get()->getResult();
        return $this->respond($users);
    }

    // POST /api/login - Actual Login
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

        return $this->respond(['message' => 'Login successful', 'user' => ['id' => $user->id, 'username' => $user->username]]);
    }

    public function index()
    {

        $data = $this->model->orderBy('id', 'DESC')->findAll();
        return $this->respond($data);
    }

    //Post/api/books
    public function create()
    {

        $json = $this->request->getJSON(true);
        if (!$json || empty($json['nama_buku'] ?? '') || empty($json['nama_penerbit'] ?? '') || empty($json['tahun'] ?? '')) {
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

    //Update Buku API
    public function update($id = null)
    {
        $json = $this->request->getJSON(true);

        if (!$id || !$json) {
            return $this->fail("Data tidak ditemukan", 404);
        }
        if (empty($json['nama_buku']) || empty($json['nama_penerbit']) || empty($json['tahun'])) {
            return $this->failValidationErrors("Nama Buku, Penerbit dan Tahun wajib di isi");
        }
        //Mengecek keberadaan data
        $exist = $this->model->find($id);
        if (!$exist) {
            return $this->failNotFound("Data tidak ditemukan");
        }
        //Update data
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

    // show id data
    public function show($id = null)
    {
        if (!$id) {
            return $this->fail("id tidak boleh kosong");
        }
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound("Data tidak ditemukan");
        }
        return $this->respond($data);
    }
    //hapus data api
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

    // GET /api/users - Get all users/santri
    public function users()
    {
        try {
            $users = $this->db->table('users')
                ->select('id, username')
                ->orderBy('username', 'ASC')
                ->get()
                ->getResultArray();
            
            return $this->respond([
                'status' => 'success',
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    // GET /api/books-available - Get available books for borrowing
    public function booksAvailable()
    {
        try {
            $books = $this->db->table('books')
                ->select('id, nama_buku, nama_penerbit, tahun, status')
                ->where('status', 'tersedia')
                ->orderBy('nama_buku', 'ASC')
                ->get()
                ->getResultArray();
            
            return $this->respond([
                'status' => 'success',
                'data' => $books
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    // GET /api/peminjaman - Get all peminjaman
    public function peminjaman()
    {
        try {
            $peminjaman = $this->db->table('peminjaman p')
                ->select('p.*, u.username')
                ->join('users u', 'u.id = p.user_id', 'left')
                ->orderBy('p.id_pinjam', 'DESC')
                ->get()
                ->getResultArray();

            // Get details untuk setiap peminjaman
            foreach ($peminjaman as &$p) {
                $details = $this->db->table('detail_pinjam dp')
                    ->select('dp.*, b.nama_buku, b.nama_penerbit')
                    ->join('books b', 'b.id = dp.buku_id', 'left')
                    ->where('dp.id_pinjam', $p['id_pinjam'])
                    ->get()
                    ->getResultArray();

                $p['details'] = $details;
            }
            
            return $this->respond([
                'status' => 'success',
                'data' => $peminjaman
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    // GET /api/peminjaman/:id - Get peminjaman by ID
    public function peminjamanDetail($id)
    {
        try {
            $peminjaman = $this->db->table('peminjaman p')
                ->select('p.*, u.username')
                ->join('users u', 'u.id = p.user_id', 'left')
                ->where('p.id_pinjam', $id)
                ->get()
                ->getRowArray();

            if (!$peminjaman) {
                return $this->failNotFound('Peminjaman tidak ditemukan');
            }

            // Get detail buku
            $details = $this->db->table('detail_pinjam dp')
                ->select('dp.*, b.nama_buku, b.nama_penerbit, b.tahun')
                ->join('books b', 'b.id = dp.buku_id', 'left')
                ->where('dp.id_pinjam', $id)
                ->get()
                ->getResultArray();

            $peminjaman['details'] = $details;
            
            return $this->respond([
                'status' => 'success',
                'data' => $peminjaman
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    // GET /api/books-stats - Get books statistics
    public function booksStats()
    {
        try {
            // Total buku
            $totalBuku = $this->db->table('books')->countAllResults();
            
            // Buku tersedia
            $bukuTersedia = $this->db->table('books')
                ->where('status', 'tersedia')
                ->countAllResults();
            
            // Buku sedang dipinjam (dari detail_pinjam dengan status DIpinjam)
            $bukuDipinjam = $this->db->table('detail_pinjam dp')
                ->join('peminjaman p', 'p.id_pinjam = dp.id_pinjam')
                ->where('p.status', 'DIpinjam')
                ->selectSum('dp.jumlah', 'total')
                ->get()
                ->getRow()
                ->total ?? 0;
            
            return $this->respond([
                'status' => 'success',
                'data' => [
                    'total_buku' => $totalBuku,
                    'buku_tersedia' => $bukuTersedia,
                    'buku_dipinjam' => (int)$bukuDipinjam
                ]
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage(), 500);
        }
    }

    // POST /api/peminjaman - Create new peminjaman
    public function createPeminjaman()
    {
        $json = $this->request->getJSON();
        
        // Validasi input
        if (!isset($json->user_id) || !isset($json->tanggal_pinjam) || !isset($json->books)) {
            return $this->fail('Data tidak lengkap. Diperlukan: user_id, tanggal_pinjam, books', 400);
        }
        
        if (empty($json->books) || !is_array($json->books)) {
            return $this->fail('Minimal harus ada 1 buku yang dipinjam', 400);
        }
        
        $this->db->transStart();
        
        try {
            // Insert peminjaman
            $this->db->table('peminjaman')->insert([
                'user_id' => $json->user_id,
                'tanggal_pinjam' => $json->tanggal_pinjam,
                'tanggal_balik' => $json->tanggal_balik ?? null,
                'status' => $json->status ?? 'DIpinjam'
            ]);
            
            $id_pinjam = $this->db->insertID();
            
            // Insert detail peminjaman
            foreach ($json->books as $book) {
                $this->db->table('detail_pinjam')->insert([
                    'id_pinjam' => $id_pinjam,
                    'buku_id' => $book->buku_id,
                    'jumlah' => $book->jumlah ?? 1
                ]);
            }
            
            $this->db->transComplete();
            
            if ($this->db->transStatus() === false) {
                return $this->fail('Gagal menyimpan data peminjaman', 500);
            }
            
            // Get data lengkap yang baru dibuat
            $peminjaman = $this->db->table('peminjaman p')
                ->select('p.*, u.username')
                ->join('users u', 'u.id = p.user_id', 'left')
                ->where('p.id_pinjam', $id_pinjam)
                ->get()
                ->getRowArray();

            $details = $this->db->table('detail_pinjam dp')
                ->select('dp.*, b.nama_buku, b.nama_penerbit')
                ->join('books b', 'b.id = dp.buku_id', 'left')
                ->where('dp.id_pinjam', $id_pinjam)
                ->get()
                ->getResultArray();

            $peminjaman['details'] = $details;
            
            return $this->respondCreated([
                'status' => 'success',
                'message' => 'Peminjaman berhasil dibuat',
                'data' => $peminjaman
            ]);
            
        } catch (\Exception $e) {
            $this->db->transRollback();
            return $this->fail($e->getMessage(), 500);
        }
    }

}