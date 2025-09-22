<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
// listas blancas
    protected $fillable = [
    'negocios_id', 'nombre', 'eslogan', 'descripcion',
    'color_pri', 'color_sec', 'color_tex', 'color_tex2',
    'logo_p', 'logo_p2', 'favicon', 'duracion_min', 'anticipacion_min',
    'horario_atencion_i', 'horario_atencion_f', 'dias_ate', 'maximo_cita',
    'titulo', 'subtitulo', 'mensaje_bienve', 'mensaje_confirma', 'texto',
    'facebook', 'instagram', 'whatsapp', 'mostrar_redes', 'acepta_efecti',
    'acepta_tarjeta', 'acepta_transfe', 'acepta_pago', 'texto_extra',
    'mostrar_precio', 'requiere_corre', 'permite_can', 'horas_limite',
    'configuracion_ex'
];

protected $allowIncluded = [
    'business'
];

protected $allowFilter = ['nombre', 'eslogan', 'descripcion', 'color_pri'];

    /** @use HasFactory<\Database\Factories\CustomizationFactory> */
    use HasFactory;

    //relacion uno a muchos con customizations
    public function customizations(){
        return $this -> belongsTo('App\Models\Customization');
    }
}
