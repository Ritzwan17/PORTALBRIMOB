<?php

namespace Database\Seeders;

use App\Models\{User, AcademicYear, Semester, Department, Classroom, ClassStudent, Subject, SubjectTeacher, Schedule, Attendance, Grade, Material, Assignment, FeeType, Invoice, Payment, Article, Announcement, Banner, Gallery, Extracurricular, CounselingRecord, StudentAchievement, StudentViolation, SchoolSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. SCHOOL SETTINGS
        // =============================================
        $settings = [
            'school_name' => 'SMKN 2 Jakarta',
            'school_npsn' => '20100270',
            'school_address' => 'Jl. Batu Ampar III No.3, Condet, Kramat Jati, Jakarta Timur',
            'school_phone' => '(021) 8093052',
            'school_email' => 'info@smkn2jkt.sch.id',
            'school_website' => 'https://smkn2jkt.sch.id',
            'school_vision' => 'Menjadi SMK unggul yang menghasilkan lulusan berkompeten, berkarakter, dan berdaya saing global di era digital.',
            'school_mission' => 'Menyelenggarakan pendidikan berkualitas, mengembangkan kompetensi keahlian, membentuk karakter peserta didik.',
            'principal_name' => 'Drs. H. Ahmad Fauzi, M.Pd.',
            'ppdb_year' => '2025/2026',
            'ppdb_status' => 'open',
        ];
        foreach ($settings as $key => $value) {
            SchoolSetting::create(['key' => $key, 'value' => $value]);
        }

        // =============================================
        // 2. ACADEMIC YEAR & SEMESTERS (no 'name' column in semesters)
        // =============================================
        $ay = AcademicYear::create(['name' => '2024/2025', 'start_date' => '2024-07-15', 'end_date' => '2025-06-30', 'is_active' => true]);
        $sem1 = Semester::create(['academic_year_id' => $ay->id, 'semester' => 1, 'start_date' => '2024-07-15', 'end_date' => '2024-12-20', 'is_active' => false]);
        $sem2 = Semester::create(['academic_year_id' => $ay->id, 'semester' => 2, 'start_date' => '2025-01-06', 'end_date' => '2025-06-30', 'is_active' => true]);

        // =============================================
        // 3. DEPARTMENTS
        // =============================================
        $depts = [];
        $deptData = [
            ['name' => 'Teknik Komputer & Jaringan', 'code' => 'TKJ', 'description' => 'Program keahlian yang mempelajari perakitan, perawatan dan perbaikan komputer serta instalasi jaringan.'],
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'RPL', 'description' => 'Program keahlian yang mempelajari pengembangan perangkat lunak, pemrograman, dan basis data.'],
            ['name' => 'Multimedia', 'code' => 'MM', 'description' => 'Program keahlian yang mempelajari desain grafis, animasi, videografi, dan fotografi.'],
            ['name' => 'Teknik Elektronika Industri', 'code' => 'TEI', 'description' => 'Program keahlian yang mempelajari instalasi, pemeliharaan, dan perbaikan sistem elektronika.'],
        ];
        foreach ($deptData as $d) {
            $depts[] = Department::create(array_merge($d, ['is_active' => true]));
        }

        // =============================================
        // 4. USERS
        // =============================================
        $pwd = Hash::make('password');

        $admin = User::create(['name' => 'Administrator', 'email' => 'admin@smkn2jkt.sch.id', 'password' => $pwd, 'role' => 'admin', 'phone' => '08111000001', 'is_active' => true]);

        $teachers = [];
        $teacherNames = ['Budi Santoso', 'Siti Rahayu', 'Ahmad Hidayat', 'Dewi Lestari', 'Eko Prasetyo', 'Fitri Handayani', 'Gunawan Wibowo', 'Heni Purwanti', 'Irfan Hakim', 'Joko Widodo'];
        foreach ($teacherNames as $i => $name) {
            $teachers[] = User::create(['name' => $name, 'email' => 'guru' . ($i + 1) . '@smkn2jkt.sch.id', 'password' => $pwd, 'role' => 'guru', 'phone' => '0812200' . str_pad($i + 1, 4, '0', STR_PAD_LEFT), 'is_active' => true]);
        }

        $students = [];
        $studentNames = ['Andi Pratama', 'Bima Sakti', 'Citra Dewi', 'Dian Sari', 'Eka Putri', 'Fajar Nugroho', 'Gita Ayu', 'Hadi Kurniawan', 'Indah Permata', 'Jihan Aulia', 'Kiki Amelia', 'Lukman Hakim', 'Mega Wati', 'Nanda Putra', 'Oka Mahendra', 'Putri Aini', 'Qori Ramadhani', 'Rizky Maulana', 'Sinta Dewi', 'Taufik Hidayat', 'Ulfa Nur', 'Vika Sari', 'Wahyu Adi', 'Xena Putri', 'Yoga Pratama', 'Zahra Alifah', 'Aldo Firmansyah', 'Bella Oktavia', 'Candra Wijaya', 'Della Safitri'];
        foreach ($studentNames as $i => $name) {
            $students[] = User::create(['name' => $name, 'email' => 'siswa' . ($i + 1) . '@smkn2jkt.sch.id', 'password' => $pwd, 'role' => 'siswa', 'phone' => '0813300' . str_pad($i + 1, 4, '0', STR_PAD_LEFT), 'is_active' => true]);
        }

        $parents = [];
        $parentNames = ['Hj. Aminah', 'Bp. Bambang', 'Ibu Carla', 'Bp. Darmawan', 'Ibu Ernawati', 'Bp. Faisal', 'Ibu Gina', 'Bp. Hasan', 'Ibu Ida', 'Bp. Jalaluddin'];
        foreach ($parentNames as $i => $name) {
            $parents[] = User::create(['name' => $name, 'email' => 'ortu' . ($i + 1) . '@smkn2jkt.sch.id', 'password' => $pwd, 'role' => 'orangtua', 'phone' => '0814400' . str_pad($i + 1, 4, '0', STR_PAD_LEFT), 'is_active' => true]);
        }

        // Link parents to students
        foreach ($parents as $i => $parent) {
            $childIndices = [$i * 3, $i * 3 + 1, $i * 3 + 2];
            foreach ($childIndices as $ci) {
                if (isset($students[$ci])) {
                    $parent->children()->attach($students[$ci]->id);
                }
            }
        }

        // =============================================
        // 5. CLASSROOMS (class_students has no academic_year_id)
        // =============================================
        $classrooms = [];
        $classData = [
            ['name' => 'X TKJ 1', 'grade_level' => 10, 'dept' => 0, 'teacher' => 0],
            ['name' => 'X RPL 1', 'grade_level' => 10, 'dept' => 1, 'teacher' => 1],
            ['name' => 'XI TKJ 1', 'grade_level' => 11, 'dept' => 0, 'teacher' => 2],
            ['name' => 'XI RPL 1', 'grade_level' => 11, 'dept' => 1, 'teacher' => 3],
            ['name' => 'XII TKJ 1', 'grade_level' => 12, 'dept' => 0, 'teacher' => 4],
            ['name' => 'XII RPL 1', 'grade_level' => 12, 'dept' => 1, 'teacher' => 5],
        ];
        foreach ($classData as $c) {
            $classrooms[] = Classroom::create([
                'name' => $c['name'],
                'grade_level' => $c['grade_level'],
                'department_id' => $depts[$c['dept']]->id,
                'academic_year_id' => $ay->id,
                'homeroom_teacher_id' => $teachers[$c['teacher']]->id,
                'capacity' => 36,
            ]);
        }

        // Assign students to classrooms
        foreach ($students as $i => $student) {
            $clsIdx = $i % count($classrooms);
            ClassStudent::create(['user_id' => $student->id, 'classroom_id' => $classrooms[$clsIdx]->id]);
        }

        // =============================================
        // 6. SUBJECTS (no 'passing_grade' column)
        // =============================================
        $subjects = [];
        $subjectData = [
            ['name' => 'Matematika', 'code' => 'MTK', 'type' => 'normatif', 'credit_hours' => 4],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN', 'type' => 'normatif', 'credit_hours' => 3],
            ['name' => 'Bahasa Inggris', 'code' => 'BIG', 'type' => 'adaptif', 'credit_hours' => 3],
            ['name' => 'Pemrograman Dasar', 'code' => 'PD', 'type' => 'produktif', 'credit_hours' => 5],
            ['name' => 'Basis Data', 'code' => 'BD', 'type' => 'produktif', 'credit_hours' => 4],
            ['name' => 'Jaringan Komputer', 'code' => 'JK', 'type' => 'produktif', 'credit_hours' => 5],
            ['name' => 'Desain Grafis', 'code' => 'DG', 'type' => 'produktif', 'credit_hours' => 4],
            ['name' => 'Pendidikan Agama', 'code' => 'PAI', 'type' => 'normatif', 'credit_hours' => 2],
        ];
        foreach ($subjectData as $s) {
            $subjects[] = Subject::create(array_merge($s, ['is_active' => true]));
        }

        // Subject-Teacher assignments
        foreach ($classrooms as $cls) {
            foreach (array_slice($subjects, 0, 4) as $j => $subj) {
                SubjectTeacher::create([
                    'user_id' => $teachers[$j % count($teachers)]->id,
                    'subject_id' => $subj->id,
                    'classroom_id' => $cls->id,
                    'academic_year_id' => $ay->id,
                ]);
            }
        }

        // =============================================
        // 7. SCHEDULES
        // =============================================
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $times = [['07:00', '08:30'], ['08:30', '10:00'], ['10:15', '11:45']];
        foreach ($classrooms as $cls) {
            foreach ($days as $di => $day) {
                foreach ($times as $ti => $time) {
                    $subjIdx = ($di * 3 + $ti) % count($subjects);
                    $teacherIdx = $subjIdx % count($teachers);
                    Schedule::create([
                        'classroom_id' => $cls->id,
                        'subject_id' => $subjects[$subjIdx]->id,
                        'user_id' => $teachers[$teacherIdx]->id,
                        'academic_year_id' => $ay->id,
                        'day' => $day,
                        'start_time' => $time[0],
                        'end_time' => $time[1],
                        'room' => 'R.' . rand(101, 310),
                    ]);
                }
            }
        }

        // =============================================
        // 8. ATTENDANCE (sample)
        // =============================================
        $statuses = ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'izin', 'sakit', 'alpa'];
        foreach (array_slice($students, 0, 10) as $student) {
            for ($d = 1; $d <= 5; $d++) {
                Attendance::create([
                    'user_id' => $student->id,
                    'classroom_id' => $classrooms[0]->id,
                    'subject_id' => $subjects[array_rand($subjects)]->id,
                    'date' => now()->subDays($d),
                    'status' => $statuses[array_rand($statuses)],
                    'recorded_by' => $teachers[0]->id,
                ]);
            }
        }

        // =============================================
        // 9. GRADES (uses type/title/score/max_score/graded_by)
        // =============================================
        $gradeTypes = ['tugas', 'uts', 'uas', 'praktik'];
        foreach (array_slice($students, 0, 15) as $student) {
            foreach (array_slice($subjects, 0, 4) as $subj) {
                foreach ($gradeTypes as $gType) {
                    Grade::create([
                        'user_id' => $student->id,
                        'subject_id' => $subj->id,
                        'classroom_id' => $classrooms[0]->id,
                        'semester_id' => $sem2->id,
                        'type' => $gType,
                        'title' => ucfirst($gType) . ' ' . $subj->name,
                        'score' => rand(65, 95),
                        'max_score' => 100,
                        'graded_by' => $teachers[0]->id,
                    ]);
                }
            }
        }

        // =============================================
        // 10. CONTENT
        // =============================================
        $articleData = [
            ['title' => 'Penerimaan Peserta Didik Baru 2025/2026', 'category' => 'pengumuman', 'excerpt' => 'SMKN 2 Jakarta membuka pendaftaran siswa baru tahun ajaran 2025/2026.'],
            ['title' => 'Juara 1 Lomba Kompetensi Siswa Tingkat Nasional', 'category' => 'berita', 'excerpt' => 'Siswa SMKN 2 Jakarta berhasil meraih juara 1 LKS Nasional bidang IT.'],
            ['title' => 'Workshop Keamanan Siber untuk Siswa Jurusan TKJ', 'category' => 'berita', 'excerpt' => 'SMKN 2 Jakarta menyelenggarakan workshop cyber security.'],
            ['title' => 'Jadwal Ujian Akhir Semester Genap', 'category' => 'pengumuman', 'excerpt' => 'Jadwal UAS semester genap 2024/2025 telah dirilis.'],
            ['title' => 'Kunjungan Industri ke PT Telkom Indonesia', 'category' => 'berita', 'excerpt' => 'Siswa kelas XI melakukan kunjungan industri.'],
        ];
        foreach ($articleData as $a) {
            Article::create([
                'title' => $a['title'],
                'slug' => Str::slug($a['title']),
                'content' => '<p>' . $a['excerpt'] . ' Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>',
                'excerpt' => $a['excerpt'],
                'category' => $a['category'],
                'user_id' => $admin->id,
                'status' => 'published',
                'published_at' => now()->subDays(rand(1, 30)),
                'views' => rand(10, 200),
            ]);
        }

        // Banners (requires 'image' column)
        Banner::create(['title' => 'Selamat Datang di SMKN 2 Jakarta', 'description' => 'Mencetak Generasi Digital Unggul', 'image' => 'banners/default.jpg', 'is_active' => true, 'sort_order' => 1]);
        Banner::create(['title' => 'PPDB 2025/2026 Dibuka!', 'description' => 'Daftar sekarang dan raih masa depanmu', 'image' => 'banners/ppdb.jpg', 'is_active' => true, 'sort_order' => 2]);

        // Announcement (column is 'target', requires 'user_id')
        Announcement::create(['title' => 'Libur Hari Raya Idul Fitri', 'content' => 'Libur tanggal 28 Maret - 7 April 2025.', 'is_active' => true, 'target' => 'all', 'user_id' => $admin->id, 'start_date' => now(), 'end_date' => now()->addDays(30)]);

        // =============================================
        // 11. FINANCE (invoices need invoice_number, payments need payment_number + user_id)
        // =============================================
        $spp = FeeType::create(['name' => 'SPP Bulanan', 'amount' => 350000, 'academic_year_id' => $ay->id, 'description' => 'Sumbangan Pembinaan Pendidikan bulanan']);
        $praktek = FeeType::create(['name' => 'Uang Praktikum', 'amount' => 500000, 'academic_year_id' => $ay->id, 'description' => 'Biaya praktikum semester']);

        $invCounter = 1;
        $payCounter = 1;
        foreach (array_slice($students, 0, 20) as $si => $student) {
            for ($m = 1; $m <= 6; $m++) {
                $status = $m <= 4 ? 'paid' : 'unpaid';
                $inv = Invoice::create([
                    'invoice_number' => 'INV-2025-' . str_pad($invCounter++, 5, '0', STR_PAD_LEFT),
                    'user_id' => $student->id,
                    'fee_type_id' => $spp->id,
                    'amount' => 350000,
                    'month' => $m,
                    'year' => 2025,
                    'status' => $status,
                    'due_date' => "2025-" . str_pad($m, 2, '0', STR_PAD_LEFT) . "-10",
                ]);
                if ($status === 'paid') {
                    Payment::create([
                        'payment_number' => 'PAY-2025-' . str_pad($payCounter++, 5, '0', STR_PAD_LEFT),
                        'invoice_id' => $inv->id,
                        'user_id' => $student->id,
                        'amount' => 350000,
                        'method' => 'transfer',
                        'status' => 'verified',
                        'verified_by' => $admin->id,
                        'verified_at' => "2025-" . str_pad($m, 2, '0', STR_PAD_LEFT) . "-06",
                    ]);
                }
            }
        }

        // =============================================
        // 12. EXTRACURRICULARS (uses 'schedule' string, no category/day/time)
        // =============================================
        Extracurricular::create(['name' => 'Paskibra', 'description' => 'Pasukan Pengibar Bendera', 'advisor_id' => $teachers[0]->id, 'schedule' => 'Sabtu, 08:00-10:00', 'is_active' => true]);
        Extracurricular::create(['name' => 'English Club', 'description' => 'Klub Bahasa Inggris', 'advisor_id' => $teachers[2]->id, 'schedule' => 'Rabu, 15:00-17:00', 'is_active' => true]);
        Extracurricular::create(['name' => 'Futsal', 'description' => 'Tim Futsal Sekolah', 'advisor_id' => $teachers[4]->id, 'schedule' => 'Jumat, 15:00-17:00', 'is_active' => true]);
        Extracurricular::create(['name' => 'Programming Club', 'description' => 'Klub Pemrograman dan Competitive Programming', 'advisor_id' => $teachers[1]->id, 'schedule' => 'Selasa, 15:00-17:00', 'is_active' => true]);

        // =============================================
        // 13. ACHIEVEMENTS & VIOLATIONS
        // =============================================
        StudentAchievement::create(['user_id' => $students[0]->id, 'title' => 'Juara 1 LKS Web Development', 'level' => 'nasional', 'type' => 'akademik', 'date' => '2024-11-15', 'description' => 'Meraih juara 1 dalam LKS Nasional bidang Web Development.']);
        StudentAchievement::create(['user_id' => $students[1]->id, 'title' => 'Juara 2 Olimpiade Matematika', 'level' => 'provinsi', 'type' => 'akademik', 'date' => '2024-10-20', 'description' => 'Meraih juara 2 Olimpiade Matematika tingkat Provinsi DKI Jakarta.']);

        // student_violations: column is 'violation' not 'title'
        StudentViolation::create(['user_id' => $students[5]->id, 'violation' => 'Terlambat masuk sekolah', 'severity' => 'ringan', 'date' => '2025-01-15', 'points' => 5, 'description' => 'Terlambat 30 menit tanpa keterangan.']);

        // =============================================
        // 14. GALLERY (requires file_path and user_id, type = foto/video)
        // =============================================
        Gallery::create(['title' => 'Upacara Bendera', 'file_path' => 'gallery/upacara.jpg', 'type' => 'foto', 'user_id' => $admin->id, 'is_active' => true, 'sort_order' => 1]);
        Gallery::create(['title' => 'Praktikum Lab Komputer', 'file_path' => 'gallery/praktikum.jpg', 'type' => 'foto', 'user_id' => $admin->id, 'is_active' => true, 'sort_order' => 2]);
        Gallery::create(['title' => 'Penyerahan Piala LKS', 'file_path' => 'gallery/lks.jpg', 'type' => 'foto', 'user_id' => $admin->id, 'is_active' => true, 'sort_order' => 3]);

        // =============================================
        // 15. MATERIALS & ASSIGNMENTS
        // =============================================
        Material::create(['title' => 'Modul HTML & CSS Dasar', 'description' => 'Materi dasar HTML dan CSS untuk pemula.', 'subject_id' => $subjects[3]->id, 'classroom_id' => $classrooms[0]->id, 'user_id' => $teachers[0]->id]);
        Material::create(['title' => 'Pengenalan SQL', 'description' => 'Materi dasar query SQL.', 'subject_id' => $subjects[4]->id, 'classroom_id' => $classrooms[1]->id, 'user_id' => $teachers[1]->id]);

        Assignment::create(['title' => 'Membuat Website Portfolio', 'description' => 'Buat website portfolio pribadi.', 'subject_id' => $subjects[3]->id, 'classroom_id' => $classrooms[0]->id, 'user_id' => $teachers[0]->id, 'due_date' => now()->addDays(7)]);
        Assignment::create(['title' => 'Query Database Sekolah', 'description' => 'Buat query SQL untuk database sekolah.', 'subject_id' => $subjects[4]->id, 'classroom_id' => $classrooms[1]->id, 'user_id' => $teachers[1]->id, 'due_date' => now()->addDays(14)]);

        // =============================================
        // 16. COUNSELING (uses user_id not student_id, requires subject+description)
        // =============================================
        CounselingRecord::create(['user_id' => $students[0]->id, 'counselor_id' => $teachers[7]->id, 'type' => 'karir', 'subject' => 'Rencana Studi Lanjut', 'description' => 'Konsultasi rencana melanjutkan studi ke perguruan tinggi.', 'status' => 'completed']);
    }
}
