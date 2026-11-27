<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $nisn
 * @property string $nama_lengkap
 * @property string $kelas
 * @property string $password_pin
 * @property string|null $no_wa
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\HasilTesSiswa[] $hasilTes
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\LaporanSiswa[] $laporan
 * @property \Illuminate\Database\Eloquent\Collection|\App\Models\JadwalKonseling[] $jadwalKonseling
 */
class Siswa extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'siswas';

    protected $fillable = [
        'nisn',
        'nama_lengkap',
        'kelas',
        'password_pin',
        'no_wa',
    ];

    protected $hidden = [
        'password_pin',
        'remember_token',
    ];

    public function getAuthPassword()
    {
        return $this->password_pin;
    }

    public function hasilTes()
    {
        return $this->hasMany(HasilTesSiswa::class, 'siswa_id');
    }

    public function laporan()
    {
        return $this->hasMany(LaporanSiswa::class, 'siswa_id');
    }

    public function jadwalKonseling()
    {
        return $this->hasMany(JadwalKonseling::class, 'siswa_id');
    }

    public function pesanKonseling()
    {
        return $this->hasMany(PesanKonseling::class, 'siswa_id');
    }
}
