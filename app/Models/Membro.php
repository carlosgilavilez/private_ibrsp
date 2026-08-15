<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Membro extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'users'; // Asumiendo que los miembros están en la tabla 'users'

    /**
     * Get the formatted birthday attribute.
     *
     * Tries to parse 'd/M' (e.g., 25/Jan) then 'd/m' (e.g., 25/01).
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function aniversarioFormatado(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                $aniversario = $attributes['aniversario'];
                if (empty($aniversario)) {
                    return null;
                }

                try {
                    // Intenta parsear con formato de mes textual (ej. 25/Jan)
                    return Carbon::createFromFormat('d/M', $aniversario)->format('d/m');
                } catch (\Exception $e) {
                    // Si falla, devuelve el string original para evitar errores y permitir otros formatos.
                    // Carbon::parse puede manejar 'd/m' (25/01) por sí solo.
                    return Carbon::parse($aniversario)->format('d/m');
                }
            }
        );
    }
}