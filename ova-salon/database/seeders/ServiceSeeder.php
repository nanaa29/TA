<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [

            // ===== HAIR TREATMENT =====
            [
                'nama' => 'Hair Cut',
                'harga' => 50000,
                'kategori' => 'Hair',
                'deskripsi' => 'Potong rambut sesuai style pilihan Anda.'
            ],
            [
                'nama' => 'Smooting',
                'harga' => 300000,
                'kategori' => 'Hair',
                'deskripsi' => 'Perawatan pelurus rambut agar lebih halus dan lembut.'
            ],
            [
                'nama' => 'Perming',
                'harga' => 350000,
                'kategori' => 'Hair',
                'deskripsi' => 'Membuat rambut menjadi bergelombang atau curly.'
            ],
            [
                'nama' => 'Rebonding',
                'harga' => 400000,
                'kategori' => 'Hair',
                'deskripsi' => 'Pelurusan rambut tahan lama.'
            ],
            [
                'nama' => 'Hairmask',
                'harga' => 80000,
                'kategori' => 'Hair',
                'deskripsi' => 'Perawatan rambut rusak dan bercabang.'
            ],
            [
                'nama' => 'Creambath',
                'harga' => 70000,
                'kategori' => 'Hair',
                'deskripsi' => 'Relaksasi dan nutrisi rambut agar lebih sehat.'
            ],
            [
                'nama' => 'Keratin',
                'harga' => 450000,
                'kategori' => 'Hair',
                'deskripsi' => 'Perawatan protein keratin untuk rambut lebih halus.'
            ],
            [
                'nama' => 'Colouring',
                'harga' => 250000,
                'kategori' => 'Hair',
                'deskripsi' => 'Pewarnaan rambut dengan pilihan warna terbaik.'
            ],

            // ===== BEAUTY TREATMENT =====
            [
                'nama' => 'Eyelash Extension',
                'harga' => 250000,
                'kategori' => 'Beauty',
                'deskripsi' => 'Mempercantik bulu mata agar tampak lebih lentik dan tebal.'
            ],
            [
                'nama' => 'Facial',
                'harga' => 150000,
                'kategori' => 'Beauty',
                'deskripsi' => 'Perawatan wajah agar bersih dan glowing.'
            ],
            [
                'nama' => 'Hair Extension',
                'harga' => 500000,
                'kategori' => 'Beauty',
                'deskripsi' => 'Menambah panjang atau volume rambut secara instan.'
            ],
            [
                'nama' => 'Nails Art',
                'harga' => 120000,
                'kategori' => 'Beauty',
                'deskripsi' => 'Desain kuku cantik sesuai tren.'
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
