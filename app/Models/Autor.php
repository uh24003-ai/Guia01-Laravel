<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $table = 'autores';

    protected $fillable = ['nombre', 'nacionalidad'];

    // Un autor puede tener muchos libros (Relación 1:N que pide la rúbrica)
    public function libros() {
        return $this->hasMany(Libro::class);
    }
}