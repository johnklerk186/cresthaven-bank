<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render(): void
    {
        $pages = ['/about', '/privacy-policy', '/terms', '/contact', '/news'];

        foreach ($pages as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_news_articles_render(): void
    {
        $this->get('/news/fed-rate-decision-savings')
            ->assertOk()
            ->assertSee('Fed Rate Decision');

        $this->get('/news/does-not-exist')->assertNotFound();
    }

    public function test_contact_form_sends_email_to_admins(): void
    {
        Mail::fake();

        Admin::factory()->create(['email' => 'admin@example.com']);

        $this->post('/contact', [
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'subject' => 'Question about loans',
            'message' => 'I would like to know more about business loans.',
        ])->assertRedirect(route('contact'));

        Mail::assertSent(ContactMessageMail::class, fn ($mail) => $mail->hasTo('admin@example.com'));
    }

    public function test_contact_form_requires_fields(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_footer_links_resolve_to_real_pages(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['/privacy-policy', '/terms', '/contact', '/about', '/news'] as $path) {
            $response->assertSee(route($this->routeNameFor($path)), false);
        }
    }

    private function routeNameFor(string $path): string
    {
        return match ($path) {
            '/privacy-policy' => 'privacy',
            '/terms' => 'terms',
            '/contact' => 'contact',
            '/about' => 'about',
            '/news' => 'news.index',
            default => 'home',
        };
    }
}
