<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\User;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\Course;
use App\Models\GradeWeight;
use App\Models\Room;
use App\Models\Schedule;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    
    public function run()
    {
        // ========================
        // Seed Program
        // ========================
        Program::create(['kode' => 'MI', 'nama' => 'Manajemen Informatika']);

        // ========================
        // Seed Roles
        // ========================
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $dosenRole = Role::firstOrCreate(['name' => 'dosen']);
        $mahasiswaRole = Role::firstOrCreate(['name' => 'mahasiswa']);

        // ========================
        // Seed Admin Users
        // ========================
        $adminNames = ['Ria Santoso', 'Faisal Nugraha', 'Kiki Ramadhan'];
        foreach ($adminNames as $index => $name) {
            $firstName = explode(' ', $name)[0];
            $admin = User::create([
                'name' => $name,
                'email' => strtolower($firstName) . '@amikpn.ac.id',
                'password' => Hash::make('admin123'),
            ]);
            $admin->assignRole($adminRole);
        }

        // ========================
        // Seed Lecturer Users
        // ========================
        $dosenNames = [
            'Hadi Santosa', 'Dedi Santosa', 'Mukhfid', 'Soipah', 'Hazar Hamzah',
            'Elinda Oktavia', 'Adi Suryadi', 'Miko Priambada', 'Nuri Rachmawati'
        ];

        $dosenGelar = [
            'Hadi Santosa' => 'SE. MM',
            'Dedi Santosa' => 'M.Kom.',
            'Mukhfid' => 'M.Kom',
            'Soipah' => 'M.Kom',
            'Hazar Hamzah' => 'S.Kom',
            'Elinda Oktavia' => 'S.kom',
            'Adi Suryadi' => 'M.Kom',
            'Miko Priambada' => 'M.Pd',
            'Nuri Rachmawati' => 'S.Pd'
        ];

        foreach ($dosenNames as $i => $name) {
            $firstName = explode(' ', $name)[0];
            $user = User::create([
                'name' => $name,
                'email' => strtolower($firstName) . '@amikpn.ac.id',
                'password' => Hash::make('dosen123'),
            ]);
            $user->assignRole($dosenRole);
            
            $gelar = $dosenGelar[$name] ?? 'S.T.';
            Lecturer::create([
                'user_id' => $user->id,
                'nidn' => '12345678' . ($i + 1),
                'gelar' => $gelar,
                'program_id' => 1,
                'phone' => '081234567' . ($i + 1),
                'alamat' => 'Alamat Dosen ' . ($i + 1),
            ]);
        }

        // ========================
        // Seed Student Users
        // ========================
        $studentNames = [
            'Ahmad Fauzi', 'Sari Dewi', 'Bambang Setiawan', 'Lia Nurul', 'Rizky Maulana',
            'Intan Permata', 'Fahri Rahman', 'Dewi Anggraini', 'Galih Prasetyo', 'Nadia Oktaviani'
        ];

        foreach ($studentNames as $i => $name) {
            $firstName = explode(' ', $name)[0];
            $user = User::create([
                'name' => $name,
                'email' => strtolower($firstName) . '@amikpn.ac.id',
                'password' => Hash::make('mahasiswa123'),
            ]);
            $user->assignRole($mahasiswaRole);

            Student::create([
                'user_id' => $user->id,
                'nim' => '20250' . ($i + 1) . '01',
                'program_id' => 1,
                'angkatan' => 2025,
            ]);
                $user->update([
                    'phone' => '081234567' . ($i + 1),
                    'alamat' => 'Alamat Mahasiswa ' . ($i + 1),
                ]);
        }

        // ========================
        // Seed Courses
        // ========================
        $courses = [
            ['kode' => 'MK101', 'nama' => 'Pendidikan Agama', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK201', 'nama' => 'Akuntansi', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK301', 'nama' => 'Logika Dasar & Pemrograman', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK401', 'nama' => 'Logika pemrograman (C++)', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK501', 'nama' => 'Paket program Aplikasi (Office)', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK601', 'nama' => 'Bahasa Inggris', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK701', 'nama' => 'Pengantar Teknologi Informasi', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK801', 'nama' => 'Dasar Manajemen & Bisnis', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK901', 'nama' => 'Aljabar Vektor & Matriks', 'sks' => 3, 'semester' => 1, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],

            ['kode' => 'MK102', 'nama' => 'Pendidikan Agama', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK202', 'nama' => 'Akuntansi', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK302', 'nama' => 'Logika Dasar & Pemrograman', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK402', 'nama' => 'Logika pemrograman (C++)', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK502', 'nama' => 'Paket program Aplikasi (Office)', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK602', 'nama' => 'Bahasa Inggris', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK702', 'nama' => 'Pengantar Teknologi Informasi', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK802', 'nama' => 'Dasar Manajemen & Bisnis', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK902', 'nama' => 'Aljabar Vektor & Matriks', 'sks' => 3, 'semester' => 2, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],

            ['kode' => 'MK103', 'nama' => 'Manajemen Pemasaran', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK203', 'nama' => 'Pendidikan Kewarganegaraan', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK303', 'nama' => 'Pengantar Sistem Informasi', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK403', 'nama' => 'Desain Grafis', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK503', 'nama' => 'Aplikasi Grafis (Corel Draw & Photoshop)', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK603', 'nama' => 'Perancangan Basis Data', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK703', 'nama' => 'Sistem Operasi', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK803', 'nama' => 'Pemerograman Berorientasi Object (java)', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK903', 'nama' => 'Pemerograman Web (Php & Mysql)', 'sks' => 3, 'semester' => 3, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],

            ['kode' => 'MK104', 'nama' => 'Manajemen Pemasaran', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK204', 'nama' => 'Pendidikan Kewarganegaraan', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK304', 'nama' => 'Pengantar Sistem Informasi', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK404', 'nama' => 'Desain Grafis', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK504', 'nama' => 'Aplikasi Grafis (Corel Draw & Photoshop)', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK604', 'nama' => 'Perancangan Basis Data', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK704', 'nama' => 'Sistem Operasi', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK804', 'nama' => 'Pemerograman Berorientasi Object (java)', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK904', 'nama' => 'Pemerograman Web (Php & Mysql)', 'sks' => 3, 'semester' => 4, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
        
            ['kode' => 'MK105', 'nama' => 'Perancangan Sistem Informasi', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK205', 'nama' => 'Sistem Informasi Manajemena', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK305', 'nama' => 'Teknik Instalasi Komputer', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK405', 'nama' => 'Manajemen SDM', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK505', 'nama' => 'Pendidikan E-Commerce', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK605', 'nama' => 'Sistem Jaringan Komputer', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK705', 'nama' => 'metode Penelitian', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK805', 'nama' => 'Program Aplikasi Statistik', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK905', 'nama' => 'Komunikasi Data', 'sks' => 3, 'semester' => 5, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],

            ['kode' => 'MK106', 'nama' => 'Perancangan Sistem Informasi', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK206', 'nama' => 'Sistem Informasi Manajemena', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK306', 'nama' => 'Teknik Instalasi Komputer', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK406', 'nama' => 'Manajemen SDM', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK506', 'nama' => 'Pendidikan E-Commerce', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK606', 'nama' => 'Sistem Jaringan Komputer', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK706', 'nama' => 'metode Penelitian', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK806', 'nama' => 'Program Aplikasi Statistik', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
            ['kode' => 'MK906', 'nama' => 'Komunikasi Data', 'sks' => 3, 'semester' => 6, 'program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin'],
        ];

        foreach ($courses as $course) {
            Course::create(array_merge($course, ['program_id' => 1, 'deskripsi' => 'Jadwal sudah ditetapkan dan boleh di tukar jika disetujui admin']));
        }

        // ========================
        // Seed Grade Weights
        // ========================
        GradeWeight::create([
            'name' => 'default',
            'uas' => 40,
            'uts' => 30,
            'tugas' => 10,
            'absensi' => 20,
        ]);

        // ========================
        // Seed Rooms
        // ========================
        Room::create(['kode' => 'RA1', 'nama' => 'Ruang A', 'kapasitas' => 30, 'tipe' => 'kelas']);
        Room::create(['kode' => 'RB1', 'nama' => 'Ruang B', 'kapasitas' => 30, 'tipe' => 'kelas']);
        Room::create(['kode' => 'RC1', 'nama' => 'Ruang C', 'kapasitas' => 45, 'tipe' => 'kelas']);
        Room::create(['kode' => 'LAB1', 'nama' => 'Lab Komputer 1', 'kapasitas' => 32, 'tipe' => 'lab']);
        Room::create(['kode' => 'LAB2', 'nama' => 'Lab Komputer 2', 'kapasitas' => 32, 'tipe' => 'lab']);
        Room::create(['kode' => 'A1', 'nama' => 'Aula', 'kapasitas' => 45, 'tipe' => 'auditorium']);

        // ========================
        // Seed Schedules
        // ========================
        $courses = Course::all();
        $lecturers = Lecturer::all();
        $rooms = Room::all();

        for ($i = 1; $i <= 10; $i++) {

            $date = now()->addDays(rand(1, 30)); // jadwal dalam 30 hari ke depan
            $startHour = rand(7, 16);
            $duration  = rand(1, 3);

            $start_time = $date->copy()->setTime($startHour, 0, 0);
            $end_time   = $date->copy()->setTime($startHour + $duration, 0, 0);

            Schedule::create([
                'course_id' => $courses->random()->id,
                'semester' => 'Ganjil 2025/2026',
                'lecturer_id' => $lecturers->random()->id,
                'room_id' => $rooms->random()->id,
                'day' => ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][rand(0, 5)],
                'start_time' => $start_time,
                'end_time' => $end_time,
                'type' => ['kuliah', 'uts', 'uas', 'sp'][rand(0, 3)],
                'pertemuan_total' => rand(12, 16),
                'kapasitas' => rand(20, 50),
                'academic_year' => '2025/2026',
            ]);
        }

        $this->command->info('Seeder selesai dijalankan!');
    }
}
