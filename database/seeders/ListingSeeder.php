<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::where('email', 'penjual@jbgarage.test')->firstOrFail();

        // [judul, jenis, tahun, harga, kota, deskripsi, status, views, foto bawaan]
        $rows = [
            ['Honda Beat', 'motor', 2021, 12500000, 'Bandung', 'Honda Beat tahun 2021, kondisi terawat, surat lengkap, siap pakai.', 'Aktif', 324, 'honda-beat-2021.jpg'],
            ['Honda Scoopy', 'motor', 2020, 13500000, 'Cimahi', 'Honda Scoopy tahun 2020, kondisi terawat dan siap digunakan.', 'Aktif', 187, 'honda-scoopy-2020.jpg'],
            ['Suzuki GSX-S150', 'motor', 2019, 18000000, 'Bandung', 'Suzuki GSX-S150 tahun 2019, kondisi baik.', 'Review', 96, 'suzuki-gsx-s150-2019.jpg'],
            ['Honda Brio', 'mobil', 2018, 115000000, 'Bandung', 'Honda Brio tahun 2018, kendaraan terawat.', 'Terjual', 633, 'honda-brio-2018.jpg'],
            ['Yamaha NMAX', 'motor', 2019, 21000000, 'Jakarta', 'Yamaha NMAX tahun 2019, kondisi terawat.', 'Aktif', 142, 'nmax.jpg'],
            ['Honda Vario 125', 'motor', 2020, 17800000, 'Bandung', 'Honda Vario 125 tahun 2020, surat lengkap.', 'Aktif', 98, 'vario-125.jpg'],
            ['Toyota Avanza', 'mobil', 2016, 105000000, 'Cimahi', 'Toyota Avanza tahun 2016, kondisi baik.', 'Aktif', 211, 'toyota-avanza-2016.jpg'],
            ['Toyota Agya', 'mobil', 2017, 78000000, 'Bandung', 'Toyota Agya tahun 2017, siap pakai.', 'Aktif', 156, 'toyota-agya-2017.jpg'],
            ['Yamaha Aerox 155', 'motor', 2021, 20500000, 'Lembang', 'Yamaha Aerox 155 tahun 2021, kondisi terawat.', 'Aktif', 120, 'aerox.jpeg'],
            ['Honda PCX 160', 'motor', 2022, 27000000, 'Bandung', 'Honda PCX 160 tahun 2022, kondisi prima.', 'Aktif', 305, 'pcx.jpg'],
            ['Suzuki Ertiga', 'mobil', 2015, 112000000, 'Garut', 'Suzuki Ertiga tahun 2015, kondisi terawat.', 'Aktif', 77, 'ertiga.jpg'],
            ['Kawasaki Ninja 250', 'motor', 2018, 38000000, 'Bandung', 'Kawasaki Ninja 250 tahun 2018.', 'Aktif', 250, 'ninja.jpg'],
            ['Mitsubishi Xpander', 'mobil', 2019, 185000000, 'Jakarta', 'Mitsubishi Xpander tahun 2019, kondisi baik.', 'Aktif', 189, 'xpander.jpg'],
            ['Honda CBR150R', 'motor', 2020, 25000000, 'Sumedang', 'Honda CBR150R tahun 2020, surat lengkap.', 'Aktif', 134, 'cbr150r.jpg'],
        ];

        foreach ($rows as [$judul, $jenis, $tahun, $harga, $kota, $deskripsi, $status, $views, $foto]) {
            $listing = Listing::firstOrCreate(
                ['user_id' => $seller->id, 'judul' => $judul],
                compact('jenis', 'tahun', 'harga', 'kota', 'deskripsi', 'status', 'views')
                    + ['sold_at' => $status === Listing::STATUS_SOLD ? now()->subDays(9) : null]
            );

            if ($foto) {
                $listing->images()->firstOrCreate(['image_path' => 'assets/img/' . $foto]);
            }
        }
    }
}
