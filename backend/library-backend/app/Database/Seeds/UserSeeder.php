<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            'password' => '$2y$10$6l6FNXjumRaUf2rqaLeKzeZGi82w4NxprQJ7SDPaO9vSkDE99QhYC', // password: admin123
        ];

        $this->db->table('users')->insert($data);
    }
}
