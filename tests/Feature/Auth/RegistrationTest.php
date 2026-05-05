<?php

namespace Tests\Feature\Auth;

use App\Models\College;
use App\Models\EnrollmentOtp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $college = College::query()->create(['name' => 'C1']);

        EnrollmentOtp::query()->create([
            'email' => 'test@cspc.edu.ph',
            'code_hash' => Hash::make('123456'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5),
            'verified_at' => now(),
        ]);

        $this->withSession(['enrollment_otp_verified_email' => 'test@cspc.edu.ph']);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'college_id' => $college->id,
            'email' => 'test@cspc.edu.ph',
            'student_id' => 'S123',
            'otp_code' => '123456',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login', absolute: false));
    }
}
