<?php

namespace Database\Seeders;

use App\Models\Auction;
use App\Models\Fish;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (Auction::exists()) {
            $this->command?->warn('Data lelang sudah ada. Jalankan: php artisan migrate:fresh --seed');

            return;
        }

        $now    = now()->startOfHour();
        $victor = User::where('email', 'victordoom18@fishauction.test')->firstOrFail();
        $loki   = User::where('email', 'loki@fishauction.test')->firstOrFail();

        Model::unguarded(function () use ($now, $victor, $loki) {
            foreach ($this->ikanTanpaLelang() as $ikan) {
                Fish::create($ikan);
            }

            foreach ($this->skenario($victor, $loki) as $s) {
                $this->seedSkenario($s, $now);
            }
        });
    }

    private function seedSkenario(array $s, Carbon $now): void
    {
        $fish = Fish::create($s['ikan'] + ['status' => 'dilelang']);

        $l       = $s['lelang'];
        $mulai   = $now->copy()->addHours($l['mulai']);
        $selesai = $now->copy()->addHours($l['selesai']);

        $status = $mulai->lte($now) ? 'aktif' : 'terjadwal';

        $auction = Auction::create([
            'fish_id'         => $fish->id,
            'harga_awal'      => $l['harga_awal'],
            'kelipatan_bid'   => $l['kelipatan_bid'],
            'harga_tertinggi' => 0,
            'waktu_mulai'     => $mulai,
            'waktu_selesai'   => $selesai,
            'batas_bayar_jam' => $l['batas_bayar_jam'],
            'status'          => $status,
        ]);

        $bids = $s['bids'] ?? [];
        $this->validasiBids($s['ikan']['nama'], $mulai, $selesai, $now, $bids);

        foreach ($bids as $urutan => [$user, $jamSetelahMulai]) {
            $nominal = $l['harga_awal'] + $urutan * $l['kelipatan_bid'];
            $waktu   = $mulai->copy()->addHours($jamSetelahMulai);

            $auction->bids()->create([
                'user_id'    => $user->id,
                'nominal'    => $nominal,
                'created_at' => $waktu,
                'updated_at' => $waktu,
            ]);

            $auction->harga_tertinggi = $nominal;
        }
        $auction->save();

        if ($selesai->lte($now)) {
            $auction->close();
            $this->sesuaikanTransaksi($auction->fresh(), $s['transaksi'] ?? [], $selesai);
        }
    }

    private function validasiBids(string $nama, Carbon $mulai, Carbon $selesai, Carbon $now, array $bids): void
    {
        $userSebelumnya  = null;
        $waktuSebelumnya = $mulai;

        foreach ($bids as [$user, $jamSetelahMulai]) {
            $waktu = $mulai->copy()->addHours($jamSetelahMulai);

            if ($user->id === $userSebelumnya) {
                throw new \InvalidArgumentException("{$nama}: user yang sama tidak boleh bid berturut-turut.");
            }

            if ($waktu->lt($waktuSebelumnya) || $waktu->gt($selesai) || $waktu->gt($now)) {
                throw new \InvalidArgumentException("{$nama}: waktu bid harus berurutan, dalam jadwal lelang, dan sudah lewat.");
            }

            $userSebelumnya  = $user->id;
            $waktuSebelumnya = $waktu;
        }
    }

    private function sesuaikanTransaksi(Auction $auction, array $t, Carbon $selesai): void
    {
        $transaction = $auction->transaction;

        if (! $transaction) {
            return;
        }

        $diubah      = $selesai->copy()->addHours($t['jam_update'] ?? 0);
        $statusBayar = $t['pembayaran'] ?? 'pending';
        $lunas       = $statusBayar === 'valid';

        $transaction->forceFill([
            'alamat_pengiriman' => $lunas ? $auction->pemenang->alamat : null,
            'nomor_resi'        => $t['resi'] ?? null,
            'batas_waktu_bayar' => $selesai->copy()->addHours($auction->batas_bayar_jam),
            'status'            => $t['status'] ?? 'menunggu_bayar',
            'created_at'        => $selesai,
            'updated_at'        => $diubah,
        ])->save();

        $payment = $transaction->payments()->first();
        $payment->forceFill([
            'status'            => $statusBayar,
            'metode_pembayaran' => $lunas ? 'Transfer Bank BCA' : null,
            'dibayar_pada'      => $lunas ? $selesai->copy()->addHours(3) : null,
            'created_at'        => $selesai,
            'updated_at'        => $diubah,
        ])->save();
    }

    private function skenario(User $victor, User $loki): array
    {
        return [
            [
                'ikan'   => ['jenis_ikan' => 'Koi', 'nama' => 'Koi Kohaku Premium', 'ukuran' => '35 cm',
                    'deskripsi' => 'Koi Kohaku dengan pola merah (hi) tegas di atas dasar putih bersih. Sehat, gerak aktif, usia sekitar 2 tahun.'],
                'lelang' => ['harga_awal' => 500000, 'kelipatan_bid' => 50000, 'mulai' => -96, 'selesai' => -48, 'batas_bayar_jam' => 24],
                'bids'   => [[$victor, 3], [$loki, 10], [$victor, 30]],
                'transaksi' => ['status' => 'selesai', 'resi' => 'JNE0012345678', 'pembayaran' => 'valid', 'jam_update' => 30],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Louhan', 'nama' => 'Louhan Kamfa Jumbo', 'ukuran' => '25 cm',
                    'deskripsi' => 'Louhan Kamfa dengan jenong menonjol dan mutiara merata di seluruh badan. Pakan lahap, sudah jinak.'],
                'lelang' => ['harga_awal' => 1000000, 'kelipatan_bid' => 100000, 'mulai' => -72, 'selesai' => -24, 'batas_bayar_jam' => 24],
                'bids'   => [[$loki, 2], [$victor, 9], [$loki, 20]],
                'transaksi' => ['status' => 'dikirim', 'resi' => 'JNT0098765432', 'pembayaran' => 'valid', 'jam_update' => 8],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Koi', 'nama' => 'Koi Showa Sanshoku', 'ukuran' => '40 cm',
                'deskripsi' => 'Koi Showa tiga warna (hitam, merah, putih) dengan sumi pekat dan bentuk tubuh proporsional.'],
                'lelang' => ['harga_awal' => 750000, 'kelipatan_bid' => 50000, 'mulai' => -30, 'selesai' => -6, 'batas_bayar_jam' => 72],
                'bids'   => [[$loki, 4], [$victor, 12]],
                'transaksi' => ['status' => 'menunggu_bayar', 'pembayaran' => 'pending', 'jam_update' => 0],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Koi', 'nama' => 'Koi Sanke Champion', 'ukuran' => '38 cm',
                'deskripsi' => 'Koi Sanke dengan pola hi dan sumi seimbang di atas dasar shiroji bersih. Sehat dan aktif.'],
                'lelang' => ['harga_awal' => 600000, 'kelipatan_bid' => 50000, 'mulai' => -36, 'selesai' => -12, 'batas_bayar_jam' => 72],
                'bids'   => [[$victor, 2], [$loki, 9], [$victor, 18]],
                'transaksi' => ['status' => 'menunggu_bayar', 'pembayaran' => 'pending', 'jam_update' => 0],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Discus', 'nama' => 'Discus Red Turquoise', 'ukuran' => '15 cm',
                'deskripsi' => 'Discus Red Turquoise dengan corak turquoise rapat dan dasar merah pekat.'],
                'lelang' => ['harga_awal' => 900000, 'kelipatan_bid' => 100000, 'mulai' => -40, 'selesai' => -16, 'batas_bayar_jam' => 72],
                'bids'   => [[$victor, 3], [$loki, 12]],
                'transaksi' => ['status' => 'menunggu_bayar', 'pembayaran' => 'pending', 'jam_update' => 0],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Arwana', 'nama' => 'Arwana Silver Brazil', 'ukuran' => '50 cm',
                'deskripsi' => 'Arwana Silver Brazil dengan sisik perak mengkilap dan gerakan anggun. Pakan lahap.'],
                'lelang' => ['harga_awal' => 1800000, 'kelipatan_bid' => 200000, 'mulai' => -60, 'selesai' => -36, 'batas_bayar_jam' => 48],
                'bids'   => [[$loki, 4], [$victor, 15]],
                'transaksi' => ['status' => 'diproses', 'pembayaran' => 'valid', 'jam_update' => 20],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Cupang', 'nama' => 'Cupang Plakat Fancy Dragon', 'ukuran' => '12 cm',
                    'deskripsi' => 'Cupang Plakat Fancy Dragon dengan sisik tebal berkilau dan ekor pendek ramping.'],
                'lelang' => ['harga_awal' => 100000, 'kelipatan_bid' => 25000, 'mulai' => -70, 'selesai' => -46, 'batas_bayar_jam' => 24],
                'bids'   => [[$victor, 2], [$loki, 10]],
                'transaksi' => ['status' => 'melewati_tenggat', 'pembayaran' => 'expired', 'jam_update' => 24],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Arwana', 'nama' => 'Arwana Super Red', 'ukuran' => '45 cm',
                    'deskripsi' => 'Arwana Super Red dengan warna merah menyala pada sisik dan sirip. Disertai sertifikat dan microchip.'],
                'lelang' => ['harga_awal' => 2000000, 'kelipatan_bid' => 250000, 'mulai' => -6, 'selesai' => 42, 'batas_bayar_jam' => 24],
                'bids'   => [[$victor, 1], [$loki, 3], [$victor, 5]],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Cupang', 'nama' => 'Cupang Halfmoon Blue Rim', 'ukuran' => '16 cm',
                'deskripsi' => 'Cupang Halfmoon jantan, sirip ekor mekar 180 derajat dengan rim biru. Cocok untuk kontes maupun koleksi.'],
                'lelang' => ['harga_awal' => 150000, 'kelipatan_bid' => 25000, 'mulai' => -2, 'selesai' => 46, 'batas_bayar_jam' => 24],
            ],
            [
                'ikan'   => ['jenis_ikan' => 'Discus', 'nama' => 'Discus Pigeon Blood', 'ukuran' => '14 cm',
                'deskripsi' => 'Discus Pigeon Blood dengan warna oranye kekuningan cerah dan bentuk bulat sempurna.'],
                'lelang' => ['harga_awal' => 1500000, 'kelipatan_bid' => 100000, 'mulai' => 24, 'selesai' => 72, 'batas_bayar_jam' => 48],
            ],
        ];
    }

    private function ikanTanpaLelang(): array
    {
        return [
            ['jenis_ikan' => 'Oscar', 'nama' => 'Oscar Albino Tiger', 'ukuran' => '20 cm', 'status' => 'tersedia',
            'deskripsi' => 'Oscar Albino Tiger dengan corak merah di atas dasar putih. Aktif dan lahap makan.'],
            ['jenis_ikan' => 'Guppy', 'nama' => 'Guppy Full Red Dragon', 'ukuran' => '11 cm', 'status' => 'tersedia',
            'deskripsi' => 'Sepasang Guppy Full Red Dragon dengan warna merah solid dari kepala hingga ekor.'],
        ];
    }
}
