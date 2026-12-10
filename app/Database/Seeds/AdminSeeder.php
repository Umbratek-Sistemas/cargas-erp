<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $existe = $this->db->table('users')->where('email', 'admin@cargas.com')->get()->getRow();

        if (! $existe) {
            $this->db->table('users')->insert([
                'name'       => 'Administrador',
                'email'      => 'admin@cargas.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'ativo'      => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
