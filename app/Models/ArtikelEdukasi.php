<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $judul
 * @property string $konten
 * @property string $penulis
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class ArtikelEdukasi extends Model
{
    use HasFactory;

    protected $table = 'artikel_edukasis';

    protected $fillable = [
        'judul',
        'konten',
        'penulis',
    ];
}
