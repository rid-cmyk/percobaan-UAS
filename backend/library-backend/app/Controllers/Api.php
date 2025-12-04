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

}