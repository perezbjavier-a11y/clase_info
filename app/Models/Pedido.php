<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'cliente_id',
        'total',
        'fecha',
        'estatus',
    ];

    //un pedido pertenece a un cliente
    public function cliente()
    {
        return $this->belongsTo(cliente::class);
    }


    //un Pedido tiene muchos PedidoDetalle
    public function pedidoDetalle()
    {
        return $this->hasMany(PedidoDetalle::class);
    }
}
