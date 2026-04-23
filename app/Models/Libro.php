<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';

    protected $fillable = ['titulo', 'anio_publicacion', 'autor_id', 'categoria_id'];

    // Un libro pertenece a un Autor
    public function autor() {
        return $this->belongsTo(Autor::class);
    }

    // Un libro pertenece a una Categoría
    public function categoria() {
        return $this->belongsTo(Categoria::class);
    }
}