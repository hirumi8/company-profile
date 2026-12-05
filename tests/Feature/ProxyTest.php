<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProxyTest extends TestCase
{
    use RefreshDatabase;

    public function test_proxy_lokal_menghasilkan_tautan_https(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('http://preview.test/profil')
            ->assertOk()
            ->assertSee('https://preview.test/armada', false);
    }

    public function test_header_proxy_dari_alamat_lain_tidak_dipercaya(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('http://preview.test/profil')
            ->assertOk()
            ->assertSee('http://preview.test/armada', false);
    }
}
