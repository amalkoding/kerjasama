<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();
        $userModel->insert([
            'username' => 'admin',
            'password' => 'admin',
            'role' => 'admin'
        ]);
        $userModel->insert([
            'username' => 'wadir',
            'password' => 'wadir',
            'role' => 'wakil_direktur'
        ]);
        $userModel->insert([
            'username' => 'adjur',
            'password' => 'adjur',
            'role' => 'admin_jurusan'
        ]);
    }
}
