<?php

namespace Tests\Feature;

use App\Models\Auction;
use App\Models\Fish;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BidValidationTest extends TestCase
{
    use RefreshDatabase;

    private function createBidder(): User
    {
        static $seq = 1;
        $n = $seq++;

        return User::factory()->create([
            'username'   => 'bidder'.$n,
            'role'       => 'user',
            'no_telepon' => '08123456789'.$n,
            'alamat'     => 'Jl. Koi No. '.$n,
        ]);
    }

    private function createActiveAuction(array $overrides = []): Auction
    {
        $fish = Fish::create([
            'jenis_ikan' => 'Koi Showa',
            'nama'       => 'Showa Kontes',
            'ukuran'     => '30 cm',
            'status'     => 'dilelang',
        ]);

        return Auction::create(array_merge([
            'fish_id'         => $fish->id,
            'harga_awal'      => 200000,
            'kelipatan_bid'   => 25000,
            'harga_tertinggi' => 0,
            'waktu_mulai'     => now()->subHour(),
            'waktu_selesai'   => now()->addHours(2),
            'batas_bayar_jam' => 24,
            'status'          => 'aktif',
        ], $overrides));
    }

    public function test_first_bid_accepts_harga_awal_and_subsequent_bids_require_increment(): void
    {
        $bidder1 = $this->createBidder();
        $bidder2 = $this->createBidder();
        $auction = $this->createActiveAuction();

        $this->actingAs($bidder1)
            ->get(route('lelang.show', $auction))
            ->assertOk()
            ->assertSee('Minimal Bid Berikutnya')
            ->assertSee('Rp 200.000');

        $this->actingAs($bidder1)
            ->post(route('bids.store', $auction), ['nominal' => 199000])
            ->assertSessionHasErrors('nominal');

        $this->actingAs($bidder1)
            ->post(route('bids.store', $auction), ['nominal' => 200000])
            ->assertRedirect(route('lelang.show', $auction))
            ->assertSessionHasNoErrors();

        $auction->refresh();
        $this->assertEquals(200000, (float) $auction->harga_tertinggi);

        $this->actingAs($bidder2)
            ->get(route('lelang.show', $auction))
            ->assertOk()
            ->assertSee('Rp 225.000');

        $this->actingAs($bidder2)
            ->post(route('bids.store', $auction), ['nominal' => 220000])
            ->assertSessionHasErrors('nominal');

        $this->actingAs($bidder2)
            ->post(route('bids.store', $auction), ['nominal' => 225000])
            ->assertRedirect(route('lelang.show', $auction))
            ->assertSessionHasNoErrors();

        $this->assertEquals(225000, (float) $auction->fresh()->harga_tertinggi);
    }

    public function test_bid_is_rejected_when_auction_has_ended(): void
    {
        $bidder = $this->createBidder();
        $auction = $this->createActiveAuction([
            'waktu_selesai' => now()->subMinute(),
        ]);

        $this->actingAs($bidder)
            ->post(route('bids.store', $auction), ['nominal' => 200000])
            ->assertSessionHasErrors('nominal');
    }
}
