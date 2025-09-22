<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{

    protected $fillable = [
    'nombre', 'horarios', 'activo', 'negocios_id', 'usuarios_id'
];

protected $allowIncluded = [
    'user',
    'business',
    'services'
];

protected $allowFilter = ['nombre', 'activo'];

    /** @use HasFactory<\Database\Factories\AgendaFactory> */
    use HasFactory;

    //relacion uno a muchos con plans
    public function businesses(){
        return $this -> belongsTo('App\Models\Business');
    }
    //relacion uno a muchos con plans
    public function users(){
        return $this -> belongsTo('App\Models\User');
    }
}
