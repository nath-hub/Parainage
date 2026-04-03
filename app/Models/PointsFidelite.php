<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointsFidelite extends Model
{
    use HasFactory;

    protected $table = 'points_fidelite';


    public function parrain()
{
    return $this->belongsTo(Parrain::class, 'parrain_id', 'id');
}

public function filleul()
{
    return $this->belongsTo(Filleul::class, 'filleul_id', 'id');
}
}
