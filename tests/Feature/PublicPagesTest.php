<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_returns_a_successful_response(): void
    {
        $this->get('/about')->assertStatus(200)->assertSee('About HackNews');
    }

    public function test_contact_page_returns_a_successful_response(): void
    {
        $this->get('/contact')->assertStatus(200)->assertSee('Contact HackNews');
    }

    public function test_privacy_page_returns_a_successful_response(): void
    {
        $this->get('/privacy')->assertStatus(200)->assertSee('Privacy Policy');
    }
}
