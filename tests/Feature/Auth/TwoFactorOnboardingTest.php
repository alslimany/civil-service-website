<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TwoFactorOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_without_two_factor_is_redirected_to_two_factor_setup_from_dashboard(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/dashboard');

        $response->assertRedirect(route('two-factor.setup', absolute: false));
    }

    public function test_two_factor_setup_page_is_accessible_for_user_without_two_factor(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/2fa');

        $response->assertOk();
    }

    public function test_user_with_two_factor_is_redirected_away_from_two_factor_setup_page(): void
    {
        /** @var User $user */
        $user = User::factory()->create([
            'two_factor_secret' => encrypt(Str::random(32)),
            'two_factor_recovery_codes' => encrypt(json_encode(['code-1', 'code-2'])),
            'two_factor_confirmed_at' => now(),
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/2fa');

        $response->assertRedirect(route('dashboard', absolute: false));
    }
}
