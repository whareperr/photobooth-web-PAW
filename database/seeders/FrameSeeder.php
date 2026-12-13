<?php

namespace Database\Seeders;

use App\Models\Frame;
use Illuminate\Database\Seeder;

class FrameSeeder extends Seeder
{
    public function run(): void
    {
        $frames = [
            'Chocolate' => 'images/frames/chocolate.png',
            'Cream' => 'images/frames/cream.png',
            'Powder Blue' => 'images/frames/powder-blue.png',
        ];

        // updateOrCreate: aman dijalankan berkali-kali, tidak bikin data dobel
        foreach ($frames as $name => $path) {
            Frame::updateOrCreate(['name' => $name], ['image_path' => $path]);
        }
    }
}
