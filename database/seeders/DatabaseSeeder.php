<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ArticleSeeder::class,
            EquipmentSeeder::class,
            CompanyProfileSeeder::class,
        ]);

        $projects = [
            [
                'nama_project' => 'Jalan Tol Solo',
                'deskripsi' => 'Proyek pembangunan jalan tol di Solo, Jawa Tengah, yang tercatat dalam portofolio Uniteda Arkato pada tahun 2014. Proyek ini mencantumkan PT Thiess Contractors Indonesia sebagai mitra. Lingkup pekerjaan pada sumber dikategorikan sebagai Construction Toll Road.',
                'kategori' => 'Infrastruktur',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Arsip 2014',
                'image' => 'solo.webp',
            ],
            [
                'nama_project' => 'Jalan Tol Cisumdawu',
                'deskripsi' => 'Proyek konstruksi jalan tol Cisumdawu di Sumedang, Jawa Barat. Portofolio Uniteda Arkato mencatat pekerjaan ini pada tahun 2013 bersama PT Shanghai Construction Group. Proyek ini termasuk dalam kategori pembangunan jalan tol.',
                'kategori' => 'Infrastruktur',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Arsip 2013',
                'image' => 'cisumdawu.webp',
            ],
            [
                'nama_project' => 'Tambang Emas Banyuwangi',
                'deskripsi' => 'Proyek pertambangan emas di Banyuwangi bersama PT Bumi Suksesindo. Situs Uniteda Arkato mencantumkan periode mulai 2015 dengan keterangan "until now". Keterangan tersebut mengikuti arsip pada situs sumber dan bukan konfirmasi status operasional terkini.',
                'kategori' => 'Pertambangan',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Berlangsung di sumber',
                'image' => 'banyuwangi.webp',
            ],
            [
                'nama_project' => 'Bendungan Karian',
                'deskripsi' => 'Karian Multipurpose Dam merupakan proyek bendungan di Rangkasbitung, Lebak, Banten. Pekerjaan yang dicatat meliputi penggalian tanah, terowongan, dan pelimpah. Periode proyek pada sumber adalah 2015–2017, dengan mitra JO DWW (Daelim, Wika, dan Waskita).',
                'kategori' => 'Infrastruktur',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Arsip 2015–2017',
                'image' => 'karian.webp',
            ],
            [
                'nama_project' => 'Geotermal Rantau Dedap',
                'deskripsi' => 'Proyek energi panas bumi di Rantau Dedap, Desa Segamit, Sumatera Selatan. Uniteda Arkato mencatat proyek ini pada periode 2012–2014 bersama PT Leighton Contractors Indonesia. Kategori pekerjaan pada sumber adalah Geothermal Energy.',
                'kategori' => 'Energi',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Arsip 2012–2014',
                'image' => 'rantau-dedap.webp',
            ],
            [
                'nama_project' => 'Tambang Emas Martabe',
                'deskripsi' => 'Proyek pertambangan emas di Martabe, Batang Toru, Sumatera Utara, bersama PT Leighton Contractors Indonesia. Situs sumber mencantumkan periode mulai 2011 dengan keterangan "until now". Status operasional saat ini tidak diverifikasi oleh portofolio ini.',
                'kategori' => 'Pertambangan',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Berlangsung di sumber',
                'image' => 'martabe.webp',
            ],
            [
                'nama_project' => 'Minyak dan Gas Tiaka',
                'deskripsi' => 'Proyek minyak dan gas di Tiaka, Sulawesi Tengah. Mitra yang tercantum adalah JOB Pertamina–Medco E&P Tomori Sulawesi. Sumber mencatat periode mulai 2010 dengan keterangan "until now"; keterangan ini merupakan data situs sumber, bukan pembaruan status terkini.',
                'kategori' => 'Minyak & Gas',
                'teknologi' => 'Tidak dirinci pada sumber',
                'status' => 'Berlangsung di sumber',
                'image' => 'tiaka.webp',
            ],
        ];

        $examples = [
            'Sistem Kasir Toko' => 'kasir.svg',
            'Perpustakaan Digital' => 'perpustakaan.svg',
            'Manajemen Laundry' => 'laundry.svg',
            'Website Toko Online' => 'toko.svg',
            'Sistem Absensi Mahasiswa' => 'absensi.svg',
            'Reservasi Lapangan' => 'reservasi.svg',
            'Inventaris Laboratorium' => 'inventaris.svg',
            'Website Profil UMKM' => 'profil.svg',
        ];

        DB::transaction(function () use ($projects, $examples) {
            foreach ($examples as $name => $image) {
                Project::where('nama_project', $name)->where('image', $image)->delete();
            }

            foreach ($projects as $project) {
                Project::updateOrCreate(['nama_project' => $project['nama_project']], $project);
            }
        });
    }
}
