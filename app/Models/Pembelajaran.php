<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Guru;

class Pembelajaran extends Model
{
    use HasFactory;

     protected $table = 'pembelajaran';

    protected $fillable = [
        'nama_Pelajaran',
        'guru_id',
        'kelas',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
