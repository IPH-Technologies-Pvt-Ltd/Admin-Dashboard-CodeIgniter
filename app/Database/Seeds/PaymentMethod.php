<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PaymentMethod extends Seeder
{
    public function run()
    {
        $data = [
            'key_id' => 'rzp_test_idqWqPn2Zr27a0',
            'key_secret' => 'u5E5UPKD0xSrubefUCnozO77',
            'created_at' => date("Y-m-d H:i:s"),
        ];
        $this->db->table('payment_method')->insert($data);
    }
}
