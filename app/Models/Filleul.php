<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filleul extends Model
{
    use HasFactory;

    protected $table = 'filleul';

    public function parrain()
{
    return $this->belongsTo(Parrain::class, 'parrain_id', 'id');
}


}
