<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_enam_proyek_dan_pagination(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() == 6 && $projects->total() == 7;
            })
            ->assertSee('Jalan Tol Solo')
            ->assertDontSee('Minyak dan Gas Tiaka');

        $this->get('/?page=2')
            ->assertOk()
            ->assertViewHas('projects', function ($projects) {
                return $projects->count() == 1 && $projects->currentPage() == 2;
            })
            ->assertSee('Minyak dan Gas Tiaka')
            ->assertDontSee('Jalan Tol Solo');
    }

    public function test_detail_menampilkan_seluruh_informasi_proyek(): void
    {
        $this->seed();
        $project = Project::first();

        $this->get('/project/'.$project->id)
            ->assertOk()
            ->assertSee($project->nama_project)
            ->assertSee($project->deskripsi)
            ->assertSee($project->kategori)
            ->assertSee($project->teknologi)
            ->assertSee($project->status)
            ->assertSee($project->image)
            ->assertSee($project->created_at->translatedFormat('d F Y, H:i'))
            ->assertSee('Kembali ke Beranda');
    }

    public function test_proyek_yang_tidak_ditemukan_menampilkan_404(): void
    {
        $this->get('/project/999')->assertNotFound();
        $this->get('/project/abc')->assertNotFound();
    }

    public function test_beranda_tetap_bisa_dibuka_saat_data_kosong(): void
    {
        $this->get('/')->assertOk()->assertSee('Belum ada proyek');
    }

    public function test_seeder_tidak_menggandakan_data(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('projects', 7);
    }

    public function test_seeder_mengganti_contoh_lama_dan_mempertahankan_proyek_lain(): void
    {
        $data = ['deskripsi' => 'Data pengguna', 'kategori' => 'Internal', 'teknologi' => 'PHP', 'status' => 'Selesai'];
        Project::create($data + ['nama_project' => 'Sistem Kasir Toko', 'image' => 'kasir.svg']);
        $custom = Project::create($data + ['nama_project' => 'Sistem Kasir Toko', 'image' => 'custom.svg']);

        $this->seed();

        $this->assertDatabaseCount('projects', 8);
        $this->assertDatabaseHas('projects', ['id' => $custom->id, 'image' => 'custom.svg']);
        $this->assertDatabaseMissing('projects', ['nama_project' => 'Sistem Kasir Toko', 'image' => 'kasir.svg']);
    }

    public function test_kartu_memuat_semua_atribut_wajib_dan_gambar_lokal(): void
    {
        $this->seed();
        $response = $this->get('/');

        foreach (Project::orderBy('id')->take(6)->get() as $project) {
            $response->assertSee($project->nama_project)
                ->assertSee(\Illuminate\Support\Str::limit($project->deskripsi, 120))
                ->assertSee($project->kategori)
                ->assertSee($project->teknologi)
                ->assertSee($project->status)
                ->assertSee(route('projects.show', $project->id));
            $this->assertFileExists(public_path('image/'.$project->image));
        }
    }

    public function test_blade_menampilkan_deskripsi_sebagai_teks(): void
    {
        $this->seed();
        $project = Project::first();
        $project->update(['deskripsi' => '<script>alert(1)</script>']);

        $this->get('/project/'.$project->id)
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
