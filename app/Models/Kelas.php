<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas'; // kita kunci nama tabelnya biar nggak error
    protected $guarded = [];    // ini biar semua kolom bisa diisi
}