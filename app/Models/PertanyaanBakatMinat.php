<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $pertanyaan
 * @property array $opsi_jawaban
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class PertanyaanBakatMinat extends Model
{
    use HasFactory;

    protected $table = 'pertanyaan_bakat_minats';

    protected $fillable = [
        'pertanyaan',
        'opsi_jawaban',
    ];

    protected $casts = [
        'opsi_jawaban' => 'array',
    ];
}
