<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
        protected $fillable = ['nombre', 'descripcion', 'estados_id'];

    protected $allowIncluded = [
        'status',
        'users'
    ];

    protected $allowFilter = ['nombre', 'descripcion'];


    /** @use HasFactory<\Database\Factories\RoleFactory> */
    use HasFactory;

     //relacion uno a muchos con status
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }
    //relacion uno a muchos con user
    public function users(){
    return $this -> hasMany('App\Models\User');
    }
}
