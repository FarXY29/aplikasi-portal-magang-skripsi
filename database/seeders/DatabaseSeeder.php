<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Certificate;
use App\Models\DailyLog;
use App\Models\Instansi;
use App\Models\InternshipPosition;
use App\Models\Major;
use App\Models\MajorCategory;
use App\Models\School;
use App\Models\University;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $this->call([
            UniversityAndSchoolSeeder::class,
            RoleAndPermissionSeeder::class,
            MajorSeeder::class,
        ]);

        $univList = University::all();
        $schoolList = School::all();
        $majorList = Major::all();

        // 1. Buat Akun Super Admin (Admin Kota)
        User::updateOrCreate(
            ['email' => 'admin@banjarmasin.go.id'],
            [
                'name' => 'Super Admin Kota',
                'username' => 'superadmin',
                'password' => Hash::make('password'),
                'role' => 'admin_kota',
                'email_verified_at' => now(),
            ]
        );

        // List Nama Dinas Realistis
        $dinasList = [
            'Dinas Komunikasi, Informatika dan Statistik',
            'Dinas Pendidikan',
            'Dinas Kesehatan',
            'Dinas Pekerjaan Umum dan Penataan Ruang',
            'Dinas Perumahan Rakyat dan Kawasan Permukiman',
            'Dinas Sosial',
            'Dinas Kependudukan dan Pencatatan Sipil',
            'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu',
            'Dinas Koperasi, Usaha Mikro dan Tenaga Kerja',
            'Dinas Perdagangan dan Perindustrian',
            'Dinas Perhubungan',
            'Dinas Kebudayaan, Kepemudaan, Olahraga dan Pariwisata',
            'Badan Perencanaan Pembangunan Daerah, Penelitian dan Pengembangan',
            'Badan Keuangan Daerah',
            'Badan Kepegawaian Daerah, Pendidikan dan Pelatihan',
        ];

        $instansis = [];
        $pembimbings = [];
        $positions = [];

        // 2. Buat Instansi, Admin INSTANSI, Posisi Magang, dan Pembimbing
        foreach ($dinasList as $index => $namaDinas) {
            // Buat INSTANSI
            $instansi = Instansi::updateOrCreate(
                ['kode_unit_kerja' => 'INSTANSI-'.str_pad($index + 1, 3, '0', STR_PAD_LEFT)],
                [
                    'nama_dinas' => $namaDinas,
                    'alamat' => $faker->address,
                    'nama_pejabat' => $faker->name,
                    'nip_pejabat' => $faker->numerify('19########## 2 0##'),
                    'latitude' => $faker->latitude(-3.35, -3.25),
                    'longitude' => $faker->longitude(114.55, 114.65),
                ]
            );
            $instansis[] = $instansi;

            // Buat Admin INSTANSI
            User::updateOrCreate(
                ['email' => 'admin.instansi'.($index + 1).'@banjarmasin.go.id'],
                [
                    'name' => 'Admin '.explode(',', $namaDinas)[0],
                    'username' => 'admin_instansi_'.($index + 1),
                    'password' => Hash::make('password'),
                    'role' => 'admin_instansi',
                    'instansi_id' => $instansi->id,
                    'email_verified_at' => now(),
                ]
            );

            // Buat 2-3 Pembimbing Lapangan per INSTANSI
            $numPembimbing = rand(2, 3);
            for ($i = 0; $i < $numPembimbing; $i++) {
                $pembimbingLapangan = User::updateOrCreate(
                    ['email' => 'pembimbing.lapangan.'.$instansi->id.'_'.$i.'@banjarmasin.go.id'],
                    [
                        'name' => 'Pembimbing '.$faker->name,
                        'username' => 'pembimbing_lapangan_'.$instansi->id.'_'.$i,
                        'password' => Hash::make('password'),
                        'role' => 'pembimbing_lapangan',
                        'instansi_id' => $instansi->id,
                        'email_verified_at' => now(),
                    ]
                );
                $pembimbings[$instansi->id][] = $pembimbingLapangan;
            }

            // Buat 2-4 Posisi Magang per INSTANSI dengan kategori rumpun ilmu yang realistis
            $catMap = MajorCategory::pluck('id', 'code')->toArray();
            $positionDefinitions = [
                'Programmer / Web Developer' => [
                    'category_id' => $catMap['TIK'] ?? null,
                    'majors' => ['S1 Teknik Informatika / Sistem Informasi', 'Rekayasa Perangkat Lunak (SMK / S1)'],
                ],
                'Desain Grafis' => [
                    'category_id' => $catMap['TIK'] ?? null,
                    'majors' => ['Desain Komunikasi Visual (SMK / S1)', 'Multimedia & DKV (SMK)'],
                ],
                'Staf Administrasi' => [
                    'category_id' => $catMap['EKBIS'] ?? null,
                    'majors' => ['S1 Administrasi / Manajemen', 'Otomatisasi & Tata Kelola Perkantoran (SMK)'],
                ],
                'Analis Data' => [
                    'category_id' => $catMap['TIK'] ?? null,
                    'majors' => ['S1 Sistem Informasi / Informatika', 'Teknologi Informasi (S1)'],
                ],
                'Public Relations' => [
                    'category_id' => $catMap['HUMANIORA'] ?? null,
                    'majors' => ['Ilmu Komunikasi (S1)', 'Hubungan Masyarakat (PR) (D3 / S1)'],
                ],
                'Customer Service' => [
                    'category_id' => null,
                    'majors' => ['Semua Jurusan'],
                ],
                'Staff Legal & Kebijakan' => [
                    'category_id' => $catMap['HUKUM_AP'] ?? null,
                    'majors' => ['S1 Ilmu Hukum'],
                ],
            ];

            $availableTitles = array_keys($positionDefinitions);
            $numPositions = rand(2, 4);
            $selectedTitles = $faker->randomElements($availableTitles, $numPositions);

            foreach ($selectedTitles as $posisiStr) {
                $def = $positionDefinitions[$posisiStr];
                $reqMajor = $faker->randomElement($def['majors']);

                $position = InternshipPosition::updateOrCreate(
                    [
                        'instansi_id' => $instansi->id,
                        'judul_posisi' => $posisiStr,
                    ],
                    [
                        'required_major_category_id' => $def['category_id'],
                        'required_major' => $reqMajor,
                        'deskripsi' => $faker->paragraph,
                        'kuota' => rand(2, 5),
                        'status' => $faker->boolean(80) ? 'buka' : 'tutup',
                    ]
                );
                $positions[] = $position;
            }
        }

        // Buat Pembimbing Akademik / Sekolah (10 orang)
        $pembimbingSekolahList = [];
        for ($k = 1; $k <= 10; $k++) {
            $isUniv = $faker->boolean();
            $univ = $isUniv && $univList->isNotEmpty() ? $univList->random() : null;
            $school = ! $isUniv && $schoolList->isNotEmpty() ? $schoolList->random() : null;

            $pembimbingSekolahList[] = User::updateOrCreate(
                ['email' => 'pembimbing'.$k.'@kampus.ac.id'],
                [
                    'name' => 'Dosen/Guru '.$faker->name,
                    'username' => 'pembimbing_'.$k,
                    'password' => Hash::make('password'),
                    'role' => 'pembimbing',
                    'university_id' => $univ?->id,
                    'school_id' => $school?->id,
                    'asal_instansi' => $univ?->name ?? $school?->name ?? 'Kampus Merdeka',
                    'email_verified_at' => now(),
                ]
            );
        }

        // 3. Buat Akun Peserta & Lamaran
        $institusiList = ['Universitas Lambung Mangkurat', 'Politeknik Negeri Banjarmasin', 'Universitas Islam Kalimantan', 'SMKN 1 Banjarmasin', 'SMKN 2 Banjarmasin'];

        // Buat 60 Peserta
        for ($i = 1; $i <= 60; $i++) {
            $pembimbingSekolah = $faker->randomElement($pembimbingSekolahList);
            $univId = $pembimbingSekolah->university_id;
            $schoolId = $pembimbingSekolah->school_id;
            $asalName = $pembimbingSekolah->asal_instansi ?? $faker->randomElement($institusiList);

            $peserta = User::updateOrCreate(
                ['email' => 'peserta'.$i.'@gmail.com'],
                [
                    'name' => $faker->name,
                    'username' => 'peserta_'.$i,
                    'password' => Hash::make('password'),
                    'role' => 'peserta',
                    'university_id' => $univId,
                    'school_id' => $schoolId,
                    'asal_instansi' => $asalName,
                    'pembimbing_sekolah_id' => $pembimbingSekolah->id,
                    'nama_pembimbing_sekolah' => $pembimbingSekolah->name,
                    'phone' => $faker->phoneNumber,
                    'nik' => $faker->numerify('6371##########'),
                    'email_verified_at' => now(),
                ]
            );

            // Peserta melamar 1-2 posisi
            $numLamar = rand(1, 2);
            $lamarPosisi = $faker->randomElements($positions, $numLamar);

            $isAccepted = false;

            foreach ($lamarPosisi as $idx => $pos) {
                // Tentukan status lamaran secara acak
                $statusList = ['pending', 'ditolak', 'diterima', 'selesai', 'menunggu'];

                // Jika sudah ada yg diterima/selesai, lamaran lain otomatis ditolak atau pending
                if ($isAccepted) {
                    $status = $faker->randomElement(['pending', 'ditolak']);
                } else {
                    $status = $faker->randomElement($statusList);
                    if (in_array($status, ['diterima', 'selesai'])) {
                        $isAccepted = true;
                    }
                }

                $tanggalMulai = $faker->dateTimeBetween('-3 months', 'now');
                $tanggalSelesai = (clone $tanggalMulai)->modify('+3 months');

                // Ambil pembimbing dari INSTANSI tempat melamar jika diterima/selesai
                $pembimbing_lapanganId = null;
                if (in_array($status, ['diterima', 'selesai'])) {
                    $instansiPembimbings = $pembimbings[$pos->instansi_id];
                    $pembimbing_lapanganId = $instansiPembimbings[array_rand($instansiPembimbings)]->id;
                }

                $app = Application::updateOrCreate(
                    [
                        'user_id' => $peserta->id,
                        'internship_position_id' => $pos->id,
                    ],
                    [
                        'status' => $status,
                        'tanggal_mulai' => $tanggalMulai,
                        'tanggal_selesai' => $tanggalSelesai,
                        'pembimbing_lapangan_id' => $pembimbing_lapanganId,
                        'cv_path' => 'dummy/cv.pdf',
                        'surat_pengantar_path' => 'dummy/surat.pdf',
                    ]
                );

                // Generate DailyLogs jika aktif/selesai
                if (in_array($status, ['diterima', 'selesai'])) {
                    $numLogs = rand(5, 15);
                    for ($j = 0; $j < $numLogs; $j++) {
                        DailyLog::updateOrCreate(
                            [
                                'application_id' => $app->id,
                                'tanggal' => (clone $tanggalMulai)->modify('+'.$j.' days'),
                            ],
                            [
                                'kegiatan' => $faker->sentence(10),
                                'status_validasi' => $faker->randomElement(['pending', 'disetujui', 'revisi']),
                                'komentar_pembimbing_lapangan' => $faker->boolean(30) ? $faker->sentence() : null,
                            ]
                        );
                    }
                }

                // Generate Nilai Akhir jika selesai (5 kriteria resmi)
                if ($status === 'selesai') {
                    $kerajinan = rand(78, 96);
                    $disiplin = rand(75, 96);
                    $adaptasi = rand(78, 95);
                    $kreatifitas = rand(76, 95);
                    $skill = rand(75, 96);
                    $rataRata = round(($kerajinan + $disiplin + $adaptasi + $kreatifitas + $skill) / 5, 2);
                    $certNum = 'MG-'.date('Y').'-'.str_pad($app->id, 5, '0', STR_PAD_LEFT);
                    $tokenVerif = Str::random(32);

                    $app->update([
                        'nilai_kerajinan' => $kerajinan,
                        'nilai_disiplin' => $disiplin,
                        'nilai_adaptasi' => $adaptasi,
                        'nilai_kreatifitas' => $kreatifitas,
                        'nilai_skill_pengetahuan' => $skill,
                        'nilai_rata_rata' => $rataRata,
                        'nilai_angka' => $rataRata,
                        'predikat' => Application::predikatFor($rataRata),
                        'nomor_sertifikat' => $certNum,
                        'token_verifikasi' => $tokenVerif,
                    ]);

                    Certificate::updateOrCreate(
                        ['application_id' => $app->id],
                        [
                            'nomor_sertifikat' => $certNum,
                            'token_verifikasi' => $tokenVerif,
                            'status' => 'active',
                            'signer_name' => $pos->instansi->nama_pejabat ?? 'Kepala Dinas',
                            'signature_mock' => hash('sha256', $app->id.$tokenVerif),
                            'published_at' => now()->subDays(rand(1, 30)),
                        ]
                    );
                }
            }
        }

        // 4. Generate Absensi Dummy untuk Peserta Magang (Aktif & Selesai)
        $this->call(AttendanceSeeder::class);

        // 5. Sinkronisasikan Role Spatie untuk Seluruh User
        User::all()->each(function ($user) {
            if ($user->role && Role::where('name', $user->role)->exists()) {
                $user->assignRole($user->role);
            }
        });
    }
}
