<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;

    protected $table = 'productos';

    protected $fillable = [
        'sku',
        'nombre',
        'precio',
        'es_promocion',
        'inventario',
        'fecha_inicio_promocion',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'es_promocion' => 'boolean',
            'fecha_inicio_promocion' => 'datetime',
        ];
    }

    public function proveedores(): BelongsToMany
    {
        return $this->belongsToMany(
            Proveedor::class,
            'productos_proveedores',
            'producto_id',
            'proveedor_id'
        );
    }

    public function evaluarPromocion(): bool
    {
        if ($this->es_promocion) {
            return false;
        }

        if ($this->created_at->lte(now()->subDays(30))) {
            $this->update([
                'es_promocion' => true,
                'fecha_inicio_promocion' => now(),
            ]);
            return true;
        }

        return false;
    }
}
