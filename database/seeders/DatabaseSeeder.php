<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna
        DB::table('users')->insert([
            'name' => 'Admin Kramatwatu',
            'email' => 'admin@umkmkramatwatu.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'no_hp' => '081200000001',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $penjualId = DB::table('users')->insertGetId([
            'name' => 'Owner Jajanan Ndes',
            'email' => 'jajanandes@umkmkramatwatu.test',
            'password' => Hash::make('password123'),
            'role' => 'penjual',
            'no_hp' => '083870870222',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'name' => 'Pembeli Uji Coba',
            'email' => 'pembeli@umkmkramatwatu.test',
            'password' => Hash::make('password123'),
            'role' => 'pembeli',
            'no_hp' => '081200000002',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Data Desa Kramatwatu & Ongkir
        $villageId = DB::table('villages')->insertGetId([
            'nama_desa' => 'Kramatwatu',
            'zona' => 'Zona 1 (Pusat)',
            'tarif_ongkir' => 5000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('villages')->insert([
            ['nama_desa' => 'Pejaten', 'zona' => 'Zona 1 (Pusat)', 'tarif_ongkir' => 5000, 'created_at' => now(), 'updated_at' => now()],
            ['nama_desa' => 'Toyomerto', 'zona' => 'Zona 2 (Menengah)', 'tarif_ongkir' => 8000, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // 3. Kategori Menu
        $catCamilan = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Camilan',
            'slug' => 'camilan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $catMinuman = DB::table('categories')->insertGetId([
            'nama_kategori' => 'Minuman',
            'slug' => 'minuman',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Profil UMKM Jajanan Ndes
        $umkmId = DB::table('umkm')->insertGetId([
            'user_id' => $penjualId,
            'village_id' => $villageId,
            'nama_usaha' => 'Jajanan Ndes',
            'alamat' => 'Kec. Kramatwatu, Kab. Serang, Banten',
            'jam_buka' => '10:00 - 21:00 WIB',
            'no_wa' => '083870870222',
            'foto' => 'umkm/jajanan-ndes-banner.jpg',
            'deskripsi' => 'Enak, Murah, Bikin Nagih! Cemilan simpel, rasa istimewa.',
            'status_verifikasi' => 'disetujui',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. Daftar Menu Jajanan Ndes
        DB::table('products')->insert([
            ['umkm_id' => $umkmId, 'category_id' => $catCamilan, 'nama_menu' => 'Cumi Cumi Isi Keju (1 Pcs)', 'deskripsi' => 'Cumi goreng krispi renyah dengan isian keju lumer di dalam.', 'harga' => 2000, 'foto' => 'products/cumi-keju.jpg', 'status_tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
            ['umkm_id' => $umkmId, 'category_id' => $catCamilan, 'nama_menu' => 'Keju Aroma (1 Pcs)', 'deskripsi' => 'Kulit lumpia renyah berisi keju manis gurih.', 'harga' => 1000, 'foto' => 'products/keju-aroma.jpg', 'status_tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
            ['umkm_id' => $umkmId, 'category_id' => $catCamilan, 'nama_menu' => 'Risol Mayo (Paket 2 Pcs)', 'deskripsi' => 'Risol lembut krispi berisi mayones gurih dan isian spesial (isi 2 pcs).', 'harga' => 5000, 'foto' => 'products/risol-mayo.jpg', 'status_tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
            ['umkm_id' => $umkmId, 'category_id' => $catCamilan, 'nama_menu' => 'Pisang Krispi (1 Pcs)', 'deskripsi' => 'Pisang goreng balut tepung panir renyah dengan topping cokelat.', 'harga' => 2000, 'foto' => 'products/pisang-krispi.jpg', 'status_tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
            ['umkm_id' => $umkmId, 'category_id' => $catMinuman, 'nama_menu' => 'Pop Ice (1 Cup)', 'deskripsi' => 'Minuman es blender segar aneka varian rasa.', 'harga' => 4000, 'foto' => 'products/pop-ice.jpg', 'status_tersedia' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
