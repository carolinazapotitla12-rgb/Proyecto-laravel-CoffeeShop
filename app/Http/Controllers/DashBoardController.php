<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Servicios\ServicioKPI;
use App\Models\Categoria;
use App\Models\Edad;
use App\Models\Ocupacion;
use App\Models\Producto;
use Illuminate\Support\Arr;
use stdClass;

class DashBoardController extends Controller
{
   function index()
   {
      $datos = array();
      $datos['canales'] = array('WEB', 'APP', 'KIOSCO', 'TIENDA');
      $datos['categorias'] = Categoria::all();
      $datos['edades'] = Edad::all();
      $datos['ocupaciones'] = Ocupacion::all();
      $datos['productos'] = Producto::all();
      $datos['generos'] = array('Hombre', 'Mujer', 'Sin definir');
      return view('dashboard.index')->with($datos);
   }


   function total_ventas(Request $r)
   {
      $context = $r->all();
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      $info = $servicio->total_ventas($x);
      //dd($info); aqui vemos la informacion en array de total de ventas sin tendecias
      $y = new \StdClass();
      $y->tendencias = true;
      if (isset($context['idproducto'])) {
         $y->idproducto = $context['idproducto'];
      }

      $info2 = $servicio->total_ventas($y);
      //dd($info2); aqui vemos la informacion en array de total de ventas con tendecias
      $resultado = new \stdClass();
      $resultado->total = $info[0]->total;
      $resultado->tendencias = $info2;
      return response()->json($resultado);
   }


   function total_canal()
   {
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      $info = $servicio->total_ventas_canal($x);
      $y = new \StdClass();
      $y->tendencias = true;
      $info2 = $servicio->total_ventas_canal($y);
      $resultado = new \StdClass();
      $resultado->canales = $info;
      $resultado->tendencias = $info2;
      return response()->json($resultado);
      dd($resultado);
   }



   function total_categorias()
   {
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      $info = $servicio->total_ventas_categoria($x);
      $y = new \StdClass();
      $y->idcategoria = 2;
      $info2 = $servicio->total_ventas_categoria($y);
      $resultado = new \StdClass();
      $resultado->top = $info[0];
      $resultado->bottom = $info[count($info) - 1];
      $resultado->categorias = $info;
      $resultado->tendencias = $info2;
      return response()->json($resultado);
      dd($resultado);
   }


   function total_productos()
   {
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      $info = $servicio->total_ventas_productos($x);
      $y = new \StdClass();
      $y->idproducto = 4;
      $info2 = $servicio->total_ventas_productos($y);
      $resultado = new \StdClass();
      $resultado->top = $info[0];
      $resultado->bottom = $info[count($info) - 1];
      $resultado->productos = $info;
      $resultado->tendencias = $info2;
      return response()->json($resultado);
   }

   function demograficos_genero(Request $r)
   {
      //dd($r->all());
      $context = $r->all();
      //dd($r->getContent());
      //dd($context);
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      if (isset($context['idedad'])) {
         $x->idedad = $context['idedad'];
      }
      if (isset($context['idocupacion'])) {
         $x->idocupacion = $context['idocupacion'];
      }
      $resultado = new \StdClass();
      $resultado = $servicio->demografico_genero($x);
      return response()->json($resultado);
   }


   function demograficos_edades(Request $r)
   {
      $context = $r->all();
      //dd($context);
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      if (isset($context['genero'])) {
         $x->genero = $context['genero'];
      }
      if (isset($context['idocupacion'])) {
         $x->idocupacion = $context['idocupacion'];
      }
      $resultado = new \StdClass();
      $resultado = $servicio->demograficos_edades($x);
      //dd($info);
      return response()->json($resultado);
   }


   function total_ventas_productoxgenero(Request $r)
   {

      $context = $r->all();
      $servicio = new ServicioKPI();
      $x = new \StdClass();
      if (isset($context['genero'])) {
         $x->genero = $context['genero'];
      }
      $info = $servicio->total_ventas_productoxgenero($x);
      $resultado = new \StdClass();
      $resultado->idproducto = $info;
      $resultado->tendencias = $info;

      return response()->json($info);
   }
}
