<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    public function pedido()
{
    return $this->belongsTo(Pedido::class);
}

    protected $fillable = [
        'pedido_id',
        'monto',
        'metodoPago',
        'estadoPago',
    ];
}
//hkjhkhkhk