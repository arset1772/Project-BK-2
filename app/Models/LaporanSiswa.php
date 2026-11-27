<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int|null $siswa_id
 * @property bool $is_anonim
 * @property string $kategori_masalah
 * @property string $deskripsi
 * @property string $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \App\Models\Siswa|null $siswa
 */
class LaporanSiswa extends Model
{
    use HasFactory;

    protected $table = 'laporan_siswas';

    protected $fillable = [
        'siswa_id',
        'is_anonim',
        'kategori_masalah',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
