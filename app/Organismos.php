<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organismos extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'organismos';

    public $primaryKey = 'id_organismo';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'nombre',
        'descripcion',
        'logo',
        'slug',
    ];
}
