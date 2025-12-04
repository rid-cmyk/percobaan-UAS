<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class DebugAuth extends ResourceController
{
    protected $format = 'json';
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // GET /api/debug/users - Lihat semua user
    public function listUsers()
    {
        $users = $this->db->table('users')->get()->getResult();
        
        $result = [];
        foreach ($users as $user) {
            $result[] = [
                'id' => $user->id,
                'username' => $user->username,
                'password_hash' => $user->password,
                'password_length' => strlen($user->password),
                'created_at' => $user->created_at ?? 'N/A'
            ];
        }
        
        return $this->respond([
            'total_users' => count($result),
            'users' => $result
        ]);
    }

    // POST /api/debug/test-login - Test login dengan detail
    public function testLogin()
    {
        $json = $this->request->getJSON();
        $username = $json ? $json->username : $this->request->getVar('username');
        $password = $json ? $json->password : $this->request->getVar('password');

        $debug = [
            'received_username' => $username,
            'received_password' => $password,
            'password_length' => strlen($password ?? ''),
        ];

        if (!$username || !$password) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Username and password are required',
                'debug' => $debug
            ]);
        }

        // Cari user
        $user = $this->db->table('users')->where('username', $username)->get()->getRow();

        if (!$user) {
            return $this->respond([
                'status' => 'error',
                'message' => 'User not found',
                'debug' => $debug
            ]);
        }

        $debug['user_found'] = true;
        $debug['user_id'] = $user->id;
        $debug['stored_hash'] = $user->password;
        $debug['hash_length'] = strlen($user->password);

        // Test password
        $passwordMatch = password_verify($password, $user->password);
        $debug['password_verify_result'] = $passwordMatch;

        if ($passwordMatch) {
            return $this->respond([
                'status' => 'success',
                'message' => 'Login successful!',
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username
                ],
                'debug' => $debug
            ]);
        } else {
            return $this->respond([
                'status' => 'error',
                'message' => 'Password does not match',
                'debug' => $debug
            ]);
        }
    }

    // POST /api/debug/create-user - Buat user baru dengan password yang benar
    public function createUser()
    {
        $json = $this->request->getJSON();
        $username = $json ? $json->username : $this->request->getVar('username');
        $password = $json ? $json->password : $this->request->getVar('password');

        if (!$username || !$password) {
            return $this->fail('Username and password are required', 400);
        }

        // Cek apakah user sudah ada
        $existing = $this->db->table('users')->where('username', $username)->get()->getRow();
        if ($existing) {
            return $this->fail('User already exists', 400);
        }

        // Hash password dengan benar
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $this->db->table('users')->insert([
            'username' => $username,
            'password' => $hashedPassword,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return $this->respond([
            'status' => 'success',
            'message' => 'User created successfully',
            'user' => [
                'username' => $username,
                'password_hash' => $hashedPassword
            ]
        ]);
    }

    // POST /api/debug/reset-admin - Reset password admin
    public function resetAdmin()
    {
        $newPassword = 'admin123';
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update admin user
        $this->db->table('users')
            ->where('username', 'admin')
            ->update(['password' => $hashedPassword]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Admin password reset to: admin123',
            'new_hash' => $hashedPassword
        ]);
    }
}
