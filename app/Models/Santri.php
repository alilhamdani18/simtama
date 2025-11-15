<?php

namespace App\Models;

use Attribute;
use Illuminate\Database\Eloquent\Casts\Attribute as CastsAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $table = 'santri';

    protected $fillable = [
        'image',
        'name',
        'address',
        'gender',
        'class',
        'birth',
        // 'parent_name',
        // 'parent_contact',
    ];



    public function wali_santri()
    {
        return $this->hasMany(WaliSantri::class);
    }



    protected function image(): CastsAttribute
    {
        return CastsAttribute::make(
            get: fn($value) => $value ? asset('storage/' . $value) : null,
        );
    }
}
