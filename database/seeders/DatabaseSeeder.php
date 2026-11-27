<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\GuruBk;
use App\Models\Siswa;
use App\Models\ArtikelEdukasi;
use App\Models\LaporanSiswa;
use App\Models\JadwalKonseling;
use App\Models\HasilTesSiswa;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Guru BK Utama: GURU-BK-2 / BK-730 (Ibu Ratna)
        $guru = GuruBk::updateOrCreate(
            ['username' => 'GURU-BK-2'],
            [
                'password' => Hash::make('BK-730'),
                'nama' => 'Ibu Ratna, M.Psi',
            ]
        );

        // Akun Guru Pendamping: gurubk / BK-SKLH-593 (Pak Hartanto)
        GuruBk::updateOrCreate(
            ['username' => 'gurubk'],
            [
                'password' => Hash::make('BK-SKLH-593'),
                'nama' => 'Pak Hartanto, M.Psi',
            ]
        );

        // 2. Akun Siswa (Aris Setiawan dll)
        $siswa1 = Siswa::updateOrCreate(
            ['nisn' => '0071234567'],
            [
                'nama_lengkap' => 'Aris Setiawan',
                'kelas' => 'XII RPL 1',
                'password_pin' => Hash::make('123456'),
                'no_wa' => '081234567890',
            ]
        );

        $siswa2 = Siswa::updateOrCreate(
            ['nisn' => '0079876543'],
            [
                'nama_lengkap' => 'Citra Dewi Lestari',
                'kelas' => 'XII MIPA 2',
                'password_pin' => Hash::make('123456'),
                'no_wa' => '082198765432',
            ]
        );

        $siswa3 = Siswa::updateOrCreate(
            ['nisn' => '0075551234'],
            [
                'nama_lengkap' => 'Budi Pratama',
                'kelas' => 'XI IPS 3',
                'password_pin' => Hash::make('123456'),
                'no_wa' => '085711223344',
            ]
        );

        // 3. Panggil Soal Tes Bakat Minat
        $this->call(PertanyaanBakatMinatSeeder::class);

        // 4. Artikel Edukasi
        ArtikelEdukasi::updateOrCreate(
            ['judul' => 'Menjaga Kesehatan Mental di Tengah Tekanan Ujian'],
            [
                'penulis' => 'Ibu Ratna, M.Psi',
                'konten' => "Ujian akhir dan tugas sekolah yang menumpuk kerap kali memicu kecemasan bagi para pelajar. Menjaga kesehatan mental sama pentingnya dengan menjaga kesehatan fisik. Luangkan waktu untuk istirahat sejenak, lakukan teknik pernapasan dalam, dan hindari sistem kebut semalam.",
            ]
        );

        ArtikelEdukasi::updateOrCreate(
            ['judul' => 'Panduan Menentukan Jurusan Kuliah Sesuai Minat dan Bakat'],
            [
                'penulis' => 'Ibu Ratna, M.Psi',
                'konten' => "Memilih jurusan perguruan tinggi bukan sekadar mengikuti pilihan teman atau tren sesaat. Pilihlah jurusan berdasarkan 3 pilar: minat, bakat, dan prospek masa depan.",
            ]
        );

        ArtikelEdukasi::updateOrCreate(
            ['judul' => 'Stop Bullying: Kenali, Cegah, dan Lindungi Temanmu'],
            [
                'penulis' => 'Ibu Ratna, M.Psi',
                'konten' => "Bullying atau perundungan baik verbal maupun fisik dapat meninggalkan trauma mendalam bagi korban. Gunakan fitur Lapor Perundungan secara anonim di portal ini untuk melaporkan insiden dengan aman.",
            ]
        );

        // 5. Data Awal Laporan Kasus
        LaporanSiswa::updateOrCreate(
            ['deskripsi' => 'Terjadi intimidasi verbal berulang di area kantin belakang sekolah saat jam istirahat kedua.'],
            [
                'siswa_id' => $siswa1->id,
                'is_anonim' => false,
                'kategori_masalah' => 'Laporan perundungan',
                'status' => 'menunggu',
                'created_at' => now()->subDays(1),
            ]
        );

        LaporanSiswa::updateOrCreate(
            ['deskripsi' => 'Pemalakan uang saku di lorong kelas X saat jam pulang sekolah.'],
            [
                'siswa_id' => null,
                'is_anonim' => true,
                'kategori_masalah' => 'Laporan perundungan',
                'status' => 'diproses',
                'created_at' => now()->subDays(2),
            ]
        );

        LaporanSiswa::updateOrCreate(
            ['deskripsi' => 'Pengucilan dan penyebaran rumor tidak benar di grup media sosial angkatan.'],
            [
                'siswa_id' => $siswa2->id,
                'is_anonim' => false,
                'kategori_masalah' => 'Laporan perundungan',
                'status' => 'diproses',
                'created_at' => now()->subDays(3),
            ]
        );

        LaporanSiswa::updateOrCreate(
            ['deskripsi' => 'Konflik antar siswa di lapangan basket telah dimediasi bersama wali kelas.'],
            [
                'siswa_id' => $siswa3->id,
                'is_anonim' => false,
                'kategori_masalah' => 'Laporan perundungan',
                'status' => 'selesai',
                'created_at' => now()->subDays(4),
            ]
        );

        // 6. Data Awal Jadwal Konseling
        JadwalKonseling::updateOrCreate(
            [
                'siswa_id' => $siswa1->id,
                'guru_bk_id' => $guru->id,
                'tanggal_sesi' => now()->addDays(1)->format('Y-m-d'),
            ],
            [
                'jam_sesi' => '09:00 - 10:00 WIB',
                'pengaju' => 'siswa',
                'catatan' => 'Konsultasi pemilihan jurusan kuliah teknik dan tindak lanjut laporan.',
                'status' => 'disetujui',
            ]
        );

        // 7. Data Awal Hasil Tes Bakat & Minat Siswa
        HasilTesSiswa::updateOrCreate(
            [
                'siswa_id' => $siswa1->id,
                'rekomendasi_jurusan' => 'Teknik & Teknologi Informasi',
            ],
            [
                'skor_kategori' => [
                    'IT' => 6,
                    'BISNIS' => 2,
                    'DESAIN' => 1,
                    'SOSIAL' => 1,
                    'KESEHATAN' => 0,
                ],
                'daftar_prodi' => 'Teknik Informatika, Sistem Informasi, Rekayasa Perangkat Lunak, Sains Data, Teknik Komputer',
                'alasan_kecocokan' => 'Berdasarkan evaluasi terhadap 10 jawaban, siswa memiliki keunggulan analitis logika komputasi, algoritma, dan rekayasa perangkat lunak.',
                'jawaban_detail' => [
                    ['nomor' => 1, 'pertanyaan' => 'Aktivitas yang paling menarik minat Anda di waktu luang?', 'kode_jawaban' => 'A', 'teks_jawaban' => 'Mengeksplorasi kode program, aplikasi, atau logika komputasi', 'kategori' => 'IT'],
                    ['nomor' => 2, 'pertanyaan' => 'Ketika menghadapi permasalahan kompleks di sekolah?', 'kode_jawaban' => 'A', 'teks_jawaban' => 'Menganalisis pola dan mencari solusi sistematis berbasis logika data', 'kategori' => 'IT'],
                    ['nomor' => 3, 'pertanyaan' => 'Mata pelajaran yang paling Anda nikmati dan kuasai?', 'kode_jawaban' => 'A', 'teks_jawaban' => 'Informatika, Pemrograman, dan Matematika Rekayasa', 'kategori' => 'IT'],
                    ['nomor' => 4, 'pertanyaan' => 'Lingkungan kerja impian Anda di masa depan?', 'kode_jawaban' => 'A', 'teks_jawaban' => 'Perusahaan teknologi, lab komputasi perangkat lunak, atau startup AI', 'kategori' => 'IT'],
                    ['nomor' => 5, 'pertanyaan' => 'Peran yang paling Anda sukai saat kerja kelompok?', 'kode_jawaban' => 'A', 'teks_jawaban' => 'Spesialis teknis yang menyusun sistem dan alur kerja digital', 'kategori' => 'IT'],
                    ['nomor' => 6, 'pertanyaan' => 'Buku atau konten yang sering Anda baca/tonton?', 'kode_jawaban' => 'A', 'teks_jawaban' => 'Tutorial teknologi, arsitektur software, dan inovasi kecerdasan buatan', 'kategori' => 'IT'],
                    ['nomor' => 7, 'pertanyaan' => 'Jika Anda diberi modal usaha, bisnis apa yang Anda bangun?', 'kode_jawaban' => 'B', 'teks_jawaban' => 'Startup SaaS / produk digital berbasis langganan', 'kategori' => 'BISNIS'],
                    ['nomor' => 8, 'pertanyaan' => 'Karakter utama yang paling menggambarkan kepribadian Anda?', 'kode_jawaban' => 'B', 'teks_jawaban' => 'Visioner, analitis, dan berorientasi pada hasil', 'kategori' => 'BISNIS'],
                    ['nomor' => 9, 'pertanyaan' => 'Saat mempresentasikan hasil tugas di depan kelas?', 'kode_jawaban' => 'E', 'teks_jawaban' => 'Menyajikan slide visual interaktif dengan tipografi rapi', 'kategori' => 'DESAIN'],
                    ['nomor' => 10, 'pertanyaan' => 'Tujuan jangka panjang terbesar Anda setelah lulus kuliah?', 'kode_jawaban' => 'D', 'teks_jawaban' => 'Menciptakan teknologi yang berdampak positif bagi kemudahan hidup masyarakat luas', 'kategori' => 'SOSIAL'],
                ],
                'created_at' => now()->subDay(),
            ]
        );
    }
}
