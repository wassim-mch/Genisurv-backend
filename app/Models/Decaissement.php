<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Decaissement extends Model
{
    use SoftDeletes;

    protected $fillable = ['caisse_id', 'user_id', 'justificatif_id', 'montant', 'designation', 'observation'];

    public function caisse()
    {
        return $this->belongsTo(Caisse::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function justificatif()
    {
        return $this->belongsTo(Justificatif::class );
    }
}
