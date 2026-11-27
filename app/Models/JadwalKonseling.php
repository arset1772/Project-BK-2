<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $siswa_id
 * @property int $guru_bk_id
 * @property \Carbon\Carbon $tanggal_sesi
 * @property string $jam_sesi
 * @property string $pengaju
 * @property string $catatan
 * @property string $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \App\Models\Siswa $siswa
 * @property \App\Models\GuruBk $guruBk
 * @property \App\Models\LogbookKonseling|null $logbook
 */
class JadwalKonseling extends Model
{
    use HasFactory;

    protected $table = 'jadwal_konselings';

    protected $fillable = [
        'siswa_id',
        'guru_bk_id',
        'tanggal_sesi',
        'jam_sesi',
        'pengaju',
        'catatan',
        'status',
    ];

    protected $casts = [
        'tanggal_sesi' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }

    public function logbook()
    {
        return $this->hasOne(LogbookKonseling::class, 'jadwal_konseling_id');
    }
}
