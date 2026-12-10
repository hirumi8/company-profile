<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Equipment;
use Database\Seeders\ArticleSeeder;
use Database\Seeders\CompanyProfileSeeder;
use Database\Seeders\EquipmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBackendTest extends TestCase
{
    use RefreshDatabase;

    private AdminUser $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed([
            ArticleSeeder::class,
            EquipmentSeeder::class,
            CompanyProfileSeeder::class,
        ]);
        $this->admin = AdminUser::create([
            'name' => 'Administrator',
            'email' => 'admin@example.test',
            'password' => Hash::make('password-admin-123'),
        ]);
    }

    public function test_admin_uses_a_manual_session_login_and_protects_the_dashboard(): void
    {
        $this->assertTrue(Schema::hasTable('sessions'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Ivan Hilmi Hersony')
            ->assertSee('251011701273');

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => $this->admin->email,
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->post(route('admin.login.store'), [
            'email' => $this->admin->email,
            'password' => 'password-admin-123',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_user_id', $this->admin->id);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Ivan Hilmi Hersony')
            ->assertSee('251011701273');
        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing('admin_user_id');
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_articles_support_validated_crud_public_display_and_image_uploads(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.articles.store'), [
            'title' => 'Kegiatan Lapangan',
            'category' => 'Berita',
            'published_at' => '2026-12-01',
            'excerpt' => 'Ringkasan kegiatan terbaru.',
            'content' => 'Isi lengkap kegiatan lapangan.',
            'image' => UploadedFile::fake()->image('kegiatan.jpg'),
            'source' => '',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Kegiatan Lapangan')->firstOrFail();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'slug' => 'kegiatan-lapangan']);
        Storage::disk('public')->assertExists($article->image);
        $this->get(route('company.article', $article->slug))
            ->assertOk()
            ->assertSee('Isi lengkap kegiatan lapangan.');

        $imagePath = $article->image;
        $this->put(route('admin.articles.update', $article), [
            'title' => 'Kegiatan Lapangan Diperbarui',
            'category' => 'Kegiatan',
            'published_at' => '2026-12-02',
            'excerpt' => 'Ringkasan yang diperbarui.',
            'content' => 'Isi yang diperbarui.',
            'source' => '',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));
        $article->refresh();
        $this->assertSame($imagePath, $article->image);
        Storage::disk('public')->assertExists($imagePath);

        $this->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_equipment_crud_and_pdf_report_are_available_to_admins(): void
    {
        $this->actingAsAdmin();
        $fields = [
            'name' => 'Excavator Uji',
            'category' => 'Excavator',
            'brand' => 'Contoh',
            'type' => 'EX-1',
            'power' => '120 HP',
            'payload' => '1 m3',
            'units' => '2',
            'image' => UploadedFile::fake()->image('excavator.png'),
            'source' => '',
        ];

        $this->post(route('admin.equipment.store'), $fields)
            ->assertRedirect(route('admin.equipment.index'));
        $equipment = Equipment::where('name', 'Excavator Uji')->firstOrFail();
        Storage::disk('public')->assertExists($equipment->image);
        $this->get(route('company.equipment').'?page=6')
            ->assertOk()
            ->assertSee('Excavator Uji')
            ->assertSee($equipment->image_url, false);

        $report = $this->get(route('admin.equipment.report'));
        $report->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'attachment; filename=laporan-armada.pdf');
        $this->assertStringStartsWith('%PDF', $report->getContent());

        $this->put(route('admin.equipment.update', $equipment), array_merge($fields, [
            'name' => 'Excavator Uji Diperbarui',
            'image' => null,
        ]))->assertRedirect(route('admin.equipment.index'));
        $equipment->refresh();
        $this->assertSame('Excavator Uji Diperbarui', $equipment->name);

        $this->delete(route('admin.equipment.destroy', $equipment))
            ->assertRedirect(route('admin.equipment.index'));
        $this->assertDatabaseMissing('equipment', ['id' => $equipment->id]);
    }

    public function test_profile_updates_are_validated_and_reflected_on_public_pages(): void
    {
        $this->actingAsAdmin();
        $profile = CompanyProfile::firstOrFail();

        $this->put(route('admin.profile.update'), [
            'company_name' => 'PT Arkato Uji',
            'tagline' => 'Profil yang diperbarui.',
            'description' => 'Deskripsi publik terbaru.',
            'history' => 'Sejarah perusahaan yang diperbarui.',
            'founded_at' => '1991-10-01',
            'address' => 'Jl. Uji No. 1, Jakarta',
            'email' => 'kontak@example.test',
            'phone' => '+62 21 123456',
        ])->assertRedirect(route('admin.profile.edit'));

        $this->assertDatabaseHas('company_profiles', [
            'id' => $profile->id,
            'company_name' => 'PT Arkato Uji',
        ]);
        $this->get(route('company.profile'))->assertOk()->assertSee('Profil yang diperbarui.');
        $this->get(route('company.contact'))
            ->assertOk()
            ->assertSee('kontak@example.test')
            ->assertSee('Jl. Uji No. 1, Jakarta');
    }

    public function test_article_form_rejects_missing_required_fields(): void
    {
        $this->actingAsAdmin()
            ->post(route('admin.articles.store'), [])
            ->assertSessionHasErrors(['title', 'category', 'published_at', 'excerpt', 'content', 'image']);
    }

    private function actingAsAdmin(): static
    {
        return $this->withSession(['admin_user_id' => $this->admin->id]);
    }
}
