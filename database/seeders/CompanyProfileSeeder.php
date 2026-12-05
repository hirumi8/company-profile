<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        if (CompanyProfile::query()->exists()) {
            return;
        }

        CompanyProfile::create([
            'company_name' => 'PT Uniteda Arkato',
            'tagline' => 'Berawal dari pengalaman lapangan.',
            'description' => 'Uniteda Arkato berdiri pada 1 Oktober 1991, dengan layanan alat berat dan pengelolaan armada untuk berbagai sektor di Indonesia.',
            'history' => 'PT Uniteda Arkato didirikan pada tahun 1991 dan tumbuh dari pengalaman lapangan di sektor alat berat, infrastruktur, pertambangan, dan energi.',
            'founded_at' => '1991-10-01',
            'address' => 'Jl. Pinang Ranti II No. 44, Jakarta Timur 13560, Indonesia',
            'email' => 'uniteda@arkato.com',
            'phone' => '+62 21 809 8049',
        ]);
    }
}
