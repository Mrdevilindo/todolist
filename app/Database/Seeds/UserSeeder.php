<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new User();
        
        // Data untuk user admin
        $userData = [
            [
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'fullname' => 'Administrator',
                'bio' => 'Saya adalah administrator sistem',
                'profile_image' => 'default.jpg',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
        ];
        
        // Insert data ke tabel users
        foreach ($userData as $user) {
            $userModel->insert($user);
        }
        
        // Tampilkan pesan berhasil
        echo "Seeder User berhasil dijalankan\n";
    }
}
