<?php

namespace Tests\Feature\Api;

use App\Models\Member;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthActivateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('lockout:activate:MEM-TEST-0001:127.0.0.1');
        RateLimiter::clear('lockout:activate:global:MEM-TEST-0001');
    }

    protected function tearDown(): void
    {
        RateLimiter::clear('lockout:activate:MEM-TEST-0001:127.0.0.1');
        RateLimiter::clear('lockout:activate:global:MEM-TEST-0001');
        parent::tearDown();
    }

    public function test_activation_succeeds_with_valid_code_and_strong_pin(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $plainCode = 'AKTIF888';
        $member->forceFill([
            'activation_code' => Hash::make($plainCode),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => $plainCode,
            'pin' => '849201',
            'pin_confirmation' => '849201',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Aktivasi akun berhasil. Silakan login menggunakan kode member dan PIN Anda.',
                'data' => null,
            ]);

        $member->refresh();
        $this->assertNull($member->activation_code);
        $this->assertNull($member->activation_code_expires_at);
        $this->assertTrue(Hash::check('849201', $member->password));
    }

    public function test_activation_fails_with_weak_sequential_pin(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'activation_code' => Hash::make('AKTIF888'),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'AKTIF888',
            'pin' => '123456',
            'pin_confirmation' => '123456',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['pin']);
    }

    public function test_activation_fails_with_weak_repeating_digits_pin(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'activation_code' => Hash::make('AKTIF888'),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'AKTIF888',
            'pin' => '222222',
            'pin_confirmation' => '222222',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['pin']);
    }

    public function test_activation_fails_with_wrong_activation_code(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'activation_code' => Hash::make('AKTIF888'),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'WRONG123',
            'pin' => '849201',
            'pin_confirmation' => '849201',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Kode member atau kode aktivasi tidak valid.',
                'data' => null,
            ]);
    }

    public function test_activation_fails_with_expired_activation_code(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'activation_code' => Hash::make('AKTIF888'),
            'activation_code_expires_at' => now()->subMinutes(10),
        ])->save();

        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'AKTIF888',
            'pin' => '849201',
            'pin_confirmation' => '849201',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'message' => 'Kode member atau kode aktivasi tidak valid.',
                'data' => null,
            ]);
    }

    public function test_activation_code_cannot_be_used_twice(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'activation_code' => Hash::make('AKTIF888'),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        // Aktivasi pertama (sukses)
        $firstAttempt = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'AKTIF888',
            'pin' => '849201',
            'pin_confirmation' => '849201',
        ]);
        $firstAttempt->assertStatus(200);

        // Aktivasi kedua dengan kode yang sama (gagal)
        $secondAttempt = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'AKTIF888',
            'pin' => '958273',
            'pin_confirmation' => '958273',
        ]);
        $secondAttempt->assertStatus(422)
            ->assertJson([
                'message' => 'Kode member atau kode aktivasi tidak valid.',
                'data' => null,
            ]);
    }

    public function test_reactivation_revokes_all_old_tokens(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        // Buat 2 token aktif lama
        $member->createToken('token-1', ['member']);
        $member->createToken('token-2', ['member']);
        $this->assertSame(2, $member->tokens()->count());

        // Admin buat kode aktivasi baru
        $member->forceFill([
            'activation_code' => Hash::make('NEWCODE1'),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        // Member aktivasi ulang
        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'NEWCODE1',
            'pin' => '718293',
            'pin_confirmation' => '718293',
        ]);

        $response->assertStatus(200);

        // Verifikasi semua token lama telah dicabut
        $this->assertSame(0, $member->tokens()->count());
    }

    public function test_activation_lockout_per_member_code_and_ip(): void
    {
        $member = Member::create([
            'name' => 'John Doe',
            'instagram' => 'johndoe',
            'member_code' => 'MEM-TEST-0001',
            'age' => 25,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'activation_code' => Hash::make('AKTIF888'),
            'activation_code_expires_at' => now()->addHours(24),
        ])->save();

        // 5 kali gagal berturut-turut
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/activate', [
                'member_code' => 'MEM-TEST-0001',
                'activation_code' => 'WRONG' . $i,
                'pin' => '849201',
                'pin_confirmation' => '849201',
            ])->assertStatus(422);
        }

        // Percobaan ke-6 harus ditolak 429 (Lockout)
        $lockedResponse = $this->postJson('/api/v1/auth/activate', [
            'member_code' => 'MEM-TEST-0001',
            'activation_code' => 'AKTIF888',
            'pin' => '849201',
            'pin_confirmation' => '849201',
        ]);

        $lockedResponse->assertStatus(429);
    }

    public function test_activation_global_lockout_per_member_code(): void
    {
        $memberCode = 'MEM-TEST-0001';
        $globalKey = 'lockout:activate:global:' . $memberCode;

        // Simulasikan 20 hit pada rate limiter global
        for ($i = 0; $i < 20; $i++) {
            RateLimiter::hit($globalKey, 15 * 60);
        }

        $response = $this->postJson('/api/v1/auth/activate', [
            'member_code' => $memberCode,
            'activation_code' => 'ANYCODE1',
            'pin' => '849201',
            'pin_confirmation' => '849201',
        ]);

        $response->assertStatus(429);
    }
}
