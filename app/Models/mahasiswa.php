<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = ['nama','npm','email','foto', 'dosen_id'];

    public function proyek()
    {
        return $this->hasOne(Proyek::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
