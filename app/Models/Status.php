<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{

    //LISTAS BLANCAS
    protected $fillable = [
    'nombre',
    'descripcion',
    'grupo',
];



    /** @use HasFactory<\Database\Factories\StatusFactory> */
    use HasFactory;

    //relacion uno a muchos con plans
    public function plans(){
        return $this -> hasMany('App\Models\Plan');
    }

    //relacion uno a muchos con category
    public function categories(){
        return $this -> hasMany('App\Models\Category');
    }

    //relacion uno a muchos con role
    public function roles(){
        return $this -> hasMany('App\Models\Role');
    }

    //relacion uno a muchos con business
    public function businesses(){
        return $this -> hasMany('App\Models\Business');
    }

    //relacion uno a muchos con user
    public function users(){
    return $this -> hasMany('App\Models\User');
    }

    //relacion uno a muchos con services
    public function services(){
        return $this -> hasMany('App\Models\Service');
    }

     //relacion uno a muchos con Appointment
    public function appointments(){
    return $this -> hasMany('App\Models\Appointment');
    }



    public function scopeIncluded(Builder $query)
    {
        if (empty($this->allowIncluded) || empty(request('included'))) { // validamos que la lista blanca y la variable included enviada a travez de HTTP no este en vacia.
            return;
        }


        // return request('included');

        $relations  = explode(',', request('included')); //['posts','relation2']//recuperamos el valor de la variable included y separa sus valores por una coma

         //return $relations;


        $allowIncluded = collect($this->allowIncluded); //colocamos en una colecion lo que tiene $allowIncluded en este caso = ['posts','posts.user']

        foreach ($relations as $key => $relationship) { //recorremos el array de relaciones

            if (!$allowIncluded->contains($relationship)) {
                unset($relations[$key]);
            }
        }

       // return $relations;

        $query->with($relations); //se ejecuta el query con lo que tiene $relations en ultimas es el valor en la url de included

    }

    public function scopeFilter(Builder $query)
    {

        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');

        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {

            if ($allowFilter->contains($filter)) {

                $query->where($filter, 'LIKE', '%' . $value . '%');//nos retorna todos los registros que conincidad, asi sea en una porcion del texto
            }
        }

    }
}


