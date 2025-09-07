<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    /** 
     * Dados que podem ser preenchidos através de form cadastro
     */
    protected $fillable = [
        'nome',
        'identificador',
        'data_resgate'
    ];
}
