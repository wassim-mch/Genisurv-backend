<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Caisse extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'wilaya_id' ,
        'total_encaissements',
        'total_decaissements',
        'total_alimentations',
        'current_solde',
    ];

    public function wilaya()
    {
        return $this->belongsTo(Wilaya::class);
    }


}
