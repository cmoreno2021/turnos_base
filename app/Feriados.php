<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Feriados extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'feriados';

    public $primaryKey = 'id_feriado';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'fecha',
        'descripcion',
        'id_organismo'
    ];
}
