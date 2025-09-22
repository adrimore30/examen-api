<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
    'nit', 'nombre', 'direccion', 'telefono',
    'estados_id', 'tipo_servicio_id', 'planes_id'
];

protected $allowIncluded = [
    'status',
    'plan',
    'categories',
    'services',
    'agendas',
    'users',
    'appointments',
    'customizations'
];

protected $allowFilter = ['nit', 'nombre', 'direccion', 'telefono'];


    /** @use HasFactory<\Database\Factories\BusinessFactory> */
    use HasFactory;

    
     //relacion uno a muchos con status
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }

    //relacion uno a muchos con category
    public function categories(){
        return $this -> belongsTo('App\Models\Category');
    }

    //relacion uno a muchos con plans
    public function plans(){
        return $this -> belongsTo('App\Models\Plan');
    }

    //relacion uno a muchos con user
    public function users(){
    return $this -> hasMany('App\Models\User');
    }
   
     //relacion uno a muchos con agendas
    public function agendas(){
    return $this -> hasMany('App\Models\Agenda');
    }

    //relacion uno a muchos con services
    public function services(){
        return $this -> hasMany('App\Models\Service');
    }

     //relacion uno a muchos con customizations
    public function customizations(){
    return $this -> hasMany('App\Models\Customization');
    }

    //relacion uno a muchos con customizations
    public function businesses(){
    return $this -> hasMany('App\Models\Business');
    }
}
