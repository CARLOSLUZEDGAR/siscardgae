<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PersonalLicencia extends Model
{
    protected $table = 'personal_licencias';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id', 
        'token_id',
        'id_personal', 
        'id_categoria', 
        'id_entidad', 
        'id_grado', 
        'id_licencia', 
        'id_habilitacion', 
        'id_comp_linguistica', 
        'observacion', 
        'fecha_emision', 
        'fecha_expiracion', 
        'lic_digital',
        'fecha_online',
        'fecha_offline',
        'estado', 
        'sysuser'
    ];
    protected $casts = [
        'id_habilitacion' => 'array',
    ];
}
