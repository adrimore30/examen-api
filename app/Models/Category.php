<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
        protected $fillable = ['nombre', 'abreviat', 'descripcion', 'grupo', 'estados_id'];

    protected $allowIncluded = [
        'status',
        'businesses',
        'services'
    ];

    protected $allowFilter = ['nombre', 'abreviat', 'descripcion', 'grupo'];

    
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;

     //relacion uno a muchos con status
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }

    //relacion uno a muchos con business
    public function businesses(){
        return $this -> hasMany('App\Models\Business');
    }

    //relacion uno a muchos con services
    public function services(){
        return $this -> hasMany('App\Models\Service');
    }
}
