<?php

namespace Database\Seeders;

use App\Models\Fish;
use Illuminate\Database\Seeder;

class FishSeeder extends Seeder
{
    public function run(): void
    {
        $ikan = [
            [
                'jenis_ikan' => 'Koi',
                'nama'       => 'Koi Kohaku Premium',
                'ukuran'     => '35 cm',
                'deskripsi'  => 'Koi Kohaku dengan pola merah (hi) tegas di atas dasar putih bersih. Sehat, gerak aktif, usia sekitar 2 tahun.',
                'status'     => 'terjual',
            ],
            [
                'jenis_ikan' => 'Koi',
                'nama'       => 'Koi Showa Sanshoku',
                'ukuran'     => '40 cm',
                'deskripsi'  => 'Koi Showa tiga warna (hitam, merah, putih) dengan sumi pekat dan bentuk tubuh proporsional.',
                'status'     => 'terjual',
            ],
            [
                'jenis_ikan' => 'Louhan',
                'nama'       => 'Louhan Kamfa Jumbo',
                'ukuran'     => '25 cm',
                'deskripsi'  => 'Louhan Kamfa dengan jenong menonjol dan mutiara merata di seluruh badan. Pakan lahap, sudah jinak.',
                'status'     => 'terjual',
            ],
            [
                'jenis_ikan' => 'Arwana',
                'nama'       => 'Arwana Super Red',
                'ukuran'     => '45 cm',
                'deskripsi'  => 'Arwana Super Red dengan warna merah menyala pada sisik dan sirip. Disertai sertifikat dan microchip.',
                'status'     => 'dilelang',
            ],
            [
                'jenis_ikan' => 'Cupang',
                'nama'       => 'Cupang Halfmoon Blue Rim',
                'ukuran'     => '16 cm',
                'deskripsi'  => 'Cupang Halfmoon jantan, sirip ekor mekar 180 derajat dengan rim biru. Cocok untuk kontes maupun koleksi.',
                'status'     => 'dilelang',
            ],
            [
                'jenis_ikan' => 'Discus',
                'nama'       => 'Discus Pigeon Blood',
                'ukuran'     => '14 cm',
                'deskripsi'  => 'Discus Pigeon Blood dengan warna oranye kekuningan cerah dan bentuk bulat sempurna.',
                'status'     => 'dilelang',
            ],
            [
                'jenis_ikan' => 'Oscar',
                'nama'       => 'Oscar Albino Tiger',
                'ukuran'     => '20 cm',
                'deskripsi'  => 'Oscar Albino Tiger dengan corak merah di atas dasar putih. Aktif dan lahap makan.',
                'status'     => 'tersedia',
            ],
            [
                'jenis_ikan' => 'Guppy',
                'nama'       => 'Guppy Full Red Dragon',
                'ukuran'     => '11 cm',
                'deskripsi'  => 'Sepasang Guppy Full Red Dragon dengan warna merah solid dari kepala hingga ekor.',
                'status'     => 'tersedia',
            ],
        ];

        foreach ($ikan as $data) {
            Fish::firstOrCreate(['nama' => $data['nama']], $data);
        }
    }
}
