<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_view_admin_settings(): void
    {
        $this->get('/admin/settings')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_settings_page(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')
            ->get('/admin/settings')
            ->assertOk()
            ->assertSee('Support details')
            ->assertSee('PIX payment details')
            ->assertSee('Change password');
    }

    public function test_admin_can_update_support_settings(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->put('/admin/settings', [
            'support_phone' => '+44 20 7946 0958',
            'support_email' => 'help@example.com',
            'support_address' => '10 Downing Street, London',
            'support_hours' => 'Weekdays only',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('+44 20 7946 0958', Setting::get('support_phone'));
        $this->assertSame('help@example.com', Setting::get('support_email'));

        $this->get('/contact')->assertSee('+44 20 7946 0958')->assertSee('help@example.com');
        $this->get('/')->assertSee('10 Downing Street, London');
    }

    public function test_unset_support_details_are_hidden_from_the_site(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertDontSee('+1 (800) 555-0142')
            ->assertDontSee('1 Cresthaven Plaza')
            ->assertDontSee('Monday to Friday, 8:00 to 18:00');

        $this->get('/')->assertDontSee('+1 (800) 555-0142');
        $this->get('/terms')->assertOk()->assertSee('Reach our team through the Contact page.');
    }

    public function test_admin_can_update_pix_settings(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($admin, 'admin')->put('/admin/settings', [
            'pix_key' => 'newpix@example.com',
            'pix_holder_name' => 'New Holder Ltd',
        ])->assertRedirect(route('admin.settings.edit'));

        $this->actingAs($user)->get('/transactions/new')
            ->assertDontSee('newpix@example.com')
            ->assertDontSee('New Holder Ltd');
    }

    public function test_admin_can_change_password(): void
    {
        $admin = Admin::factory()->create(['password' => 'old-password-123']);

        $this->actingAs($admin, 'admin')->put('/admin/settings/password', [
            'current_password' => 'old-password-123',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ])->assertRedirect(route('admin.settings.edit'));

        auth('admin')->logout();

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'new-secure-password-456',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_password_change_requires_current_password(): void
    {
        $admin = Admin::factory()->create(['password' => 'old-password-123']);

        $this->actingAs($admin, 'admin')->put('/admin/settings/password', [
            'current_password' => 'wrong-password',
            'password' => 'new-secure-password-456',
            'password_confirmation' => 'new-secure-password-456',
        ])->assertSessionHasErrors('current_password');
    }
}
