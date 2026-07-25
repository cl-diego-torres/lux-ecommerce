<?php

class Pedido
{
    public function crearPedido($cliente, $productos)
    {
        return [
            "cliente" => $cliente,
            "productos" => $productos,
            "estado" => "Pendiente"
        ];
    }
}