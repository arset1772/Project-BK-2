<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $username
 * @property string $password
 * @property string $nama
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\JadwalKonseling[] $jadwalKonseling
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\LogbookKonseling[] $logbookKonseling
 */
class GuruBk extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'guru_bks';

    protected $fillable = [
        'username',
        'password',
        'nama',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function jadwalKonseling()
    {
        return $this->hasMany(JadwalKonseling::class, 'guru_bk_id');
    }

    public function logbookKonseling()
    {
        return $this->hasMany(LogbookKonseling::class, 'guru_bk_id');
    }

    public function pesanKonseling()
    {
        return $this->hasMany(PesanKonseling::class, 'guru_bk_id');
    }
}
