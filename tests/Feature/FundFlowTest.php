<?php

namespace Tests\Feature;

use App\Mail\BalanceChangedMail;
use App\Mail\CustomFundMail;
use App\Mail\WelcomeMail;
use App\Models\Admin;
use App\Models\EmailTemplate;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FundFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Cresthaven');
    }

    public function test_user_can_register_and_view_dashboard(): void
    {
        Mail::fake();

        $this->post('/register', [
            'name' => 'Test Member',
            'email' => 'member@example.com',
            'phone' => '+15551234567',
            'date_of_birth' => '1990-05-15',
            'country' => 'United States',
            'account_type' => 'savings',
            'locale' => 'en',
            'currency' => 'USD',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'member@example.com')->firstOrFail();
        $this->assertSame(0.0, (float) $user->balance);
        $this->assertSame('active', $user->status);
        $this->assertSame('savings', $user->account_type);
        $this->assertSame('United States', $user->country);
        $this->assertSame('1990-05-15', $user->date_of_birth?->toDateString());
        $this->assertSame('en', $user->locale);
        $this->assertSame('USD', $user->currency);

        $this->get('/dashboard')->assertOk()->assertSee('Test Member')->assertSee('Smart Saver');

        Mail::assertSent(WelcomeMail::class, fn ($mail) => $mail->hasTo('member@example.com'));
    }

    public function test_registration_requires_account_details(): void
    {
        $this->post('/register', [
            'name' => 'Test Member',
            'email' => 'member2@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors(['date_of_birth', 'country', 'account_type']);
    }

    public function test_registration_rejects_underage_applicants(): void
    {
        $this->post('/register', [
            'name' => 'Young Member',
            'email' => 'young@example.com',
            'date_of_birth' => now()->subYears(10)->toDateString(),
            'country' => 'United States',
            'account_type' => 'savings',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('date_of_birth');
    }

    public function test_registration_rejects_unknown_account_type(): void
    {
        $this->post('/register', [
            'name' => 'Test Member',
            'email' => 'member3@example.com',
            'date_of_birth' => '1990-05-15',
            'country' => 'United States',
            'account_type' => 'crypto_wallet',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('account_type');
    }

    public function test_user_can_submit_deposit_request(): void
    {
        $user = User::factory()->create(['balance' => 100]);

        $this->actingAs($user)->post('/transactions', [
            'type' => 'deposit',
            'amount' => 250,
            'payment_method' => 'bank_transfer',
            'note' => 'Cash deposit',
        ])->assertRedirect(route('transactions.index'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $user->id,
            'type' => 'deposit',
            'amount' => 250,
            'status' => 'pending',
        ]);

        $this->assertSame(100.0, (float) $user->fresh()->balance);
    }

    public function test_user_cannot_request_withdrawal_above_balance(): void
    {
        $user = User::factory()->create(['balance' => 50]);

        $this->actingAs($user)->post('/transactions', [
            'type' => 'withdrawal',
            'amount' => 500,
            'payment_method' => 'bank_transfer',
        ])->assertSessionHasErrors('amount');
    }

    public function test_admin_login_and_dashboard(): void
    {
        $admin = Admin::factory()->create();

        $this->get('/admin')->assertRedirect(route('admin.login'));

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Fund Overview');
    }

    public function test_admin_adjust_balance_sends_email(): void
    {
        Mail::fake();

        $admin = Admin::factory()->create();
        $user = User::factory()->create(['balance' => 100, 'email' => 'member@example.com']);

        $this->actingAs($admin, 'admin')->post("/admin/users/{$user->id}/adjust-balance", [
            'type' => 'deposit',
            'amount' => 50,
            'note' => 'Monthly credit',
        ])->assertRedirect();

        $user->refresh();
        $this->assertSame(150.0, (float) $user->balance);

        $transaction = Transaction::where('user_id', $user->id)->latest()->firstOrFail();
        $this->assertSame('completed', $transaction->status);
        $this->assertSame(100.0, (float) $transaction->balance_before);
        $this->assertSame(150.0, (float) $transaction->balance_after);
        $this->assertSame($admin->id, $transaction->admin_id);

        Mail::assertSent(BalanceChangedMail::class, fn ($mail) => $mail->hasTo('member@example.com'));
    }

    public function test_admin_can_approve_pending_transaction(): void
    {
        Mail::fake();

        $admin = Admin::factory()->create();
        $user = User::factory()->create(['balance' => 200]);
        $transaction = Transaction::recordPending($user, 'withdrawal', '75.00', 'Need funds');

        $this->actingAs($admin, 'admin')->post("/admin/transactions/{$transaction->id}/approve")
            ->assertRedirect();

        $user->refresh();
        $this->assertSame(125.0, (float) $user->balance);
        $this->assertSame('completed', $transaction->fresh()->status);
        $this->assertSame(200.0, (float) $transaction->fresh()->balance_before);
        $this->assertSame(125.0, (float) $transaction->fresh()->balance_after);

        Mail::assertSent(BalanceChangedMail::class);
    }

    public function test_admin_can_reject_pending_transaction(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create(['balance' => 200]);
        $transaction = Transaction::recordPending($user, 'deposit', '75.00');

        $this->actingAs($admin, 'admin')->post("/admin/transactions/{$transaction->id}/reject")
            ->assertRedirect();

        $this->assertSame('rejected', $transaction->fresh()->status);
        $this->assertSame(200.0, (float) $user->fresh()->balance);
    }

    public function test_admin_can_send_custom_email_from_template(): void
    {
        Mail::fake();

        $admin = Admin::factory()->create();
        $user = User::factory()->create(['name' => 'Jane Doe', 'balance' => 999]);
        $template = EmailTemplate::create([
            'name' => 'Notice',
            'subject' => 'Hello {{name}}',
            'body' => 'Your balance is ${{balance}}.',
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'admin')->post('/admin/emails/send', [
            'email_template_id' => $template->id,
            'audience' => 'user',
            'user_id' => $user->id,
            'subject' => 'Hello {{name}}',
            'body' => 'Your balance is ${{balance}}.',
        ])->assertRedirect(route('admin.emails.logs'));

        Mail::assertSent(CustomFundMail::class, fn ($mail) => $mail->hasTo($user->email));

        $this->assertDatabaseHas('email_logs', [
            'user_id' => $user->id,
            'email_template_id' => $template->id,
            'subject' => 'Hello Jane Doe',
        ]);
    }

    public function test_admin_area_requires_admin_guard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertRedirect(route('admin.login'));
        $this->actingAs($user)->get('/admin/users')->assertRedirect(route('admin.login'));
    }

    public function test_member_area_requires_auth(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/transactions')->assertRedirect(route('login'));
    }

    public function test_suspended_user_cannot_login(): void
    {
        $user = User::factory()->create(['status' => 'suspended']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_toggle_user_status(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($admin, 'admin')->post("/admin/users/{$user->id}/toggle-status");
        $this->assertSame('suspended', $user->fresh()->status);

        $this->actingAs($admin, 'admin')->post("/admin/users/{$user->id}/toggle-status");
        $this->assertSame('active', $user->fresh()->status);
    }

    public function test_all_pages_render(): void
    {
        $admin = Admin::factory()->create();
        $user = User::factory()->create();
        $template = EmailTemplate::create([
            'name' => 'Test Template',
            'subject' => 'Hi {{name}}',
            'body' => 'Balance: ${{balance}}',
            'is_active' => true,
        ]);
        Transaction::recordCompleted($user, 'deposit', '100.00');
        Transaction::recordPending($user, 'withdrawal', '25.00');

        $guestPages = ['/', '/login', '/register', '/admin/login'];
        foreach ($guestPages as $page) {
            $this->get($page)->assertOk();
        }

        $memberPages = ['/dashboard', '/transactions', '/transactions/new'];
        foreach ($memberPages as $page) {
            $this->actingAs($user)->get($page)->assertOk();
        }

        $adminPages = [
            '/admin', '/admin/users', '/admin/users/create', "/admin/users/{$user->id}",
            "/admin/users/{$user->id}/edit", '/admin/transactions',
            '/admin/templates', '/admin/templates/create', "/admin/templates/{$template->id}/edit",
            '/admin/emails/compose', '/admin/emails/logs',
        ];
        foreach ($adminPages as $page) {
            $this->actingAs($admin, 'admin')->get($page)->assertOk();
        }
    }

    public function test_admin_can_create_user_with_opening_balance(): void
    {
        Mail::fake();

        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->post('/admin/users', [
            'name' => 'New Brother',
            'email' => 'newbrother@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'status' => 'active',
            'opening_balance' => 1000,
        ])->assertRedirect();

        $user = User::where('email', 'newbrother@example.com')->firstOrFail();
        $this->assertSame(1000.0, (float) $user->balance);

        Mail::assertSent(BalanceChangedMail::class, fn ($mail) => $mail->hasTo('newbrother@example.com'));
    }
}
