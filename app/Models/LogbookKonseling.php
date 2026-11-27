<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $jadwal_konseling_id
 * @property int $guru_bk_id
 * @property string $catatan_rahasia_guru
 * @property string|null $tindak_lanjut
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \App\Models\JadwalKonseling $jadwalKonseling
 * @property \App\Models\GuruBk $guruBk
 */
class LogbookKonseling extends Model
{
    use HasFactory;

    protected $table = 'logbook_konselings';

    protected $fillable = [
        'jadwal_konseling_id',
        'guru_bk_id',
        'catatan_rahasia_guru',
        'tindak_lanjut',
    ];

    public function jadwalKonseling()
    {
        return $this->belongsTo(JadwalKonseling::class, 'jadwal_konseling_id');
    }

    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }
}
