<?php

namespace Tests\Feature;

use App\Models\MobileApp;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class MobileAppTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate(Permissions::MANAGE_WEBSITE);
    }

    public function test_apps_redirects_to_arabic_route(): void
    {
        $this->get('/apps')->assertRedirect('/ar/apps');
    }

    public function test_public_apps_page_lists_active_apps(): void
    {
        $activeApp = MobileApp::factory()->withWebsiteLink()->create([
            'name' => ['ar' => 'تطبيق', 'en' => 'App'],
            'title' => ['ar' => 'عنوان', 'en' => 'Title'],
            'is_active' => true,
        ]);

        MobileApp::factory()->withWebsiteLink()->create(['is_active' => false]);

        $response = $this->get('/ar/apps');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Public/Apps')
            ->has('apps', 1)
            ->where('apps.0.id', $activeApp->id)
            ->where('apps.0.name', 'تطبيق')
        );
    }

    public function test_admin_can_create_mobile_app(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'two_factor_secret' => encrypt(Str::random(32)),
            'two_factor_recovery_codes' => encrypt(json_encode(['code-1', 'code-2'])),
            'two_factor_confirmed_at' => now(),
        ]);
        $user->givePermissionTo(Permissions::MANAGE_WEBSITE);

        $response = $this->actingAs($user)->post(route('admin.apps.store'), [
            'name' => ['ar' => 'تطبيق الوزارة', 'en' => 'Ministry App'],
            'title' => ['ar' => 'خدمات الموظفين', 'en' => 'Employee Services'],
            'website_url' => 'https://example.com/app',
            'app_store_url' => 'https://apps.apple.com/app/example',
            'play_store_url' => 'https://play.google.com/store/apps/details?id=example',
            'sort_order' => 1,
            'is_active' => true,
            'icon' => UploadedFile::fake()->image('icon.png', 128, 128),
        ]);

        $response->assertRedirect(route('admin.apps.index'));

        $this->assertDatabaseHas('mobile_apps', [
            'website_url' => 'https://example.com/app',
            'sort_order' => 1,
            'is_active' => 1,
        ]);
    }
}
