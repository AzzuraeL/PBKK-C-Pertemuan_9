<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        foreach (['admin', 'customer'] as $role) {
            if ($this->db->table('roles')->where('name', $role)->countAllResults() === 0) {
                $this->db->table('roles')->insert(['name' => $role, 'created_at' => $now, 'updated_at' => $now]);
            }
        }

        if ($this->db->table('categories')->countAllResults() === 0) {
            $this->db->table('categories')->insertBatch([
                ['name' => 'Aksesori Meja',           'slug' => 'aksesori-meja',           'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Penerangan & Elektronik', 'slug' => 'penerangan-elektronik',   'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Alat Tulis & Organizer',  'slug' => 'alat-tulis-organizer',    'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['name' => 'Perlengkapan Minum',      'slug' => 'perlengkapan-minum',      'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        $catIds = array_column($this->db->table('categories')->get()->getResultArray(), 'id', 'slug');

        if ($this->db->table('products')->countAllResults() === 0) {
            $products = [
                ['aksesori-meja', 'Matras Meja Kulit Sintetis', 'matras-meja-kulit', 'Alas meja kerja antiselip ukuran 80x40 cm yang tahan air dan mudah dibersihkan.', '145000.00', 18],
                ['aksesori-meja', 'Penyangga Laptop Aluminium', 'penyangga-laptop-aluminium', 'Stand laptop lipat dengan 6 tingkat kemiringan ergonomis untuk pendinginan optimal.', '215000.00', 12],
                ['penerangan-elektronik', 'Lampu Meja LED Lipat', 'lampu-meja-led-lipat', 'Lampu belajar dan kerja dengan tiga tingkat suhu warna dan port pengisian USB-C.', '189000.00', 15],
                ['penerangan-elektronik', 'Hub USB-C 6-in-1', 'hub-usb-c-6-in-1', 'Adaptor ringkas dengan HDMI 4K, dua port USB 3.0, pembaca kartu SD, dan PD charging.', '320000.00', 9],
                ['alat-tulis-organizer', 'Buku Catatan Jahit A5', 'buku-catatan-jahit-a5', 'Notebook kertas gading 100 gsm isi 192 halaman dengan sampul kanvas bertekstur.', '68000.00', 32],
                ['alat-tulis-organizer', 'Wadah Pena Kayu Jati', 'wadah-pena-kayu-jati', 'Kotak penyimpanan alat tulis dan kartu nama berbahan kayu jati finishing matte.', '95000.00', 4],
                ['perlengkapan-minum', 'Tumbler Baja Tahan Karat 500ml', 'tumbler-baja-500ml', 'Botol minum dinding ganda menjaga suhu panas maupun dingin hingga 10 jam.', '165000.00', 20],
                ['perlengkapan-minum', 'Mug Keramik Tutup Kayu', 'mug-keramik-tutup-kayu', 'Cangkir kopi 350 ml dengan penutup kayu alami dan pegangan ergonomis.', '85000.00', 14],
            ];

            foreach ($products as [$catSlug, $name, $slug, $desc, $price, $stock]) {
                $this->db->table('products')->insert([
                    'category_id' => (int) $catIds[$catSlug],
                    'name'        => $name,
                    'slug'        => $slug,
                    'description' => $desc,
                    'price'       => $price,
                    'stock'       => $stock,
                    'image'       => null,
                    'is_active'   => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ]);
                $pid = (int) $this->db->insertID();
                $this->db->table('stock_movements')->insert([
                    'product_id'    => $pid,
                    'order_id'      => null,
                    'movement_type' => 'in',
                    'quantity'      => $stock,
                    'note'          => 'Stok awal katalog PasarKita',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }
    }
}
