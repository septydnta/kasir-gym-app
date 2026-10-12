<?php

namespace Tests\Feature\Api;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('lockout:login:MEM-LOGIN-0001:127.0.0.1');
        RateLimiter::clear('lockout:login:global:MEM-LOGIN-0001');
    }

    protected function tearDown(): void
    {
        RateLimiter::clear('lockout:login:MEM-LOGIN-0001:127.0.0.1');
        RateLimiter::clear('lockout:login:global:MEM-LOGIN-0001');
        parent::tearDown();
    }

    public function test_login_succeeds_with_correct_pin(): void
    {
        $member = Member::create([
            'name' => 'Jane Doe',
            'instagram' => 'janedoe',
            'member_code' => 'MEM-LOGIN-0001',
            'age' => 24,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'password' => '849201',
        ])->save();

        $response = $this->postJson('/api/v1/auth/login', [
            'member_code' => 'MEM-LOGIN-0001',
            'pin' => '849201',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'expires_at',
                    'member' => [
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
                ],
            ])
            ->assertJson([
                'message' => 'Login berhasil.',
                'data' => [
                    'token_type' => 'Bearer',
                    'member' => [
                        'member_code' => 'MEM-LOGIN-0001',
                        'name' => 'JANE DOE',
                    ],
                ],
            ]);

        // Verifikasi token memiliki ability 'member'
        $token = $member->tokens()->first();
        $this->assertNotNull($token);
        $this->assertTrue($token->can('member'));
    }

    public function test_login_fails_with_wrong_pin_returns_generic_message(): void
    {
        $member = Member::create([
            'name' => 'Jane Doe',
            'instagram' => 'janedoe',
            'member_code' => 'MEM-LOGIN-0001',
            'age' => 24,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'password' => '849201',
        ])->save();

        $response = $this->postJson('/api/v1/auth/login', [
            'member_code' => 'MEM-LOGIN-0001',
            'pin' => '999999',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Kode member atau PIN salah.',
                'data' => null,
            ]);
    }

    public function test_login_fails_with_nonexistent_member_returns_generic_message(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'member_code' => 'MEM-NONEXIST-9999',
            'pin' => '849201',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Kode member atau PIN salah.',
                'data' => null,
            ]);
    }

    public function test_login_lockout_per_member_code_and_ip(): void
    {
        $member = Member::create([
            'name' => 'Jane Doe',
            'instagram' => 'janedoe',
            'member_code' => 'MEM-LOGIN-0001',
            'age' => 24,
            'status' => 'aktif',
        ]);

        $member->forceFill([
            'password' => '849201',
        ])->save();

        // 5 kali gagal berturut-turut
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', [
                'member_code' => 'MEM-LOGIN-0001',
                'pin' => '11111' . $i,
            ])->assertStatus(401);
        }

        // Percobaan ke-6 harus ditolak 429
        $response = $this->postJson('/api/v1/auth/login', [
            'member_code' => 'MEM-LOGIN-0001',
            'pin' => '849201',
        ]);

        $response->assertStatus(429);
    }

    public function test_login_global_lockout_per_member_code(): void
    {
        $memberCode = 'MEM-LOGIN-0001';
        $globalKey = 'lockout:login:global:' . $memberCode;

        // Simulasikan 20 kegagalan global
        for ($i = 0; $i < 20; $i++) {
            RateLimiter::hit($globalKey, 15 * 60);
        }

        $response = $this->postJson('/api/v1/auth/login', [
            'member_code' => $memberCode,
            'pin' => '849201',
        ]);

        $response->assertStatus(429);
    }

    public function test_logout_revokes_current_token(): void
    {
        $member = Member::create([
            'name' => 'Jane Doe',
            'instagram' => 'janedoe',
            'member_code' => 'MEM-LOGIN-0001',
            'age' => 24,
            'status' => 'aktif',
        ]);

        $token = $member->createToken('test-device', ['member'])->plainTextToken;

        // Logout
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Logout berhasil. Sesi telah diakhiri.',
                'data' => null,
            ]);

        // Reset in-memory guard cache di test runner agar Sanctum membaca DB
        $this->app['auth']->forgetGuards();

        // Akses endpoint setelah logout harus 401
        $meResponse = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/me');

        $meResponse->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated. Silakan login terlebih dahulu.',
                'data' => null,
            ]);
    }

    public function test_staff_user_token_is_rejected_by_member_middleware(): void
    {
        // Buat User kasir/admin
        $staffUser = User::create([
            'name' => 'Kasir Gym',
            'email' => 'kasir@gym.com',
            'password' => 'secret123',
            'role' => 'kasir',
            'phone_number' => '081234567890',
        ]);

        $tokenId = DB::table('personal_access_tokens')->insertGetId([
            'tokenable_type' => User::class,
            'tokenable_id' => $staffUser->id,
            'name' => 'staff-token',
            'token' => hash('sha256', 'staffsecret123'),
            'abilities' => json_encode(['admin']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Akses /api/v1/me dengan token staf
        $response = $this->withHeader('Authorization', 'Bearer ' . $tokenId . '|staffsecret123')
            ->getJson('/api/v1/me');

        // Middleware member.auth harus menolak karena tokenable bukan instance Member
        $this->assertContains($response->status(), [401, 403]);
    }
}
