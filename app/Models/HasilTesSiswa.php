<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $siswa_id
 * @property array $jawaban_detail
 * @property array $skor_kategori
 * @property string $rekomendasi_jurusan
 * @property string $daftar_prodi
 * @property string $alasan_kecocokan
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \App\Models\Siswa $siswa
 */
class HasilTesSiswa extends Model
{
    use HasFactory;

    protected $table = 'hasil_tes_siswas';

    protected $fillable = [
        'siswa_id',
        'jawaban_detail',
        'skor_kategori',
        'rekomendasi_jurusan',
        'daftar_prodi',
        'alasan_kecocokan',
    ];

    protected $casts = [
        'jawaban_detail' => 'array',
        'skor_kategori' => 'array',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
