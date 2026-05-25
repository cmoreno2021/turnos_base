<?php

namespace App;

use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Caffeinated\Shinobi\Traits\ShinobiTrait;


class Usuarios extends Authenticatable
{
    use SoftDeletes;
    use Notifiable;
    use ShinobiTrait;

    protected $connection = 'mysql';
    protected $table = 'usuarios';

    public $primaryKey = 'id_usuario';

    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'usuario',
        'password',
        'nombre',
        'dependencia_id',
        'id_organismo'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    public function boxes(){
        return $this->belongsToMany('App\Boxes', 'boxes-usuarios', 'id_usuario', 'id_box')->withTrashed();
    }

    public function organismo(){
        return $this->belongsTo('App\Organismos', 'id_organismo', 'id_organismo')->withTrashed();
    }
}
