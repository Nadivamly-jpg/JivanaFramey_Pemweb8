<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Frame;

class FrameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Frame::create([
            'nama_frame' => 'Summer Vibes',
            'kategori' => 'Cute',
            'gambar' => 'default1.png',
            'deskripsi' => 'Frame bertema musim panas dengan nuansa ceria.'
        ]);

        Frame::create([
            'nama_frame' => 'Sakura Bloom',
            'kategori' => 'Floral',
            'gambar' => 'default2.png',
            'deskripsi' => 'Frame bunga sakura dengan desain elegan.'
        ]);

        Frame::create([
            'nama_frame' => 'Minimal White',
            'kategori' => 'Estetik',
            'gambar' => 'default3.png',
            'deskripsi' => 'Frame minimalis dengan warna putih bersih.'
        ]);

        Frame::create([
            'nama_frame' => 'Pink Dream',
            'kategori' => 'Cute',
            'gambar' => 'default4.png',
            'deskripsi' => 'Frame bernuansa pink yang manis.'
        ]);

        Frame::create([
            'nama_frame' => 'Vintage Flower',
            'kategori' => 'Floral',
            'gambar' => 'default5.png',
            'deskripsi' => 'Frame bunga bergaya vintage.'
        ]);
    }
}