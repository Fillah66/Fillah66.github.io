<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HimpunanFuzzy extends Model
{
    protected $guarded = [];

    public function gejalaVariabel()
    {
        return $this->belongsTo(GejalaVariabel::class, 'gejala_id');
    }
}
