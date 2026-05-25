<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FechasDeshabilitadas extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'fechas_deshabilitadas';

    public $primaryKey = 'id_fecha_deshabilitada';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'fechaHora',
        'descripcion',
        'id_organismo'
    ];
}
