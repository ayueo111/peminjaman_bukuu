<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Fiksi', 'deskripsi' => 'Buku fiksi, novel, dan cerita pendek'],
            ['nama_kategori' => 'Non Fiksi', 'deskripsi' => 'Buku non fiksi, biografi, dan sejarah'],
            ['nama_kategori' => 'Pelajaran', 'deskripsi' => 'Buku pelajaran sekolah dan buku teks'],
            ['nama_kategori' => 'Teknologi', 'deskripsi' => 'Buku komputer, programming, dan IT'],
            ['nama_kategori' => 'Sains', 'deskripsi' => 'Buku ilmu pengetahuan alam dan sosial'],
            ['nama_kategori' => 'Agama', 'deskripsi' => 'Buku agama dan spiritualitas'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['nama_kategori' => $category['nama_kategori']],
                ['deskripsi' => $category['deskripsi']]
            );
        }
    }
}
