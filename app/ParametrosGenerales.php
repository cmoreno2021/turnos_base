<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ParametrosGenerales extends Model
{
    protected $connection = 'mysql';
    protected $table = 'parametros_generales';

    public $primaryKey = 'id_parametro_general';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'slug',
        'valor',
        'descripcion',
        'id_organismo'
    ];
}
