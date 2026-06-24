<?php
include 'crud.php';

// Data produk sample
$data_sample = array(
    array(
        'nama' => 'The Witcher 3: Wild Hunt',
        'deskripsi' => 'RPG open-world dengan cerita yang mendalam dan grafis memukau',
        'harga' => 250000,
        'genre' => 'RPG',
        'platform' => 'PC',
        'stok' => 15,
        'developer' => 'CD Projekt Red',
        'rating' => 9.5,
        'gambar' => 'https://images.unsplash.com/photo-1538481143235-a2fab56cbf6d?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Elden Ring',
        'deskripsi' => 'Action RPG challenging dengan open-world exploration',
        'harga' => 300000,
        'genre' => 'Action',
        'platform' => 'PlayStation',
        'stok' => 20,
        'developer' => 'FromSoftware',
        'rating' => 9.3,
        'gambar' => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Cyberpunk 2077',
        'deskripsi' => 'RPG futuristik dengan sistem pilihan yang luas',
        'harga' => 280000,
        'genre' => 'RPG',
        'platform' => 'PC',
        'stok' => 10,
        'developer' => 'CD Projekt Red',
        'rating' => 8.8,
        'gambar' => 'https://images.unsplash.com/photo-1535869975832-19a0c4f4d3d0?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Counter-Strike 2',
        'deskripsi' => 'Tactical FPS dengan gameplay competitive yang seru',
        'harga' => 150000,
        'genre' => 'FPS',
        'platform' => 'PC',
        'stok' => 50,
        'developer' => 'Valve',
        'rating' => 8.5,
        'gambar' => 'https://images.unsplash.com/photo-1535869975832-19a0c4f4d3d0?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Mario Kart 8 Deluxe',
        'deskripsi' => 'Racing game seru untuk dimainkan bersama teman dan keluarga',
        'harga' => 420000,
        'genre' => 'Sports',
        'platform' => 'Nintendo',
        'stok' => 25,
        'developer' => 'Nintendo',
        'rating' => 9.0,
        'gambar' => 'https://images.unsplash.com/photo-1552820728-8ac41f1ce891?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Hollow Knight',
        'deskripsi' => 'Action platformer indie dengan gameplay yang challenging',
        'harga' => 75000,
        'genre' => 'Adventure',
        'platform' => 'PC',
        'stok' => 30,
        'developer' => 'Team Cherry',
        'rating' => 8.7,
        'gambar' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Stardew Valley',
        'deskripsi' => 'Simulation game tentang bercocok tanam dan farming yang relaxing',
        'harga' => 100000,
        'genre' => 'Simulation',
        'platform' => 'PC',
        'stok' => 40,
        'developer' => 'ConcernedApe',
        'rating' => 9.2,
        'gambar' => 'https://images.unsplash.com/photo-1552806435-c2ca8a0b2e22?w=400&h=300&fit=crop'
    ),
    array(
        'nama' => 'Among Us',
        'deskripsi' => 'Game multiplayer social deduction yang viral',
        'harga' => 50000,
        'genre' => 'Strategy',
        'platform' => 'Mobile',
        'stok' => 100,
        'developer' => 'Innersloth',
        'rating' => 8.0,
        'gambar' => 'https://images.unsplash.com/photo-1556656793-08538906a9f8?w=400&h=300&fit=crop'
    )
);

// Cek apakah ada produk sudah ada
$existing = ambilSemuaProduk();
if (count($existing) == 0) {
    echo "<h2>Menambahkan data sample produk...</h2>";
    foreach ($data_sample as $produk) {
        $result = tambahProduk(
            $produk['nama'],
            $produk['deskripsi'],
            $produk['harga'],
            $produk['genre'],
            $produk['platform'],
            $produk['stok'],
            $produk['developer'],
            $produk['rating'],
            $produk['gambar']
        );
        if ($result['status'] === 'success') {
            echo "<p>✓ {$produk['nama']} berhasil ditambahkan</p>";
        } else {
            echo "<p>✗ Error: {$result['message']}</p>";
        }
    }
    echo "<br><p><strong>Data sample selesai ditambahkan!</strong></p>";
    echo "<p><a href='index.php'>Kembali ke aplikasi</a></p>";
} else {
    echo "<p>Produk sudah ada di database. <a href='index.php'>Kembali ke aplikasi</a></p>";
}
?>
