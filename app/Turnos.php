<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Turnos extends Model
{
    use SoftDeletes;

    protected $connection = 'mysql';
    protected $table = 'turnos';

    public $primaryKey = 'id_turno';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'fechaHora',
        'dni',
        'apellido',
        'nombre',
        'telefono',
        'email',
        'id_tramite',
        'id_box',
        'atendido',
        'id_organismo'
    ];

    public function box(){
        return $this->belongsTo('App\Boxes', 'id_box', 'id_box')->withTrashed();
    }

    public function tramite(){
        return $this->belongsTo('App\Tramites', 'id_tramite', 'id_tramite')->withTrashed();
    }
    
    public function organismo(){
        return $this->belongsTo('App\Organismos', 'id_organismo', 'id_organismo')->withTrashed();
    }
}
