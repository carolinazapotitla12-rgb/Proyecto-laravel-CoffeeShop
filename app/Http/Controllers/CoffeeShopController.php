<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Tamanio;
use App\Models\Extra;
use App\Models\CategoriaExtra;
use App\Servicios\ServicioOrden;
use stdClass;

class CoffeeShopController extends Controller
{
    function index()
    {
        $datos = array();
        // $datos['tipos'] = array();
        // $z1 = new \stdClass();
        // $z1->id = 1;
        // $z1->nombre = 'Espresso Drinks';
        // $datos['tipos'][]=$z1;
        
        // $z2 = new \stdClass();
        // $z2->id = 2;
        // $z2->nombre = 'Brewed Coffee';
        // $datos['tipos'][]=$z2;
        
        // $z2 = new \stdClass();
        // $z2->id = 3;
        // $z2->nombre = 'Teas';
        // $datos['tipos'][]=$z2;
        $datos['tipos']=Categoria::all();
        $datos['extras']=Extra::all();
        $datos['categoria_extras']=CategoriaExtra::all();


        return view('punto_venta')->with($datos);
    }

    function productos()
    {
        // $productos = array();
        // $z1 = new \stdClass();
        // $z1->id = 1;
        // $z1->nombre = 'Caramel';
        // $z1->precio = 300;
        // $z1->tipo = 1;
        // $z1->descripcion = 'Adds a rich caramel flavor.';
        // $z1->foto = 'https://lh3.googleusercontent.com/aida-public/AB6AXuATV0sXPYZeKNtRvwH9pQ-c-XpSYdVpsXoMNgD1KAz_9h3Ns6qbOqJ84vemdhlmXrLjy_bP0ERgnlbCvxU7mipgLr5gU486GUYHKg5Gi2_-0gDc1mLppxTCswCW08GX1x_VdwiSP-BBlPoNxSdlXxufehGhIhrhW8LuRA19OlCzZrUdPRCOIiwuR3SQZ-3kL7yh4UdJ7rvYF8u_o05FUn6waLxadstyrQY5C34M2aYqPPWC3WEmRWqjm6F_xfDwpo0vOs6D_kwmLo0';

        // $productos = array();
        // $z2 = new \stdClass();
        // $z2->id = 1;
        // $z2->nombre = 'Vanilla';
        // $z2->precio = 200;
        // $z2->tipo = 2;
        // $z2->descripcion = 'Adds a rich caramel flavor.';
        // $z2->foto = 'https://lh3.googleusercontent.com/aida-public/AB6AXuATV0sXPYZeKNtRvwH9pQ-c-XpSYdVpsXoMNgD1KAz_9h3Ns6qbOqJ84vemdhlmXrLjy_bP0ERgnlbCvxU7mipgLr5gU486GUYHKg5Gi2_-0gDc1mLppxTCswCW08GX1x_VdwiSP-BBlPoNxSdlXxufehGhIhrhW8LuRA19OlCzZrUdPRCOIiwuR3SQZ-3kL7yh4UdJ7rvYF8u_o05FUn6waLxadstyrQY5C34M2aYqPPWC3WEmRWqjm6F_xfDwpo0vOs6D_kwmLo0';


        // $productos[] = $z1;
        // $productos[] = $z2;
        $productos=Producto::all();
        return response()->json($productos);
        //dd($productos);

    }

    function tamanios()
    {
        // $tamanios = array();
        // $z1 = new \stdClass();
        // $z1->id = 1;
        // $z1->nombre = 'Mediano';
        
        // $z2 = new \stdClass();
        // $z2->id = 2;
        // $z2->nombre = 'Large';
        
        // $z3 = new \stdClass();
        // $z3->id = 3;
        // $z3->nombre = 'Venti';
        


        // $tamanios[] = $z1;
        // $tamanios[] = $z2;
        // $tamanios[] = $z3;
        $tamanios=Tamanio::all();

        return response()->json($tamanios);
    }

   function guardar_orden(Request $r){
        //return response()->json($r->all());
       // dd($r->all());
       $context=$r->all();
       //dd($context);
       $servicio=new ServicioOrden();
       $x=new \StdClass();
       $x->productos=$context;
       $x->canal='MOVIL';
       $servicio->registrar($x);

    }

   /* function guardar_orden(Request $r){
    $context = json_decode($r->getContent(), true);

    dd($context);

    $servicio = new ServicioOrden();
    $x = new \StdClass();
    $x->productos = $context;
    $x->canal = 'MOVIL';

    $servicio->registrar($x);
}*/
}
