<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model


{
//listas blancas
    protected $fillable = [
    'abreviat', 'nombre', 'descripcion', 'tiempo_est',
    'tipos_id', 'estados_id', 'negocios_id', 'precio',
    'orden_visual', 'recomendaciones', 'require_cta', 'color_servicio'
];

protected $allowIncluded = [
    'status',
    'category',
    'business',
    'appointments',
    'agendas'
];

protected $allowFilter = ['nombre', 'abreviat', 'descripcion'];

    /** @use HasFactory<\Database\Factories\ServiceFactory> */
    use HasFactory;

     //relacion uno a muchos con categories
    public function categories(){
        return $this -> belongsTo('App\Models\Category');
    }
    //relacion uno a muchos con status
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }

    //relacion uno a muchos con busignes
    public function businesses(){
        return $this -> belongsTo('App\Models\Business');
    }

     //relacion uno a muchos con Appointment
    public function appointments(){
    return $this -> hasMany('App\Models\Appointment');
    }
}
