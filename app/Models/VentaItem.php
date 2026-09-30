<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VentaItem extends Model
{
    protected $fillable = ['venta_id', 'lote_id', 'cantidad', 'precio_unitario', 'subtotal'];

    public function venta(): BelongsTo
    {
        return $this->belongsTo(Venta::class);
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class);
    }
}
