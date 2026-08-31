<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    use HasFactory;

    protected $fillable = ['gejala_id', 'teks_pertanyaan', 'ikon_visual', 'bobot_nilai'];

    public function gejala()
    {
        return $this->belongsTo(GejalaVariabel::class, 'gejala_id');
    }
}
