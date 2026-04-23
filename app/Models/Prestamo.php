<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    // Estos son los campos que la rúbrica pide para poder guardar
    protected $fillable = [
        'libro_id', 
        'user_id', 
        'fecha_prestamo', 
        'fecha_devolucion'
    ];

    // Relación: Un préstamo pertenece a un libro
    public function libro() {
        return $this->belongsTo(Libro::class);
    }

    // Relación: Un préstamo pertenece a un usuario
    public function usuario() {
        return $this->belongsTo(User::class, 'user_id');
    }
}