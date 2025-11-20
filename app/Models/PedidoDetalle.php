<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoDetalle extends Model
{
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'nombre',
        'cantidad',
        'subtotal',
    ];
    //un pedidodetalle pertenece a un pedido
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    //un Producto Pertenece a un pedidodetalle
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

}
