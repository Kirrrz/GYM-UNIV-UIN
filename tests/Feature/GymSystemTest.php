<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GymSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_dark_luxury_default(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('data-theme="dark"', false);
        $response->assertSee('SMH');
    }

    public function test_public_member_registration_calculates_duration_price_and_protects_access(): void
    {
        $response = $this->post(route('public.members.store'), [
            'name' => 'Budi Santoso',
            'nim' => '221239999',
            'status' => 'mahasiswa',
            'phone' => '081234567890',
            'email' => 'budi@example.com',
            'gender' => 'Laki-laki',
            'birth_date' => '2003-01-15',
            'address' => 'Serang, Banten',
            'package' => 'bulanan',
            'registration_type' => 'baru',
            'duration' => '3 bulan',
            'payment_method' => 'QRIS',
        ]);

        $response->assertSessionHasNoErrors();

        $member = Member::where('nim', '221239999')->firstOrFail();

        $this->assertSame(170000, (int) $member->price);
        $this->assertFalse($member->is_active);
        $this->assertNotNull($member->expires_at);

        $response->assertRedirect(route('public.payment', $member));

        // Same session can view payment and receipt
        $this->get(route('public.payment', $member))->assertStatus(200);
        $this->get(route('public.receipt', $member))->assertStatus(200);

        // Another user/guest without session access is forbidden
        $otherUser = User::create([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $this->flushSession();
        $this->actingAs($otherUser)
            ->get(route('public.payment', $member))
            ->assertStatus(403);
    }

    public function test_payment_proof_upload_and_admin_verification_flow(): void
    {
        Storage::fake('public');

        $member = Member::create([
            'member_code' => 'GYM-TEST01',
            'name' => 'Siti Aminah',
            'nim' => '221238888',
            'status' => 'mahasiswa',
            'package' => 'bulanan',
            'registration_type' => 'baru',
            'duration' => '1 bulan',
            'payment_method' => 'QRIS',
            'payment_status' => 'Menunggu Verifikasi',
            'price' => 70000,
            'joined_at' => now()->toDateString(),
            'is_active' => false,
        ]);

        $admin = User::create([
            'name' => 'Admin Gym',
            'email' => 'admin@gym.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file = UploadedFile::fake()->createWithContent('bukti.png', $tinyPng);

        $this->withSession(['accessible_member_ids' => [$member->id]])
            ->post(route('public.payment.proof', $member), [
                'proof_file' => $file,
            ])
            ->assertSessionHas('success');

        $member->refresh();
        $this->assertStringStartsWith('payment-proofs/', $member->payment_proof);
        Storage::disk('public')->assertExists($member->payment_proof);

        $this->actingAs($admin)
            ->patch(route('members.verify', $member), [
                'decision' => 'approve',
                'admin_note' => 'Valid',
            ])
            ->assertSessionHas('success');

        $member->refresh();
        $this->assertTrue($member->is_active);
        $this->assertSame('Lunas', $member->payment_status);
    }

    public function test_public_story_submission_creates_unpublished_story(): void
    {
        $response = $this->post(route('public.stories.store'), [
            'student_name' => 'Dewi Lestari',
            'nim' => '221237777',
            'title' => 'Mulai Konsisten',
            'quote' => 'Latihan 3x seminggu bikin lebih bugar.',
        ]);

        $response->assertRedirect('/#story');
        $this->assertDatabaseHas('gym_stories', [
            'student_name' => 'Dewi Lestari',
            'title' => 'Mulai Konsisten',
            'is_published' => false,
        ]);
    }

    public function test_forgot_password_does_not_redirect_with_token_in_url(): void
    {
        User::create([
            'name' => 'Test User',
            'email' => 'user@gym.test',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $response = $this->post(route('password.email'), [
            'email' => 'user@gym.test',
        ]);

        $response->assertRedirect();
        $this->assertStringNotContainsString('/reset-password/', $response->headers->get('Location'));
    }
}
