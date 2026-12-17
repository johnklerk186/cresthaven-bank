<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Transaction;
use App\Models\User;
use App\Support\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_switch_locale_and_currency(): void
    {
        $this->post('/preferences', [
            'locale' => 'pt_BR',
            'currency' => 'BRL',
        ])->assertRedirect();

        $this->assertSame('pt_BR', session('locale'));
        $this->assertSame('BRL', session('currency'));

        $this->get('/')->assertOk()->assertSee('Entrar');
    }

    public function test_spanish_locale_renders_translated_nav(): void
    {
        $this->withSession(['locale' => 'es', 'currency' => 'MXN'])
            ->get('/')
            ->assertOk()
            ->assertSee('Iniciar Sesión')
            ->assertSee('Abrir una Cuenta');
    }

    public function test_invalid_locale_falls_back_to_default(): void
    {
        $this->post('/preferences', [
            'locale' => 'fr',
            'currency' => 'USD',
        ])->assertSessionHasErrors('locale');

        $this->assertSame('en', App::getLocale());
    }

    public function test_member_preferences_persist_on_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/preferences', [
            'locale' => 'es',
            'currency' => 'EUR',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame('es', $user->locale);
        $this->assertSame('EUR', $user->currency);
    }

    public function test_currency_formatting_uses_locale_separators(): void
    {
        App::setLocale('pt_BR');
        $this->assertSame('R$ 5.000,00', money(1000, 'BRL'));

        App::setLocale('es');
        $this->assertSame('MX$ 17,000.00', money(1000, 'MXN'));

        App::setLocale('en');
        $this->assertSame('€ 920.00', money(1000, 'EUR'));
    }

    public function test_user_can_submit_pix_deposit_request(): void
    {
        $user = User::factory()->create(['balance' => 100]);

        $this->actingAs($user)->post('/transactions', [
            'type' => 'deposit',
            'amount' => 500,
            'payment_method' => 'pix',
            'note' => 'PIX transfer',
        ])->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'deposit',
            'payment_method' => 'pix',
            'status' => 'pending',
        ]);
    }

    public function test_payment_method_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/transactions', [
            'type' => 'deposit',
            'amount' => 100,
        ])->assertSessionHasErrors('payment_method');
    }

    public function test_invalid_payment_method_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/transactions', [
            'type' => 'deposit',
            'amount' => 100,
            'payment_method' => 'crypto',
        ])->assertSessionHasErrors('payment_method');
    }

    public function test_display_currency_amount_is_converted_to_usd_ledger(): void
    {
        $user = User::factory()->create(['balance' => 1000, 'currency' => 'BRL']);

        // 500 BRL at rate 5.0 = 100 USD stored in the ledger
        $this->actingAs($user)->post('/transactions', [
            'type' => 'deposit',
            'amount' => 500,
            'payment_method' => 'pix',
        ])->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'amount' => 100,
            'payment_method' => 'pix',
        ]);
    }

    public function test_admin_balance_adjustment_records_payment_method(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create(['balance' => 100]);

        $this->actingAs($admin, 'admin')->post("/admin/users/{$user->id}/adjust-balance", [
            'type' => 'deposit',
            'amount' => 50,
            'payment_method' => 'pix',
        ])->assertRedirect();

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'payment_method' => 'pix',
            'status' => 'completed',
        ]);
    }

    public function test_admin_transactions_page_shows_payment_method(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create();
        Transaction::recordCompleted($user, 'deposit', '10.00', paymentMethod: 'pix');

        $this->actingAs($admin, 'admin')
            ->get('/admin/transactions')
            ->assertOk()
            ->assertSee('PIX');
    }

    public function test_member_transactions_page_shows_pix_badge(): void
    {
        $user = User::factory()->create();
        Transaction::recordPending($user, 'deposit', '10.00', paymentMethod: 'pix');

        $this->actingAs($user)
            ->get('/transactions')
            ->assertOk()
            ->assertSee('PIX');
    }

    public function test_currency_helper_falls_back_for_unknown_code(): void
    {
        $this->assertFalse(Currency::isSupported('XXX'));
        $this->assertSame('USD', Currency::current());
        $this->assertSame('$ 1,000.00', money(1000, 'USD'));
    }

    public function test_geo_lookup_sets_locale_and_currency_from_country(): void
    {
        config(['services.geo.enabled' => true]);
        Http::preventStrayRequests();
        Http::fake([
            'ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'BR'], 200),
        ]);

        $this->get('/')->assertOk();

        $this->assertSame('pt_BR', session('locale'));
        $this->assertSame('BRL', session('currency'));
    }

    public function test_geo_lookup_uses_cloudflare_country_header(): void
    {
        config(['services.geo.enabled' => true]);
        Http::preventStrayRequests();

        $this->withHeader('CF-IPCountry', 'MX')->get('/')->assertOk();

        $this->assertSame('es', session('locale'));
        $this->assertSame('MXN', session('currency'));
    }

    public function test_geo_lookup_does_not_override_manual_choice(): void
    {
        config(['services.geo.enabled' => true]);
        Http::preventStrayRequests();

        $this->withSession(['locale' => 'en', 'currency' => 'USD'])
            ->get('/')
            ->assertOk();

        $this->assertSame('en', session('locale'));
        $this->assertSame('USD', session('currency'));
    }

    public function test_geo_lookup_ignores_unsupported_country(): void
    {
        config(['services.geo.enabled' => true]);
        Http::fake([
            'ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'JP'], 200),
        ]);

        $this->get('/')->assertOk();

        $this->assertNull(session('locale'));
        $this->assertNull(session('currency'));
    }

    public function test_geo_lookup_runs_only_once_per_session(): void
    {
        config(['services.geo.enabled' => true]);
        Http::fake([
            'ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'DE'], 200),
        ]);

        $this->get('/')->assertOk();
        $this->get('/about')->assertOk();

        Http::assertSentCount(1);
        $this->assertSame('EUR', session('currency'));
    }
}
