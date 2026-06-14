<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use SoftDeletes;

    public const ESTATUS_ACTIVO = 'activo';

    public const ESTATUS_INACTIVO = 'inactivo';

    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'direccion',
        'estatus',
    ];

    protected function casts(): array
    {
        return [
            'estatus' => 'string',
        ];
    }

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(
            Producto::class,
            'productos_proveedores',
            'proveedor_id',
            'producto_id'
        );
    }
}
