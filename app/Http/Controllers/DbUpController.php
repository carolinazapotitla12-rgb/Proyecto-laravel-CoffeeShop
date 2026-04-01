<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Edad;
use App\Models\Cliente;
use App\Servicios\ServicioOrden;
use App\Models\Ocupacion;
use App\Models\FormaPago;
use App\Models\Producto;
use App\Models\Extra;

use Faker\Factory as Faker;
use Illuminate\Support\Arr;

class DbUpController extends Controller
{
    var $generos = array('Hombre', 'Mujer', 'Sin definir');
    var $canales = array('WEB', 'APP', 'KIOSCO', 'TIENDA');
    var $tamanios = array('Chico', 'Mediano', 'Grande', 'Venti');
    function cliente()
    {
        $faker = Faker::create();
        $edades = Edad::all();
        $ocupaciones = Ocupacion::all();
        for ($i = 1; $i <= 100; $i++) {
            $usuario = new Usuario();
            $usuario->email = $faker->email;
            $usuario->password = bcrypt('123456');
            $usuario->idrol = 2;
            $usuario->save();


            $nombre = $faker->name;
            $apellido = $faker->lastname;

            $cliente = new Cliente();
            $cliente->idusuario = $usuario->id;
            $cliente->nombre = $nombre . ' ' . $apellido;
            $cliente->genero = $faker->randomElement($this->generos);
            $cliente->idedad = $edades->random()->id;
            $cliente->idocupacion = $ocupaciones->random()->id;
            $cliente->fecha_registro = $faker->datetimeBetween('-1 year', 'now'); //Agarra el metodo de faker 'datetimebetween y esto significa que agarre una fecha entre el año pasado a la fecha de ahora y lo ponga aleatoriamente
            $cliente->save();
        }
    }

    function orden()
    {
        $servicio = new ServicioOrden();
        $faker = Faker::create();
        $clientes = Cliente::all();
        $formas_pago = FormaPago::all();
        $productos = Producto::all();
        $extras = Extra::all();
        for ($i = 1; $i <= 10; $i++) {
            $x = new \StdClass();
            $x->canal = $faker->randomElement($this->canales);
            $x->fecha = $faker->dateTimeBetween($startDate = '-1 year', $endDate = 'now');
            $x->idcliente = $clientes->random()->id;
            $x->idforma_pago = $formas_pago->random()->id;
            $x->productos = array();
            //dame un numero aleatorio que representa el numero de productos que va a tener la orden
            $num_productos = $faker->numberBetween(1, count($productos));
            $lista_productos = $productos->random($num_productos);




            foreach ($lista_productos as $p1) {

                $extra = [];

                // numero aleatorio de extras para ESTE producto
                $num_extras = $faker->numberBetween(0, 4); //count($extras) numero de extras que pueden ser del 0 al 4

                if ($num_extras > 0) {
                    $lista_extra = $extras->random($num_extras)->all();

                    foreach ($lista_extra as $ext) {
                        $cant_extra = $faker->numberBetween(1, 4);//numero de la cantidad de los extras, el minimo puede ser 1 y el maximo 4
                        $extra[] = [
                            "id" => $ext->id,
                            "cantidad" => $cant_extra,
                            "precio" => $ext->precio * $cant_extra
                        ];
                    }
                }

                $x->productos[] = [
                    "id" => $p1->id,
                    "cantidad" => $faker->numberBetween(1, 5),
                    "precio" => $p1->precio,
                    "tamanio" => $faker->randomElement($this->tamanios),
                    "extras" => $extra
                ];
            }
            $servicio->registrar($x);
        }
    }
}
