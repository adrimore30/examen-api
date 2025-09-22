<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{

    protected $fillable = [
    'nota', 'fecha', 'usuarios_id', 'negocios_id',
    'estados_id', 'services_id', 'fecha_fin', 'descripcion_cancel'
];

protected $allowIncluded = [
    'status',
    'user',
    'business',
    'service'
];

protected $allowFilter = ['nota', 'fecha', 'fecha_fin'];


    /** @use HasFactory<\Database\Factories\AppointmentFactory> */
    use HasFactory;

     //relacion uno a muchos con usuarios
    public function users(){
        return $this -> belongsTo('App\Models\User');
    }
    //relacion uno a muchos con status
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }

    //relacion uno a muchos con services
    public function services(){
        return $this -> belongsTo('App\Models\Sevice');
    }

     //relacion uno a muchos con busignes
    public function businesses(){
        return $this -> belongsTo('App\Models\Business');
    }
}
