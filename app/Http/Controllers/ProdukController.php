<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(){
        $daftarProduk = [
            [
                'Nama' => 'Laptop', 
                'Kategori' => 'Elektronik',
                'harga' => 15000000,
                'Stok' => 10
            ],
            [
                'Nama' => 'Smartphone', 
                'Kategori' => 'Elektronik',
                'harga' => 10000000,
                'Stok' => 25
            ],
            [
                'Nama' => 'Meja Kerja', 
                'Kategori' => 'Furniture', 
                'harga' => 2000000,
                'Stok' => 15
            ],
            [
                'Nama' => 'Kursi Kantor', 
                'Kategori' => 'Furniture', 
                'harga' => 1500000,
                'Stok' => 20
            ],
            [
                'Nama' => 'Buku Tulis', 
                'Kategori' => 'Alat Tulis', 
                'harga' => 50000,
                'Stok' => 50
            ],
            [
                'Nama' => 'Printer', 
                'Kategori' => 'Elektronik', 
                'harga' => 3000000,
                'Stok' => 8
            ],
            [
                'Nama' => 'Tas Ransel', 
                'Kategori' => 'Aksesoris', 
                'harga' => 500000,
                'Stok' => 30
            ],
            [
                'Nama' => 'Mouse', 
                'Kategori' => 'Elektronik', 
                'harga' => 200000,
                'Stok' => 40
            ],
            [
                'Nama' => 'Lampu Meja', 
                'Kategori' => 'Elektronik', 
                'harga' => 250000,
                'Stok' => 18
            ],
            [
                'Nama' => 'Kamera Digital', 
                'Kategori' => 'Elektronik', 
                'harga' => 5000000,
                'Stok' => 12
            ]
        ];
        return view ('produk.index', compact('daftarProduk'));
    }
}
