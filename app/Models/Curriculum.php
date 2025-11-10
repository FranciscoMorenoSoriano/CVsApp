<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    protected $table = 'curriculum';
    
    protected $fillable = ['nombre', 'apellidos', 'telefono', 'correo', 'fecha_nacimiento', 'nota_media', 'experiencia', 'formacion', 'habilidades', 'fotografia'];

    function getPath() {
        $path =url( '/assets/img/default.jpg');
        if ($this->fotografia != null) {
            $path = url('storage/' .  $this->fotografia);
        }
        return $path;
}
}