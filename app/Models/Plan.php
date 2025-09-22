<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $allowIncluded = [
    'status',
    'businesses'
];

    /** @use HasFactory<\Database\Factories\PlanFactory> */
    use HasFactory;

    //relacion uno a muchos con STATUS
    public function statuses(){
        return $this -> belongsTo('App\Models\Status');
    }

    //relacion uno a muchos con business
    public function businesses(){
        return $this -> hasMany('App\Models\Business');
    }
}
