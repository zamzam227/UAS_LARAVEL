<?php

namespace Database\Seeders;

use App\Models\Inspector;
use Illuminate\Database\Seeder;

class InspectorSeeder extends Seeder
{
    public function run(): void
    {
        // Nama & nomor kontak hanya contoh.
        $rows = [
            ['Fauzan Ardiansyah', 'Bandung', 'motor & mobil', 6, 150000, 250000, 4.9, 128, '081200000001', 'Cek mesin, rangka, kelistrikan, dan keaslian dokumen kendaraan.', 'Tersedia'],
            ['Dedi Hermawan', 'Cimahi', 'mobil', 9, null, 275000, 4.8, 214, '081200000002', 'Spesialis mobil keluarga (MPV/LCGC), termasuk cek banjir dan tabrakan.', 'Tersedia'],
            ['Rizky Pratama', 'Bandung', 'motor', 4, 125000, null, 4.7, 96, '081200000003', 'Fokus motor matic dan sport, cek kilometer dan kondisi CVT.', 'Tersedia'],
            ['Agus Salim', 'Jakarta', 'motor & mobil', 11, 175000, 300000, 4.9, 352, '081200000004', 'Berpengalaman di bengkel resmi, laporan inspeksi lengkap dengan foto.', 'Sibuk'],
            ['Hendra Gunawan', 'Lembang', 'motor', 3, 130000, null, 4.6, 41, '081200000005', 'Inspeksi motor area Lembang dan sekitarnya.', 'Tersedia'],
            ['Joko Santoso', 'Garut', 'mobil', 7, null, 260000, 4.5, 87, '081200000006', 'Inspeksi mobil bekas area Garut dan Tasikmalaya.', 'Nonaktif'],
        ];

        foreach ($rows as [$nama, $kota, $spesialis, $thn, $tm, $tc, $rating, $jml, $kontak, $bio, $status]) {
            Inspector::firstOrCreate(['kontak' => $kontak], [
                'nama' => $nama, 'kota' => $kota, 'spesialis' => $spesialis, 'pengalaman_tahun' => $thn,
                'tarif_motor' => $tm, 'tarif_mobil' => $tc, 'rating' => $rating,
                'jumlah_inspeksi' => $jml, 'bio' => $bio, 'status' => $status,
            ]);
        }
    }
}
