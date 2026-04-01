<?php

namespace App\Servicios;

use App\Models\Orden;
use App\Models\Producto;
use App\Models\DetalleOrden;
use App\Models\ExtraOrden;
use Illuminate\Support\Facades\DB;



class ServicioKPI
{
    /* 
    K key
    P performance
    I Indicador
     */

    /*
    Consulta base es

    SELECT SUM(orden.total)
    FROM orden
    WHERE fecha>=DATE_SUB(now(), INTERVAL 3 MONTH) 
    ORDER by fecha DESC
     */
    function total_ventas($objeto)
    {
        if (!isset($objeto->tendencias)) {
            $objeto->tendencias = false;
        }

        if (!isset($objeto->idproducto)) {
            $objeto->idproducto = 0;
        }
        //1. definir la consulta base
        $consulta = DB::table('orden')
            ->select(
                DB::RAW("sum(detalle_orden.precio*detalle_orden.cantidad) as total")
            )
            ->join('detalle_orden', 'detalle_orden.idorden', '=', 'orden.id')
            ->join('producto', 'detalle_orden.idproducto', '=', 'producto.id')
            ->whereRaw("fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)");
        //2. Configurar la consulta base
        if ($objeto->tendencias) {
            $consulta->addSelect(DB::RAW("DATE_FORMAT(orden.fecha, '%m-%Y') as fecha"))
                ->groupBy(DB::RAW("DATE_FORMAT(orden.fecha, '%m-%Y')"))

                ->orderByRaw("DATE_FORMAT(orden.fecha, '%m-%Y')");
        }
        if ($objeto->idproducto != 0) {
            $consulta->where('producto.id', $objeto->idproducto);
        }
        //3, Obtener la informacion
        return $consulta->get(); // quiero obtener todo
    }



    /*

    3.-cuanto vendi los ultimos 3 meses para todos los canales
    SELECT orden.canal
    ,SUM(orden.total) as total
    FROM orden
    WHERE orden.fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)
    GROUP BY orden.canal
    ORDER BY SUM(orden.total) 

    */
    function total_ventas_canal($objeto)
    {

        if (!isset($objeto->tendencias)) {
            $objeto->tendencias = false;
        }

        //1.-definir la consulta base
        $consulta = DB::table('orden') //el nombre de la tabla de donde se agarrara esa informacion

            ->select(
                DB::RAW("SUM(orden.total) as total") // se agrega a raw porque sum es un funcion
                ,
                "orden.canal"
            )
            ->whereRaw("fecha>=DATE_SUB(NOW(), INTERVAL 3 MONTH)")
            ->groupBy("orden.canal")
            ->orderByRaw("SUM(orden.total)");

        //2.- configurar la consulta base
        if ($objeto->tendencias) {
            $consulta->addSelect(DB::RAW("DATE_FORMAT(orden.fecha,'%m-%Y') as fecha"))
                ->groupBy(DB::RAW("DATE_FORMAT(orden.fecha,'%m-%Y')"))
                ->orderByRaw("DATE_FORMAT(orden.fecha,'%m-%Y')");
        }

        return $consulta->get();
    }


    /*

    5.-cuanto fueron las ventas por categoria

    SELECT categoria.nombre
        ,SUM(detalle_orden.precio * detalle_orden.cantidad) as total
    FROM orden
    JOIN detalle_orden on detalle_orden.idorden=orden.id
    JOIN producto on detalle_orden.idproducto=producto.id
    JOIN categoria on producto.tipo=categoria.id
    WHERE orden.fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)
    GROUP BY categoria.id
    ORDER BY SUM(detalle_orden.precio * detalle_orden.cantidad)

    */
    function total_ventas_categoria($objeto)
    {
        if (!isset($objeto->idcategoria)) {
            $objeto->idcategoria = 0;
        }


        //1.-definir la consulta base
        $consulta = DB::table('orden') //el nombre de la tabla de donde se agarrara esa informacion
            ->join('detalle_orden', 'detalle_orden.idorden', '=', 'orden.id')
            ->join('producto', 'detalle_orden.idproducto', '=', 'producto.id')
            ->join('categoria', 'producto.tipo', '=', 'categoria.id')
            ->whereRaw('orden.fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)')
            ->groupBy('categoria.id')
            ->select(
                "categoria.nombre",
                "categoria.id",
                DB::raw("SUM(detalle_orden.precio * detalle_orden.cantidad) as total")
            )
            ->orderByRaw('SUM(detalle_orden.precio * detalle_orden.cantidad) desc');
        if ($objeto->idcategoria != 0) {
            $consulta->addSelect(DB::RAW("DATE_FORMAT(orden.fecha,'%m-%Y') as fecha"))
                ->groupBy(DB::RAW("DATE_FORMAT(orden.fecha,'%m-%Y')"))
                // ->where("categoria.id",$objeto->idcategoria)
                ->orderByRaw("DATE_FORMAT(orden.fecha,'%m-%Y')");
        }
        return $consulta->get();
    }




    /*

    7.-cuanto fue mi venta por producto

    SELECT producto.nombre
        ,SUM(detalle_orden.precio * detalle_orden.cantidad) as total
    FROM orden
    JOIN detalle_orden on detalle_orden.idorden=orden.id
    JOIN producto on detalle_orden.idproducto=producto.id
    WHERE orden.fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)
    GROUP BY producto.id
    ORDER BY SUM(detalle_orden.precio * detalle_orden.cantidad)

    */

    function total_ventas_productos($objeto)
    {
        if (!isset($objeto->idproducto)) {
            $objeto->idproducto = 0;
        }


        //1.-definir la consulta base
        $consulta = DB::table('orden') //el nombre de la tabla de donde se agarrara esa informacion
            ->join('detalle_orden', 'detalle_orden.idorden', '=', 'orden.id')
            ->join('producto', 'detalle_orden.idproducto', '=', 'producto.id')
            ->whereRaw('orden.fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)')
            ->groupBy('producto.id')
            ->select(
                "producto.nombre",
                DB::raw("SUM(detalle_orden.precio * detalle_orden.cantidad) as total")
            )
            ->orderByRaw('SUM(detalle_orden.precio * detalle_orden.cantidad) desc');
        if ($objeto->idproducto != 0) {
            $consulta->addSelect(DB::RAW("DATE_FORMAT(orden.fecha,'%m-%Y') as fecha"))
                ->groupBy(DB::RAW("DATE_FORMAT(orden.fecha,'%m-%Y')"))
                ->where("producto.id", $objeto->idproducto)
                ->orderByRaw("DATE_FORMAT(orden.fecha,'%m-%Y')");
        }
        return $consulta->get();
    }


    /*-cuantos clientes hay por genero

        SELECT cliente.genero
        ,COUNT(*) as total
        FROM cliente
        GROUP by cliente.genero */


    function demografico_genero($objeto)
    {
        if (!isset($objeto->idedad))
            $objeto->idedad = 0;
        if (!isset($objeto->idocupacion))
            $objeto->idocupacion = 0;
        $consulta = DB::table('cliente') //el nombre de la tabla de donde se agarrara esa informacion
            ->select(
                'cliente.genero',
                DB::raw("COUNT(*) as total")
            )
            ->groupBy('cliente.genero');

        if ($objeto->idedad != 0) {
            $consulta->where('cliente.idedad', $objeto->idedad);
        }
        if ($objeto->idocupacion != 0) {
            $consulta->where('cliente.idocupacion', $objeto->idocupacion);
        }

        return $consulta->get();
    }




    /*-clasificacion de edades por genero y ocupacion

        SELECT 
        COUNT(*) as total,
        edad.nombre,
        ocupacion.nombre,
        cliente.genero
        FROM cliente
        JOIN edad ON edad.id= cliente.idedad
        JOIN ocupacion on ocupacion.id=cliente.idocupacion
        GROUP BY edad.nombre, cliente.genero,ocupacion.nombre;
        
        
        
        
        SELECT 
        edad.nombre,
        COUNT(*) AS total
        FROM cliente
        JOIN edad 
        ON edad.id = cliente.idedad
        GROUP BY 
        edad.id,
        edad.nombre;
        */


    function demograficos_edades($objeto)
    {
        if (!isset($objeto->genero))
            $objeto->genero = 0;
        if (!isset($objeto->idocupacion))
            $objeto->idocupacion = 0;
        $consulta = DB::table('cliente')
            ->select(
                'edad.nombre',
                DB::RAW("COUNT(*) as total")
            )
            ->join('edad', 'cliente.idedad', '=', 'edad.id')
            ->groupBy('edad.id', 'edad.nombre');
        if ($objeto->genero != 0) {
            $consulta->where('cliente.genero', $objeto->genero);
        }

        if ($objeto->idocupacion != 0) {
            $consulta->where('cliente.idocupacion', $objeto->idocupacion);
        }

        return $consulta->get();
    }

    function total_ventas_productoxgenero($objeto)
    {
        if (!isset($objeto->genero))


            $objeto->genero = 0;
        $consulta = DB::table('orden')
            ->join('detalle_orden', 'detalle_orden.idorden', '=', 'orden.id')
            ->join('producto', 'detalle_orden.idproducto', '=', 'producto.id')
            ->join('cliente', 'orden.idcliente', '=', 'cliente.id')
            ->whereRaw("orden.fecha>=DATE_SUB(now(), INTERVAL 3 MONTH)")
            ->groupBy("producto.id", "producto.nombre")
            ->select(
                "producto.nombre",
                DB::RAW("sum(detalle_orden.precio*detalle_orden.cantidad) as total")

            )
            ->orderByRaw("sum(detalle_orden.precio*detalle_orden.cantidad) desc");

        if ($objeto->genero != 0) {
            $consulta->where('cliente.genero', $objeto->genero);
        }
        return $consulta->get();
    }
}
