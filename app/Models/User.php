<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{

    protected $fillable = [
    'nombres', 'apellidos', 'email', 'nacimiento', 'genero', 'clave',
    'tipo_identificacion', 'identifica', 'celular', 'telefono', 'direccion',
    'terminos_cond', 'estados_id', 'roles_id', 'negocios_id'
];

protected $allowIncluded = [
    'status',
    'role',
    'business',
    'appointments',
    'agendas'
];

protected $allowFilter = ['nombres', 'apellidos', 'email', 'celular', 'telefono'];


    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    
     //relacion uno a muchos con status
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }

    //relacion uno a muchos con category
    public function roles(){
        return $this -> belongsTo('App\Models\Role');
    }

    //relacion uno a muchos con plans
    public function businesses(){
        return $this -> belongsTo('App\Models\Business');
    }

    //relacion uno a muchos con agendas
    public function agendas(){
    return $this -> hasMany('App\Models\Agenda');
    }

    //relacion uno a muchos con Appointment
    public function appointments(){
    return $this -> hasMany('App\Models\Appointment');
    }
}
