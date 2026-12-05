<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_perusahaan_memuat_data_arkato(): void
    {
        foreach (['/profil' => '1 Oktober 1991', '/keselamatan' => 'Safety Record 2011', '/kabar' => 'Arkato Green Operator Program', '/kontak' => 'uniteda@arkato.com'] as $path => $content) {
            $this->get($path)->assertOk()->assertSee($content);
        }
    }

    public function test_footer_menampilkan_identitas_mahasiswa(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ivan Hilmi Hersony')
            ->assertSee('251011701273')
            ->assertDontSee('Pertemuan 6');
    }

    public function test_katalog_dapat_dicari_difilter_dan_dipaginasi(): void
    {
        $this->get('/armada')->assertOk()->assertViewHas('equipment', fn ($items) => $items->total() === 62 && $items->count() === 12);
        $this->get('/armada?q=volvo&kategori=Excavator')->assertOk()
            ->assertSee('VOLVO EC210D')
            ->assertViewHas('equipment', fn ($items) => $items->total() > 0 && collect($items->items())->every(fn ($item) => $item['category'] === 'Excavator' && str_contains(strtolower($item['name']), 'volvo')));
        $this->get('/armada?page=2')->assertOk()->assertViewHas('equipment', fn ($items) => $items->currentPage() === 2 && $items->count() === 12);
        $this->get('/armada?q=alat-tidak-ada')->assertOk()->assertSee('Alat belum ditemukan');
    }

    public function test_pencarian_menolak_array_dan_teks_terlalu_panjang(): void
    {
        $this->getJson('/armada?q[]=volvo')->assertUnprocessable()->assertJsonValidationErrors('q');
        $this->getJson('/armada?q='.str_repeat('x', 81))->assertUnprocessable()->assertJsonValidationErrors('q');
        $this->get('/armada?q='.urlencode('<script>alert(1)</script>'))->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_data_memiliki_sumber_dan_seluruh_gambar_tersedia(): void
    {
        foreach (['equipment', 'articles', 'clients', 'gallery', 'health', 'branches'] as $group) {
            foreach (config('arkato.'.$group) as $item) {
                $this->assertFileExists(public_path('image/'.$item['image']));
                if (isset($item['source'])) {
                    $this->assertStringStartsWith('https://arkato.com/', $item['source']);
                }
            }
        }
        foreach (config('arkato.project_gallery') as $photos) {
            foreach ($photos as $photo) {
                $this->assertFileExists(public_path('image/'.$photo));
            }
        }
        $this->assertCount(18, config('arkato.articles'));
        $this->assertCount(5, config('arkato.branches'));
    }
}
