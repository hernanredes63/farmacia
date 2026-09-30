<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lote extends Model
{
    protected $fillable = ['medicamento_id', 'codigo_lote', 'fecha_vencimiento', 'cantidad_inicial', 'cantidad_actual', 'precio_compra', 'precio_venta'];

    protected $casts = [
        'fecha_vencimiento' => 'date',
    ];

    public function medicamento(): BelongsTo
    {
        return $this->belongsTo(Medicamento::class);
    }

    public function ventaItems(): HasMany
    {
        return $this->hasMany(VentaItem::class);
    }
}
