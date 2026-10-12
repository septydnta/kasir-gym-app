<?php

namespace Tests\Feature\Api;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\MembershipPackage;
use App\Models\MembershipTransaction;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemberDataTest extends TestCase
{
    use RefreshDatabase;

    private function createCashierUser(): User
    {
        return User::create([
            'name' => 'Kasir Hasya',
            'email' => 'kasir@hasyagym.com',
            'password' => 'secret123',
            'role' => 'kasir',
            'phone_number' => '081234567890',
        ]);
    }

    private function createMemberWithToken(string $name = 'Member Test', string $code = 'MEM-TEST-0001'): array
    {
        $member = Member::create([
            'name' => $name,
            'instagram' => strtolower(str_replace(' ', '', $name)),
            'member_code' => $code,
            'age' => 25,
            'status' => 'aktif',
        ]);

        $token = $member->createToken('test-app', ['member'])->plainTextToken;

        return [$member, $token];
    }

    public function test_unauthenticated_request_is_rejected_on_all_protected_endpoints(): void
    {
        $endpoints = [
            '/api/v1/me',
            '/api/v1/membership',
            '/api/v1/membership/history',
            '/api/v1/attendances',
        ];

        foreach ($endpoints as $url) {
            $response = $this->getJson($url);
            $response->assertStatus(401)
                ->assertJson([
                    'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
                    'data' => null,
                ]);
        }
    }

    public function test_fake_or_malformed_token_is_rejected(): void
    {
        $response = $this->withHeader('Authorization', 'Bearer 999|malformedfakejwttoken')
            ->getJson('/api/v1/me');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
                'data' => null,
            ]);
    }

    public function test_me_and_membership_status_are_consistent_and_dynamic(): void
    {
        $cashier = $this->createCashierUser();
        [$member, $token] = $this->createMemberWithToken('Active Member', 'MEM-ACT-0001');

        $package = MembershipPackage::create([
            'name' => 'Paket Sebulan',
            'duration_days' => 30,
            'category' => 'umum',
            'price' => 150000,
        ]);

        $tx = Transaction::create([
            'cashier_id' => $cashier->id,
            'member_id' => $member->id,
            'package_id' => $package->id,
            'transaction_type' => 'membership',
            'total_amount' => 150000,
            'discount' => 0,
            'payment_method' => 'cash',
        ]);

        // Kasus 1: Paket masih aktif (s/d 10 hari ke depan)
        $mTx = MembershipTransaction::create([
            'transaction_id' => $tx->id,
            'member_id' => $member->id,
            'package_id' => $package->id,
            'amount_paid' => 150000,
            'active_from' => Carbon::today()->subDays(20)->toDateString(),
            'active_until' => Carbon::today()->addDays(10)->toDateString(),
        ]);

        $meResponse = $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/v1/me');
        $membershipResponse = $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/v1/membership');

        $meResponse->assertStatus(200)->assertJsonPath('data.status', 'aktif');
        $membershipResponse->assertStatus(200)
            ->assertJsonPath('data.status', 'aktif')
            ->assertJsonPath('data.remaining_days', 10);

        // Kasus 2: Masa aktif lewat 2 hari (Grace Period)
        $mTx->update([
            'active_until' => Carbon::today()->subDays(2)->toDateString(),
        ]);

        $meResponseGrace = $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/v1/me');
        $membershipResponseGrace = $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/v1/membership');

        $meResponseGrace->assertStatus(200)->assertJsonPath('data.status', 'grace_period');
        $membershipResponseGrace->assertStatus(200)->assertJsonPath('data.status', 'grace_period');

        // Kasus 3: Masa aktif lewat 5 hari (Tidak Aktif)
        $mTx->update([
            'active_until' => Carbon::today()->subDays(5)->toDateString(),
        ]);

        $meResponseInactive = $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/v1/me');
        $membershipResponseInactive = $this->withHeader('Authorization', 'Bearer ' . $token)->getJson('/api/v1/membership');

        $meResponseInactive->assertStatus(200)->assertJsonPath('data.status', 'tidak aktif');
        $membershipResponseInactive->assertStatus(200)->assertJsonPath('data.status', 'tidak aktif');
    }

    public function test_member_data_isolation_member_a_cannot_see_member_b_data(): void
    {
        $cashier = $this->createCashierUser();
        [$memberA, $tokenA] = $this->createMemberWithToken('Member Alpha', 'MEM-AAA-0001');
        [$memberB, $tokenB] = $this->createMemberWithToken('Member Beta', 'MEM-BBB-0002');

        $package = MembershipPackage::create([
            'name' => 'Paket Gym',
            'duration_days' => 30,
            'category' => 'umum',
            'price' => 150000,
        ]);

        // Transaksi & Absensi untuk Member A
        $txA = Transaction::create([
            'cashier_id' => $cashier->id,
            'member_id' => $memberA->id,
            'package_id' => $package->id,
            'transaction_type' => 'membership',
            'total_amount' => 150000,
            'discount' => 0,
            'payment_method' => 'cash',
        ]);
        MembershipTransaction::create([
            'transaction_id' => $txA->id,
            'member_id' => $memberA->id,
            'package_id' => $package->id,
            'amount_paid' => 150000,
            'active_from' => Carbon::today()->toDateString(),
            'active_until' => Carbon::today()->addDays(30)->toDateString(),
        ]);
        Attendance::create([
            'member_id' => $memberA->id,
            'check_in_time' => Carbon::now(),
        ]);

        // Transaksi & Absensi untuk Member B
        $txB = Transaction::create([
            'cashier_id' => $cashier->id,
            'member_id' => $memberB->id,
            'package_id' => $package->id,
            'transaction_type' => 'membership',
            'total_amount' => 150000,
            'discount' => 0,
            'payment_method' => 'qris',
        ]);
        MembershipTransaction::create([
            'transaction_id' => $txB->id,
            'member_id' => $memberB->id,
            'package_id' => $package->id,
            'amount_paid' => 150000,
            'active_from' => Carbon::today()->toDateString(),
            'active_until' => Carbon::today()->addDays(30)->toDateString(),
        ]);
        Attendance::create([
            'member_id' => $memberB->id,
            'check_in_time' => Carbon::now()->subDay(),
        ]);

        // 1. Member A cek profile & membership
        $meA = $this->withHeader('Authorization', 'Bearer ' . $tokenA)->getJson('/api/v1/me');
        $meA->assertStatus(200)->assertJsonPath('data.member_code', 'MEM-AAA-0001');

        $membA = $this->withHeader('Authorization', 'Bearer ' . $tokenA)->getJson('/api/v1/membership');
        $membA->assertStatus(200)->assertJsonPath('data.status', 'aktif');

        // Member A cek riwayat transaksi: hanya melihat transaksi miliknya (txA)
        $histA = $this->withHeader('Authorization', 'Bearer ' . $tokenA)->getJson('/api/v1/membership/history');
        $histA->assertStatus(200)
            ->assertJsonCount(1, 'data.items')
            ->assertJsonPath('data.items.0.transaction_id', $txA->id);

        // Member A cek absensi: hanya melihat absensi miliknya
        $attA = $this->withHeader('Authorization', 'Bearer ' . $tokenA)->getJson('/api/v1/attendances');
        $attA->assertStatus(200)->assertJsonCount(1, 'data.items');

        // Reset auth guards agar Sanctum membaca token Member B dari database
        $this->app['auth']->forgetGuards();

        // 2. Member B cek profile & membership: tidak melihat data Member A
        $meB = $this->withHeader('Authorization', 'Bearer ' . $tokenB)->getJson('/api/v1/me');
        $meB->assertStatus(200)->assertJsonPath('data.member_code', 'MEM-BBB-0002');

        $membB = $this->withHeader('Authorization', 'Bearer ' . $tokenB)->getJson('/api/v1/membership');
        $membB->assertStatus(200)->assertJsonPath('data.status', 'aktif');

        // Member B cek riwayat transaksi: hanya melihat transaksi miliknya (txB)
        $histB = $this->withHeader('Authorization', 'Bearer ' . $tokenB)->getJson('/api/v1/membership/history');
        $histB->assertStatus(200)
            ->assertJsonCount(1, 'data.items')
            ->assertJsonPath('data.items.0.transaction_id', $txB->id);

        // Member B cek absensi: hanya melihat absensi miliknya
        $attB = $this->withHeader('Authorization', 'Bearer ' . $tokenB)->getJson('/api/v1/attendances');
        $attB->assertStatus(200)->assertJsonCount(1, 'data.items');
    }

    public function test_pagination_per_page_is_capped_at_50(): void
    {
        [$member, $token] = $this->createMemberWithToken('Member Paginate', 'MEM-PAG-0001');

        // Request dengan per_page=100 harus dibatasi maksimum 50
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/membership/history?per_page=100');

        $response->assertStatus(200)
            ->assertJsonPath('data.pagination.per_page', 50);

        // Request absensi dengan per_page=200 harus dibatasi maksimum 50
        $attResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/attendances?per_page=200');

        $attResponse->assertStatus(200)
            ->assertJsonPath('data.pagination.per_page', 50);
    }

    public function test_attendances_month_filter_and_validation(): void
    {
        [$member, $token] = $this->createMemberWithToken('Member Absensi', 'MEM-ABS-0001');

        Attendance::create([
            'member_id' => $member->id,
            'check_in_time' => '2026-10-05 09:00:00',
        ]);
        Attendance::create([
            'member_id' => $member->id,
            'check_in_time' => '2026-09-15 10:00:00',
        ]);

        // Filter valid bulan Oktober 2026
        $validMonth = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/attendances?month=2026-10');

        $validMonth->assertStatus(200)
            ->assertJsonCount(1, 'data.items');

        // Filter invalid format string
        $invalidFormat = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/attendances?month=bukan-bulan');

        $invalidFormat->assertStatus(422)
            ->assertJson([
                'message' => 'Format parameter month tidak valid. Gunakan format YYYY-MM (contoh: 2026-10).',
                'data' => null,
            ]);

        // Filter invalid month number (bulan 13)
        $invalidMonthNum = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/attendances?month=2026-13');

        $invalidMonthNum->assertStatus(422);
    }

    public function test_json_structures_of_all_endpoints(): void
    {
        $cashier = $this->createCashierUser();
        [$member, $token] = $this->createMemberWithToken('Structure Member', 'MEM-STR-0001');

        $package = MembershipPackage::create([
            'name' => 'Paket Bulanan',
            'duration_days' => 30,
            'category' => 'umum',
            'price' => 150000,
        ]);

        $tx = Transaction::create([
            'cashier_id' => $cashier->id,
            'member_id' => $member->id,
            'package_id' => $package->id,
            'transaction_type' => 'membership',
            'total_amount' => 150000,
            'discount' => 0,
            'payment_method' => 'cash',
        ]);

        MembershipTransaction::create([
            'transaction_id' => $tx->id,
            'member_id' => $member->id,
            'package_id' => $package->id,
            'amount_paid' => 150000,
            'active_from' => Carbon::today()->toDateString(),
            'active_until' => Carbon::today()->addDays(30)->toDateString(),
        ]);

        Attendance::create([
            'member_id' => $member->id,
            'check_in_time' => Carbon::now(),
        ]);

        // Health
        $this->getJson('/api/health')
            ->assertStatus(200)
            ->assertJsonStructure(['success', 'message']);

        // Profile /me
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/me')
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'member_code',
                    'name',
                    'instagram',
                    'age',
                    'status',
                    'renewal_count',
                    'daily_visit_count',
                    'registered_at',
                ],
            ]);

        // Membership
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/membership')
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'status',
                    'status_label',
                    'is_active',
                    'is_grace_period',
                    'remaining_days',
                    'active_from',
                    'active_until',
                    'package' => [
                        'id',
                        'name',
                        'category',
                        'duration_days',
                    ],
                ],
            ]);

        // Membership History
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/membership/history')
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'items' => [
                        '*' => [
                            'id',
                            'transaction_id',
                            'amount_paid',
                            'active_from',
                            'active_until',
                            'bulan_iuran',
                            'is_loyalty_claim',
                            'queue_number',
                            'created_at',
                            'package' => [
                                'id',
                                'name',
                                'duration_days',
                                'category',
                                'price',
                            ],
                            'transaction' => [
                                'payment_method',
                                'total_amount',
                                'discount',
                            ],
                        ],
                    ],
                    'pagination' => [
                        'current_page',
                        'last_page',
                        'per_page',
                        'total',
                    ],
                ],
            ]);

        // Attendances
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/attendances')
            ->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'items' => [
                        '*' => [
                            'id',
                            'check_in_time',
                            'date_formatted',
                            'time_formatted',
                            'created_at',
                        ],
                    ],
                    'pagination' => [
                        'current_page',
                        'last_page',
                        'per_page',
                        'total',
                    ],
                ],
            ]);
    }
}
