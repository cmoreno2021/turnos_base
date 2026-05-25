<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Boxes extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'boxes';

    public $primaryKey = 'id_box';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'nombre',
        'id_organismo',
        'dias_atencion',
        'hora_inicio',
        'hora_fin',
        'intervalo',
        'solicitar_hoy',
    ];

    public function organismo(){
        return $this->belongsTo('App\Organismos', 'id_organismo', 'id_organismo')->withTrashed();
    }

    public function usuarios(){
        return $this->belongsToMany('App\Usuarios', 'boxes-usuarios', 'id_box', 'id_usuario')->withTrashed();
    }

    public function tramites(){
        return $this->belongsToMany('App\Tramites', 'boxes-tramites', 'id_box', 'id_tramite')->withTrashed();
    }
}
