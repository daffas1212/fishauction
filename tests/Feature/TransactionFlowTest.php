<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\Fish;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransactionFlowTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        static $seq = 1;
        $n = $seq++;

        return User::factory()->create(array_merge([
            'username' => 'user'.$n,
            'role'     => 'user',
        ], $overrides));
    }

    private function createWonTransaction(User $buyer, array $txOverrides = []): Transaction
    {
        $fish = Fish::create([
            'jenis_ikan' => 'Koi Kohaku',
            'nama'       => 'Kohaku Super',
            'ukuran'     => '35 cm',
            'deskripsi'  => 'Ikan koi kualitas kontes',
            'status'     => 'terjual',
        ]);

        $auction = Auction::create([
            'fish_id'         => $fish->id,
            'harga_awal'      => 500000,
            'kelipatan_bid'   => 50000,
            'harga_tertinggi' => 1000000,
            'waktu_mulai'     => now()->subDays(2),
            'waktu_selesai'   => now()->subHour(),
            'batas_bayar_jam' => 24,
            'status'          => 'selesai',
            'pemenang_id'     => $buyer->id,
        ]);

        $transaction = Transaction::create(array_merge([
            'auction_id'        => $auction->id,
            'user_id'           => $buyer->id,
            'total'             => 1000000,
            'alamat_pengiriman' => null,
            'nomor_resi'        => null,
            'batas_waktu_bayar' => now()->addHours(24),
            'status'            => 'menunggu_bayar',
        ], $txOverrides));

        $transaction->payments()->create(['status' => 'pending']);

        return $transaction;
    }

    public function test_full_payment_verification_shipping_and_confirmation_flow(): void
    {
        Storage::fake('local');

        $admin = $this->createUser(['role' => 'admin']);
        $buyer = $this->createUser(['role' => 'user', 'alamat' => 'Jl. Merdeka No. 10']);
        $otherBuyer = $this->createUser(['role' => 'user']);

        $transaction = $this->createWonTransaction($buyer);

        $this->actingAs($buyer)
            ->get(route('transaksi.show', $transaction))
            ->assertOk()
            ->assertSee('Kohaku Super')
            ->assertSee('1.000.000')
            ->assertSee('Bank BCA');

        $this->actingAs($otherBuyer)
            ->get(route('transaksi.show', $transaction))
            ->assertForbidden();

        $file = UploadedFile::fake()->image('bukti.png', 400, 400)->size(500);

        $this->actingAs($buyer)
            ->post(route('transaksi.bayar', $transaction), [
                'metode_pembayaran' => 'Transfer Bank BCA',
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
                'bukti_bayar'       => $file,
            ])
            ->assertRedirect(route('transaksi.show', $transaction));

        $transaction->refresh();
        $payment = $transaction->payments()->latest('id')->first();

        $this->assertSame('menunggu_verifikasi', $transaction->status);
        $this->assertSame('Jl. Merdeka No. 10, Bandung', $transaction->alamat_pengiriman);
        $this->assertNotNull($payment->bukti_bayar);
        Storage::disk('local')->assertExists($payment->bukti_bayar);

        $this->actingAs($buyer)->get(route('pembayaran.bukti', $payment))->assertOk();
        $this->actingAs($admin)->get(route('pembayaran.bukti', $payment))->assertOk();
        $this->actingAs($otherBuyer)->get(route('pembayaran.bukti', $payment))->assertForbidden();

        $this->actingAs($admin)
            ->patch(route('admin.transactions.reject', $transaction), [
                'alasan' => 'Foto bukti transfer buram',
            ])
            ->assertRedirect(route('admin.transactions.show', $transaction));

        $transaction->refresh();
        $payment->refresh();
        $this->assertSame('menunggu_bayar', $transaction->status);
        $this->assertSame('ditolak', $payment->status);
        $this->assertSame('Foto bukti transfer buram', $payment->alasan_tolak);

        $this->actingAs($buyer)
            ->get(route('transaksi.show', $transaction))
            ->assertOk()
            ->assertSee('Foto bukti transfer buram');

        $file2 = UploadedFile::fake()->image('bukti2.webp', 500, 500)->size(600);
        $this->actingAs($buyer)
            ->post(route('transaksi.bayar', $transaction), [
                'metode_pembayaran' => 'Transfer Bank Mandiri',
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Bandung',
                'bukti_bayar'       => $file2,
            ])
            ->assertRedirect(route('transaksi.show', $transaction));

        $transaction->refresh();
        $this->assertSame('menunggu_verifikasi', $transaction->status);
        $this->assertSame(2, $transaction->payments()->count());

        $this->actingAs($admin)
            ->patch(route('admin.transactions.verify', $transaction))
            ->assertRedirect(route('admin.transactions.show', $transaction));

        $transaction->refresh();
        $latestPayment = $transaction->payments()->latest('id')->first();
        $this->assertSame('diproses', $transaction->status);
        $this->assertSame('valid', $latestPayment->status);

        $this->actingAs($buyer)
            ->patch(route('transaksi.terima', $transaction))
            ->assertRedirect(route('transaksi.show', $transaction));
        $this->assertSame('diproses', $transaction->fresh()->status);

        $this->actingAs($admin)
            ->patch(route('admin.transactions.ship', $transaction), [
                'nomor_resi' => 'RESI123456789',
            ])
            ->assertRedirect(route('admin.transactions.show', $transaction));

        $transaction->refresh();
        $this->assertSame('dikirim', $transaction->status);
        $this->assertSame('RESI123456789', $transaction->nomor_resi);

        $this->actingAs($buyer)
            ->patch(route('transaksi.terima', $transaction))
            ->assertRedirect(route('transaksi.show', $transaction));

        $this->assertSame('selesai', $transaction->fresh()->status);
    }

    public function test_upload_validation_rejects_invalid_file_or_oversized_image(): void
    {
        Storage::fake('local');

        $buyer = $this->createUser(['role' => 'user']);
        $transaction = $this->createWonTransaction($buyer);

        $pdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');
        $this->actingAs($buyer)
            ->post(route('transaksi.bayar', $transaction), [
                'metode_pembayaran' => 'Transfer Bank BCA',
                'alamat_pengiriman' => 'Jl. Mawar 1',
                'bukti_bayar'       => $pdf,
            ])
            ->assertSessionHasErrors('bukti_bayar');

        $tooBig = UploadedFile::fake()->image('besar.jpg')->size(2500);
        $this->actingAs($buyer)
            ->post(route('transaksi.bayar', $transaction), [
                'metode_pembayaran' => 'Transfer Bank BCA',
                'alamat_pengiriman' => 'Jl. Mawar 1',
                'bukti_bayar'       => $tooBig,
            ])
            ->assertSessionHasErrors('bukti_bayar');
    }

    public function test_expired_transaction_marked_and_admin_can_cancel_and_restore_fish(): void
    {
        $admin = $this->createUser(['role' => 'admin']);
        $buyer = $this->createUser(['role' => 'user']);

        $transaction = $this->createWonTransaction($buyer, [
            'batas_waktu_bayar' => now()->subMinutes(10),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.transactions.index'))
            ->assertOk();

        $transaction->refresh();
        $this->assertSame('melewati_tenggat', $transaction->status);
        $this->assertSame('expired', $transaction->payments()->first()->status);

        $this->actingAs($admin)
            ->patch(route('admin.transactions.cancel', $transaction))
            ->assertRedirect(route('admin.transactions.show', $transaction));

        $this->assertSame('batal', $transaction->fresh()->status);
        $this->assertSame('tersedia', $transaction->auction->fish->fresh()->status);
    }

    public function test_admin_report_filters_by_date_and_summarizes_revenue(): void
    {
        $admin = $this->createUser(['role' => 'admin']);
        $buyer = $this->createUser(['role' => 'user']);

        $txOld = $this->createWonTransaction($buyer, [
            'total'  => 750000,
            'status' => 'selesai',
        ]);
        Transaction::where('id', $txOld->id)->update(['updated_at' => now()->subDays(10)]);

        $txToday = $this->createWonTransaction($buyer, [
            'total'  => 1250000,
            'status' => 'selesai',
        ]);
        Payment::where('transaction_id', $txToday->id)->update([
            'metode_pembayaran' => 'Transfer Bank Mandiri',
            'status'            => 'valid',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('2.000.000');

        $today = now()->toDateString();
        $this->actingAs($admin)
            ->get(route('admin.laporan.index', [
                'tanggal_mulai'   => $today,
                'tanggal_selesai' => $today,
            ]))
            ->assertOk()
            ->assertSee('1.250.000')
            ->assertDontSee('2.000.000');
    }
}
