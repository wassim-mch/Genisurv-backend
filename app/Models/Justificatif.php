<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Justificatif extends Model
{
    use SoftDeletes;

    protected $fillable = [ 'file_path', 'type_justif', 'etat_justif'];

    public function decaissement()
    {
        return $this->belongsTo(Decaissement::class);
    }
}
