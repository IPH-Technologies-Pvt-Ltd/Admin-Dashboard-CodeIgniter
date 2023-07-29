<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'name' => 'Amit Verma',
            'email' => 'amit.verma@iphtechnologies.com',
            'password' => password_hash('iphtech@123', PASSWORD_DEFAULT),
            'type' => 1,
            'created_at' => date("Y-m-d H:i:s"),
        ];
        $this->db->table('users')->insert($data);
    }
}
