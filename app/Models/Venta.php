<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends Model
{
    protected $fillable = ['total', 'metodo_pago', 'estado'];

    public function items(): HasMany
    {
        return $this->hasMany(VentaItem::class);
    }
}
