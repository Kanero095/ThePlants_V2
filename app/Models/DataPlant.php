<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataPlant extends Model
{
    use HasFactory;

    protected $fillable=[
        'penulis',
        'emailpenulis',
        'kontakpenulis',
        'namatanaman',
        'namalatin',
        'klasifikasi',
        'kategori',
        'gambar',
        'habitat',
        'lokasi',
        'description'
    ];
}
