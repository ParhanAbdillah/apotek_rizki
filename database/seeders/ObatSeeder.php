<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Obat;
use App\Models\SatuanObat;
use App\Models\StokMasuk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Kategori Dummy
        $kategoriBebas = Category::firstOrCreate(['name' => 'Obat Bebas', 'slug' => 'obat-bebas']);
        $kategoriKeras = Category::firstOrCreate(['name' => 'Obat Keras', 'slug' => 'obat-keras']);
        $kategoriVitamin = Category::firstOrCreate(['name' => 'Vitamin & Suplemen', 'slug' => 'vitamin-suplemen']);

        // Data 5 Obat Beserta Konversinya
        $dataObat = [
            [
                'barcode_sku' => '899012345001',
                'nama_obat' => 'Paracetamol 500mg',
                'nama_generik' => 'Paracetamol',
                'categories_id' => $kategoriBebas->id,
                'satuan_kemasan' => 'Tablet',
                'harga_jual_umum' => 1000,
                'harga_jual_medis' => 800,
                'batas_stok_minimum' => 50,
                'satuan_alternatif' => [
                    ['nama_satuan' => 'Strip', 'nilai_konversi' => 10], // 1 Strip = 10 Tablet
                    ['nama_satuan' => 'Box', 'nilai_konversi' => 100],  // 1 Box = 100 Tablet
                ],
                'stok_awal' => 500, // Tablet
                'harga_beli_awal' => 500
            ],
            [
                'barcode_sku' => '899012345002',
                'nama_obat' => 'Amoxicillin 500mg',
                'nama_generik' => 'Amoxicillin',
                'categories_id' => $kategoriKeras->id,
                'satuan_kemasan' => 'Tablet',
                'harga_jual_umum' => 2000,
                'harga_jual_medis' => 1500,
                'batas_stok_minimum' => 30,
                'satuan_alternatif' => [
                    ['nama_satuan' => 'Strip', 'nilai_konversi' => 10],
                    ['nama_satuan' => 'Box', 'nilai_konversi' => 50],
                ],
                'stok_awal' => 250,
                'harga_beli_awal' => 1000
            ],
            [
                'barcode_sku' => '899012345003',
                'nama_obat' => 'Enervon-C',
                'nama_generik' => 'Multivitamin',
                'categories_id' => $kategoriVitamin->id,
                'satuan_kemasan' => 'Tablet',
                'harga_jual_umum' => 3000,
                'harga_jual_medis' => 2500,
                'batas_stok_minimum' => 20,
                'satuan_alternatif' => [
                    ['nama_satuan' => 'Strip', 'nilai_konversi' => 4],
                    ['nama_satuan' => 'Botol', 'nilai_konversi' => 30],
                ],
                'stok_awal' => 120,
                'harga_beli_awal' => 1500
            ],
            [
                'barcode_sku' => '899012345004',
                'nama_obat' => 'Mylanta Cair 150ml',
                'nama_generik' => 'Antasida Doen',
                'categories_id' => $kategoriBebas->id,
                'satuan_kemasan' => 'Botol',
                'harga_jual_umum' => 15000,
                'harga_jual_medis' => 13500,
                'batas_stok_minimum' => 10,
                'satuan_alternatif' => [
                    ['nama_satuan' => 'Karton', 'nilai_konversi' => 24],
                ],
                'stok_awal' => 50,
                'harga_beli_awal' => 10000
            ],
            [
                'barcode_sku' => '899012345005',
                'nama_obat' => 'Oskadon',
                'nama_generik' => 'Paracetamol + Kafein',
                'categories_id' => $kategoriBebas->id,
                'satuan_kemasan' => 'Tablet',
                'harga_jual_umum' => 500,
                'harga_jual_medis' => 400,
                'batas_stok_minimum' => 100,
                'satuan_alternatif' => [
                    ['nama_satuan' => 'Strip', 'nilai_konversi' => 4],
                    ['nama_satuan' => 'Box', 'nilai_konversi' => 100],
                ],
                'stok_awal' => 1000,
                'harga_beli_awal' => 250
            ],
        ];

        foreach ($dataObat as $data) {
            // 1. Buat Obat
            $obat = Obat::updateOrCreate(
                ['barcode_sku' => $data['barcode_sku']],
                [
                    'nama_obat' => $data['nama_obat'],
                    'nama_generik' => $data['nama_generik'],
                    'categories_id' => $data['categories_id'],
                    'satuan_kemasan' => $data['satuan_kemasan'],
                    'harga_jual_umum' => $data['harga_jual_umum'],
                    'harga_jual_medis' => $data['harga_jual_medis'],
                    'stok' => $data['stok_awal'], // Langsung kasih stok agar siap jual
                    'batas_stok_minimum' => $data['batas_stok_minimum'],
                ]
            );

            // 2. Buat Satuan Alternatif
            foreach ($data['satuan_alternatif'] as $satuan) {
                SatuanObat::updateOrCreate(
                    ['obat_id' => $obat->id, 'nama_satuan' => $satuan['nama_satuan']],
                    ['nilai_konversi' => $satuan['nilai_konversi']]
                );
            }

            // 3. Masukkan ke tabel Gudang (Stok Masuk) agar FIFO bisa baca
            StokMasuk::updateOrCreate(
                ['obat_id' => $obat->id, 'jumlah_masuk' => $data['stok_awal']],
                [
                    'sisa_stok' => $data['stok_awal'],
                    'harga_beli' => $data['harga_beli_awal'],
                    'tanggal_kadaluwarsa' => now()->addYears(2)->toDateString(),
                ]
            );
        }
    }
}
