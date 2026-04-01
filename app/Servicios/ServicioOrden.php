<?php

namespace App\Servicios;

use App\Models\Orden;
use App\Models\Producto;
use App\Models\DetalleOrden;
use App\Models\ExtraOrden;



class ServicioOrden 
{
    //function registrar($productos,$canal,$idcanal,$idcliente,$idvendedor,$idforma_pago){
    function registrar($objeto){
        $orden=new Orden();

        if(isset($objeto->fecha))
            $orden->fecha=$objeto->fecha;
        else
            $orden->fecha=hoy();

        $orden->status=1;
        $orden->total=0;
        $orden->num_productos=0;


        if(isset($objeto->canal))
            $orden->canal=$objeto->canal;
        else
            $orden->canal='WEB';


        if(isset($objeto->idcliente))
        $orden->idcliente=$objeto->idcliente;
        else
        $orden->idcliente=0;


        if(isset($objeto->idvendedor))
        $orden->idvendedor=$objeto->idvendedor;
        else
        $orden->idvendedor=0;

        if(isset($objeto->idforma_pago))
        $orden->idforma_pago=$objeto->idforma_pago;
        else
        $orden->idforma_pago=2;

        $orden->save();

        $total=0;
        $num_productos=0;

        foreach($objeto->productos as $elemento){
            $detalle=new DetalleOrden();
            $detalle->idorden=$orden->id;
            $detalle->idproducto=$elemento['id'];
            
            if(isset($elemento['cantidad']))
                $detalle->cantidad=$elemento['cantidad'];
            else
                $detalle->cantidad=1;
            
            $detalle->precio=$elemento['precio'];
            
            if(isset($elemento['iddescuento']))
                $detalle->iddescuento=$elemento['iddescuento'];
            else
                $detalle->iddescuento=0;

            $detalle->idtamanio=$elemento['tamanio'];
            $detalle->save();

            $total=$total+($detalle->precio*$detalle->cantidad);
            $num_productos=$num_productos+$detalle->cantidad;

            foreach($elemento['extras'] as $extra){
                $extra_o=new ExtraOrden();
                $extra_o->iddetalle_orden=$detalle->id;
                $extra_o->idextra=$extra['id'];
                
                if(isset($extra['cantidad']))
                    $extra_o->cantidad=$extra['cantidad'];
                else
                    $extra_o->cantidad=1;

                $extra_o->precio=$extra['precio'];
                $extra_o->save();
                $total=$total+($extra_o->precio*$extra_o->cantidad);

            }

            }

        $orden->total=$total;
        $orden->num_productos=$num_productos;

        
        $orden->save();
    }
}
