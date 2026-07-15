<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang diizinkan untuk diisi datanya
    protected $fillable = [
        'title',
        'content',
        'status',
    ];
}