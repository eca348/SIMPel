<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $fillable = [
        'user_id',
        'mata_pelajaran_id',
        'kategori_id',
        'judul_materi',
        'deskripsi',
        'file_materi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}