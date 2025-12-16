<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Election;
use App\Models\Candidate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $siswaRole = Role::where('name', 'siswa')->first();
        $panitiaRole = Role::where('name', 'panitia')->first();

        // Create Panitia
        User::create([
            'name' => 'Panitia Pemilu',
            'email' => 'panitia@osis.sch.id',
            'password' => Hash::make('password'),
            'role_id' => $panitiaRole->id,
        ]);

        // Create Sample Students
        for ($i = 1; $i <= 50; $i++) {
            User::create([
                'name' => "Siswa $i",
                'email' => "siswa$i@osis.sch.id",
                'password' => Hash::make('password'),
                'role_id' => $siswaRole->id,
                'nis' => str_pad($i, 5, '0', STR_PAD_LEFT),
                'kelas' => ['X-1', 'X-2', 'XI-1', 'XI-2', 'XII-1', 'XII-2'][array_rand(['X-1', 'X-2', 'XI-1', 'XI-2', 'XII-1', 'XII-2'])],
            ]);
        }

        // Create Election
        $election = Election::create([
            'title' => 'Pemilihan Ketua OSIS 2024/2025',
            'description' => 'Pemilihan Ketua dan Wakil Ketua OSIS periode 2024/2025',
            'start_date' => now(),
            'end_date' => now()->addDays(7),
            'status' => 'active',
            'is_locked' => false,
        ]);

        // Create Candidates
        $candidates = [
            [
                'nomor_urut' => 1,
                'nama_ketua' => 'Ahmad Rizki',
                'nama_wakil' => 'Siti Nurhaliza',
                'kelas_ketua' => 'XI-1',
                'kelas_wakil' => 'XI-2',
                'visi' => 'Mewujudkan OSIS yang inovatif, kreatif, dan berprestasi untuk kemajuan sekolah.',
                'misi' => '1. Meningkatkan kualitas kegiatan ekstrakurikuler\n2. Membangun komunikasi yang baik antar siswa\n3. Mengadakan event-event yang bermanfaat',
                'is_active' => true,
            ],
            [
                'nomor_urut' => 2,
                'nama_ketua' => 'Budi Santoso',
                'nama_wakil' => 'Dewi Lestari',
                'kelas_ketua' => 'XI-3',
                'kelas_wakil' => 'XI-1',
                'visi' => 'Membangun OSIS yang solid, kompak, dan peduli terhadap lingkungan sekolah.',
                'misi' => '1. Meningkatkan kepedulian terhadap lingkungan\n2. Mengoptimalkan fasilitas sekolah\n3. Membangun kebersamaan antar angkatan',
                'is_active' => true,
            ],
            [
                'nomor_urut' => 3,
                'nama_ketua' => 'Citra Ayu',
                'nama_wakil' => 'Dimas Pratama',
                'kelas_ketua' => 'XI-2',
                'kelas_wakil' => 'XI-3',
                'visi' => 'Menciptakan OSIS yang transparan, akuntabel, dan berorientasi pada prestasi.',
                'misi' => '1. Transparansi dalam setiap kegiatan OSIS\n2. Meningkatkan prestasi akademik dan non-akademik\n3. Mengadakan program mentoring untuk adik kelas',
                'is_active' => true,
            ],
        ];

        foreach ($candidates as $candidate) {
            Candidate::create(array_merge($candidate, ['election_id' => $election->id]));
        }
    }
}
