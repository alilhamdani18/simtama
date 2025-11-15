<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanTamu extends Model
{
    /** @use HasFactory<\Database\Factories\LaporanTamuFactory> */
    use HasFactory;

    protected $table = 'laporan_tamu';

    protected $fillable = [
        'date',
        'santri_id',
        'wali_santri_id',
        'note',
        'image'
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function wali_santri()
    {
        return $this->belongsTo(WaliSantri::class);
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value ? asset('storage/' . $value) : null,
        );
    }
}
