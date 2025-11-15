<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaliSantri extends Model
{
    /** @use HasFactory<\Database\Factories\WaliSantriFactory> */
    use HasFactory;


    protected $table = 'wali_santri';

    protected $fillable = [
        'name',
        'relation',
        'address',
        'contact',
        'santri_id',
        'image',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function image(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value ? asset('storage/' . $value) : null,
        );
    }
}
