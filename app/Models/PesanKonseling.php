<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PesanKonseling extends Model
{
    use HasFactory;

    protected $table = 'pesan_konselings';

    protected $fillable = [
        'siswa_id',
        'guru_bk_id',
        'pengirim',
        'isi_pesan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function guruBk()
    {
        return $this->belongsTo(GuruBk::class, 'guru_bk_id');
    }
}
