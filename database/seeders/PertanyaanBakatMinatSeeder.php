<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PertanyaanBakatMinat;

class PertanyaanBakatMinatSeeder extends Seeder
{
    public function run(): void
    {
        $soalList = [
            [
                'pertanyaan' => 'Aktivitas apa yang paling membuatmu lupa waktu saat mengerjakannya?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Ngoding, mengotak-atik komputer/aplikasi, atau menganalisis data angka.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Merencanakan ide jualan, menghitung keuntungan, atau mengatur strategi tim.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Membaca info kesehatan, biologi tubuh manusia, atau merawat orang sakit.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Mendengarkan curhat teman, berdiskusi isu sosial, atau mengajar orang lain.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Menggambar, mengedit foto/video, atau merancang tampilan visual yang estetik.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Ketika menghadapi sebuah masalah di kelompok, peran apa yang biasanya kamu ambil?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Mencari akar masalah secara logis dan menyusun langkah teknis penyelesaiannya.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Mengambil keputusan cepat, membagi tugas, dan memastikan target tercapai.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Memastikan kondisi anggota kelompok tetap aman, tenang, dan terjaga.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Menjadi penengah konflik dan memahami perasaan setiap anggota kelompok.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Mencari ide kreatif di luar kebiasaan agar solusi terlihat menarik dan berbeda.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Mata pelajaran atau topik apa yang paling mudah kamu pahami di sekolah?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Matematika, Informatika/TIK, atau logika pemrograman.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Ekonomi, Akuntansi, atau Kewirausahaan.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Biologi atau Kimia.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Sosiologi, Bahasa, atau Pendidikan Kewarganegaraan.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Seni Budaya, Multimedia, atau Desain Komunikasi.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Jika diminta membuat sebuah proyek akhir sekolah, proyek mana yang paling kamu pilih?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Membangun website, aplikasi mobile, atau sistem basis data sederhana.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Membuat business plan produk beserta simulasi pemasaran dan keuangannya.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Melakukan penelitian pola hidup sehat atau edukasi gizi di lingkungan sekolah.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Mengadakan seminar motivasi, bimbingan belajar, atau kampanye anti-bullying.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Membuat film pendek, poster kampanye, atau prototipe tampilan aplikasi (UI/UX).', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Lingkungan kerja seperti apa yang paling kamu impikan di masa depan?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Perusahaan teknologi, startup digital, atau bekerja sebagai analis sistem & data.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Perusahaan korporat, perbankan, atau membangun usaha/bisnis sendiri.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Rumah sakit, klinik, laboratorium medis, atau lembaga kesehatan masyarakat.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Sekolah/kampus, lembaga konseling, HRD perusahaan, atau organisasi sosial.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Agensi kreatif, studio animasi/desain, media digital, atau industri hiburan.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Jenis konten apa yang paling sering kamu tonton atau baca di waktu luang?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Tutorial teknologi, review gadget, pemrograman, atau pembahasan data & AI.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Kisah sukses pengusaha, tips investasi, keuangan, atau strategi marketing.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Fakta medis, tips kebugaran, nutrisi, atau cara pertolongan pertama.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Pengembangan diri, psikologi manusia, public speaking, atau isu masyarakat.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Desain grafis, fotografi, sinematografi, musik, atau tren seni visual.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Kelebihan utama apa yang paling sering dipuji orang lain dari dirimu?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Teliti, logis, dan jago memecahkan masalah teknis.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Tegas, terorganisir, dan pandai melihat peluang.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Cekatan, peduli, dan telaten dalam merawat atau memeriksa detail.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Empatik, komunikatif, dan mudah membuat orang lain nyaman bercerita.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Kreatif, imajinatif, dan punya selera estetika yang tinggi.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Jika kamu diberi dana Rp5.000.000 untuk mengembangkan diri, akan kamu gunakan untuk apa?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Ikut bootcamp pemrograman/data analytics atau upgrade perangkat komputer.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Modal awal merintis usaha kecil-kecilan atau ikut kelas manajemen bisnis.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Pelatihan pertolongan pertama (P3K), kesehatan, atau alat praktikum sains.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Pelatihan public speaking, konseling sebaya, atau kegiatan relawan sosial.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Membeli tablet gambar/kamera atau ikut kursus desain grafis & video editing.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Tantangan seperti apa yang membuatmu merasa tertantang dan bersemangat?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Memperbaiki sistem yang error atau mengolah data mentah menjadi informasi berguna.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Meningkatkan penjualan produk atau memimpin tim memenangkan kompetisi.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Menangani situasi darurat medis atau menemukan cara pencegahan penyakit.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Membantu teman yang sedang terpuruk agar kembali percaya diri dan bangkit.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Mengubah ide abstrak menjadi karya visual atau desain yang memukau banyak orang.', 'kategori' => 'DESAIN'],
                ]
            ],
            [
                'pertanyaan' => 'Dampak terbesar apa yang ingin kamu berikan melalui profesimu kelak?',
                'opsi_jawaban' => [
                    ['kode' => 'A', 'teks' => 'Menciptakan teknologi dan sistem digital yang mempermudah hidup banyak orang.', 'kategori' => 'IT'],
                    ['kode' => 'B', 'teks' => 'Membuka lapangan kerja dan menggerakkan pertumbuhan ekonomi.', 'kategori' => 'BISNIS'],
                    ['kode' => 'C', 'teks' => 'Menyelamatkan nyawa dan meningkatkan kualitas kesehatan masyarakat.', 'kategori' => 'KESEHATAN'],
                    ['kode' => 'D', 'teks' => 'Membantu orang berkembang secara mental, karakter, dan pendidikan.', 'kategori' => 'SOSIAL'],
                    ['kode' => 'E', 'teks' => 'Menginspirasi masyarakat lewat karya seni, desain, dan komunikasi kreatif.', 'kategori' => 'DESAIN'],
                ]
            ],
        ];

        foreach ($soalList as $index => $item) {
            PertanyaanBakatMinat::updateOrCreate(
                ['id' => $index + 1],
                [
                    'pertanyaan' => $item['pertanyaan'],
                    'opsi_jawaban' => $item['opsi_jawaban'],
                ]
            );
        }
    }
}
