<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PertanyaanBakatMinat;
use App\Models\HasilTesSiswa;
use App\Models\Siswa;

class TesMinatSiswaController extends Controller
{
    public function index()
    {
        /** @var Siswa $siswa */
        $siswa = Auth::guard('siswa')->user();
        $riwayatTes = $siswa->hasilTes()->latest()->get();

        return view('siswa.v_tes_minat.index', [
            'judul' => 'Tes Minat & Bakat Kuliah',
            'riwayatTes' => $riwayatTes,
        ]);
    }

    public function create()
    {
        $soalList = PertanyaanBakatMinat::orderBy('id', 'asc')->get();

        if ($soalList->count() < 10) {
            return redirect()->route('siswa.tes-minat.index')->with('error', 'Bank soal belum lengkap (harus 10 soal). Silakan hubungi Guru BK.');
        }

        return view('siswa.v_tes_minat.create', [
            'judul' => 'Kuesioner Tes Bakat & Minat Kuliah',
            'soalList' => $soalList,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|array|size:10',
        ], [
            'jawaban.required' => 'Seluruh pertanyaan kuesioner wajib dijawab.',
            'jawaban.size' => 'Harap jawab ke-10 pertanyaan yang tersedia.',
        ]);

        $soalList = PertanyaanBakatMinat::orderBy('id', 'asc')->get();

        $skor = [
            'IT' => 0,
            'BISNIS' => 0,
            'KESEHATAN' => 0,
            'SOSIAL' => 0,
            'DESAIN' => 0,
        ];

        $detailJawaban = [];

        foreach ($soalList as $index => $soal) {
            $kodeDipilih = $request->jawaban[$soal->id] ?? null;
            $teksDipilih = '-';
            $kategoriDipilih = 'IT';

            foreach ($soal->opsi_jawaban as $opsi) {
                if ($opsi['kode'] === $kodeDipilih) {
                    $teksDipilih = $opsi['teks'];
                    $kategoriDipilih = $opsi['kategori'];
                    break;
                }
            }

            if (isset($skor[$kategoriDipilih])) {
                $skor[$kategoriDipilih]++;
            }

            $detailJawaban[] = [
                'nomor' => $index + 1,
                'pertanyaan' => $soal->pertanyaan,
                'kode_jawaban' => $kodeDipilih,
                'teks_jawaban' => $teksDipilih,
                'kategori' => $kategoriDipilih,
            ];
        }

        // Urutkan kategori berdasarkan skor tertinggi
        arsort($skor);
        $kategoriKeys = array_keys($skor);
        $kategoriDominan = $kategoriKeys[0];
        $kategoriRunnerUp = $kategoriKeys[1];

        // Definisi rekomendasi prodi dan narasi
        $metaJurusan = [
            'IT' => [
                'nama' => 'Teknik & Teknologi Informasi',
                'prodi' => 'Teknik Informatika, Sistem Informasi, Rekayasa Perangkat Lunak, Sains Data, Teknik Komputer, Keamanan Siber, Rekayasa Kecerdasan Buatan (AI)',
                'karakter' => 'kemampuan logika analitis tinggi, pemecahan masalah sistematis, dan rasa ingin tahu mendalam terhadap rekayasa komputasi serta digitalisasi modern',
            ],
            'BISNIS' => [
                'nama' => 'Bisnis, Ekonomi & Manajemen',
                'prodi' => 'Manajemen Bisnis, Akuntansi Keuangan, Bisnis Digital, Ilmu Ekonomi Pembangunan, Manajemen Pemasaran, Kewirausahaan, Perbankan & Investasi',
                'karakter' => 'jiwa kepemimpinan yang strategis, ketajaman melihat peluang pasar, serta kecakapan mengelola alokasi sumber daya dan perputaran finansial',
            ],
            'KESEHATAN' => [
                'nama' => 'Kesehatan & Kedokteran',
                'prodi' => 'Pendidikan Dokter, Ilmu Keperawatan, Farmasi Klinis, Ilmu Gizi & Dietetika, Kesehatan Masyarakat, Fisioterapi, Radiologi Medis',
                'karakter' => 'ketelitian analitis sains hayati, ketelatenan tinggi, dan komitmen kemanusiaan mendalam dalam menyelamatkan serta merawat kesehatan manusia',
            ],
            'SOSIAL' => [
                'nama' => 'Psikologi, Pendidikan & Sosial',
                'prodi' => 'Psikologi Humaniora, Bimbingan & Konseling, Ilmu Komunikasi & Media, Hubungan Internasional, Sosiologi, Pendidikan Bahasa & Sastra',
                'karakter' => 'kepekaan empati antarpribadi yang hangat, kemampuan komunikasi persuasif, dan dedikasi menginspirasi pengembangan karakter masyarakat',
            ],
            'DESAIN' => [
                'nama' => 'Seni, Desain & Komunikasi',
                'prodi' => 'Desain Komunikasi Visual (DKV), Desain Produk Kreatif, Seni Rupa Murni, Animasi & Multimedia, Desain Interior, Sinematografi & Media Kreatif',
                'karakter' => 'daya cipta imajinatif estetis, kepekaan visual orisinal, serta kecakapan menerjemahkan gagasan abstrak menjadi karya yang memukau dan komunikatif',
            ],
        ];

        $rekomendasiJurusan = $metaJurusan[$kategoriDominan]['nama'];
        $daftarProdi = $metaJurusan[$kategoriDominan]['prodi'];
        $namaRunnerUp = $metaJurusan[$kategoriRunnerUp]['nama'];

        $alasanKecocokan = "Berdasarkan evaluasi terhadap 10 jawaban Anda, pola pilihan Anda menunjukkan kecenderungan paling kuat pada bidang " . $rekomendasiJurusan . " (Skor: " . $skor[$kategoriDominan] . "/10). "
            . "Anda memiliki " . $metaJurusan[$kategoriDominan]['karakter'] . ". "
            . "Ditambah lagi, adanya kecenderungan minat pendukung pada bidang " . $namaRunnerUp . " (Skor: " . $skor[$kategoriRunnerUp] . "/10) semakin memperkaya kesiapan Anda untuk bersaing di program studi multidisiplin. "
            . "Pilihan ini sangat direkomendasikan untuk menunjang kepuasan akademik dan kesuksesan karir masa depan Anda.";

        $hasil = HasilTesSiswa::create([
            'siswa_id' => Auth::guard('siswa')->id(),
            'jawaban_detail' => $detailJawaban,
            'skor_kategori' => $skor,
            'rekomendasi_jurusan' => $rekomendasiJurusan,
            'daftar_prodi' => $daftarProdi,
            'alasan_kecocokan' => $alasanKecocokan,
        ]);

        return redirect()->route('siswa.tes-minat.show', $hasil->id)->with('success', 'Hasil Tes Bakat & Minat Kuliah Anda telah selesai dianalisis!');
    }

    public function show(string $id)
    {
        $siswaId = Auth::guard('siswa')->id();
        $hasil = HasilTesSiswa::where('id', $id)
            ->where('siswa_id', $siswaId)
            ->firstOrFail();

        return view('siswa.v_tes_minat.show', [
            'judul' => 'Hasil Evaluasi Bakat & Minat',
            'hasil' => $hasil,
        ]);
    }
}
