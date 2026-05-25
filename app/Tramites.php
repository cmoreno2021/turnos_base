<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tramites extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'tramites';

    public $primaryKey = 'id_tramite';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'nombre',
        'descripcion',
        'id_organismo'
    ];
}
