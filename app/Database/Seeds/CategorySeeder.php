<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Makanan', 'slug' => 'makanan'],
            ['name' => 'Minuman', 'slug' => 'minuman'],
            ['name' => 'Snack', 'slug' => 'snack']
        ];

        // Simple insert, ignoring duplicates
        foreach($data as $d) {
            $existing = $this->db->table('categories')->where('name', $d['name'])->get()->getRow();
            if (!$existing) {
                $this->db->table('categories')->insert($d);
            }
        }
    }
}
