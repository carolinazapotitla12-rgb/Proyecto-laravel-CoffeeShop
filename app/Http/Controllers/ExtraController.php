<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Extra;
//Use App\Models\Categoria;
Use App\Models\CategoriaExtra;

class ExtraController extends Controller
{
    //Tiene la funcion de listar todos  los registros de la tabla
    function index(){
        $datos=array();
        //lee todos los resgistro ::all()
        //$lista=Jugador::all();

        /*
        SELECT 
  extra.id,
  extra.nombre AS extra,
  extra.precio,
  categoria.nombre AS categoria
FROM extra
INNER JOIN categoria
  ON extra.idcategoria = categoria.id;

         */

        //$lista=Extra::join('categoria','extra.idcategoria','=','categoria.id')
        $lista=Extra::join('categoria_extras','categoria_extras.id','=','extra.idcategoria')
                        ->select(
                            'extra.id as extra_id'
                            ,'extra.nombre'
                            ,'extra.precio'
                            ,'categoria_extras.id'
                            ,'extra.idcategoria'
                        )
                        ->get();
        $datos['lista']=$lista; //lista de registro que recupero en la base de datos
        return view('extra.index')->with($datos);
    }

    function formulario($id=0){
        $datos=array();
        $datos['categoria']=CategoriaExtra::all();
        //$datos['edades']=Edad::all();
        // Se hace este if para saber si el formulario va editar o agregar
        // Si es 0 se va Agregar 
        //si es distinto a 0 osea !=0 va a Editar
        if($id!=0) {
            // Recupero la informacion del resgistro a partir del id
            $datos['extra']=Extra::find($id); 
            $datos['operacion']='Editar';
        }
        else {
            // Creo un modelo vacio (se va agenrar un id)
            $datos['extra']=new Extra();
            $datos['operacion']='Agregar';
        }
        //$jugador=Jugador::find($id);
        //$datos['jugador']=Jugador::find($id);
        return view('extra.formulario')->with($datos);
        //$datos['operacion']='';
    }

    //Como este metodo recibe datos de la PETICION entonces es necesario agregar un parametro
    // Esta informacion viene del formulario
    function save(Request $peticion){ 

        //1.-recibir los datos de la peticion
        $context=$peticion->all();

        //2. Leer el archivo del paquete de archivo
        //file('foto'); es el nombre que le dimos en el formulario:  name="foto"
        //$archivo=$peticion->file('foto');
        //dd($archivo);
        
        switch($context['operacion']) {
            case 'Agregar':
            //2.- Inserto el registro en la base de datos usando los datos de la peticion
                $j=new Extra();
                $j->nombre=$context['nombre'];
                $j->idcategoria=$context['idcategoria'];
                $j->precio=$context['precio'];
                //$j->edad=$context['edad'];
                //$j->foto='';
                //$j->foto=$context['foto'];
                $j->save();

                //if($peticion->hasFile('foto')){
                //$archivo=$peticion->file('foto');
                //$nombre_archivo='foto-'.$j->id.'.'.$archivo->getClientOriginalExtension();
                //la carpeta se encuentra en storage/app/private y se llamara fotos
                //$archivo_subido=$archivo->storeAs('fotos', $nombre_archivo);
                //$j->foto=$nombre_archivo;
                //$j->save();
                //}

                //return true;
            break;
            case 'Editar':
                $j=Extra::find($context['id']);
                $j->nombre=$context['nombre'];
                $j->idcategoria=$context['idcategoria'];
                $j->precio=$context['precio'];

                //if($peticion->hasFile('foto')){
                //    // 1.Borro
                //    if($j->foto!=''){
                //    //preguntar si el modelo ya tenia una foto anterior
                //    // Procedemos con borrar la imagen anterior
                //    Storage::delete('fotos/'.$j->foto);
                //    }

                    // 2. Subo
                //    $nombre_archivo='foto-'.$j->id.'.'.$archivo->getClientOriginalExtension();
                //    //Subo el archivo con el nombre nuevo
                //    //la voy guardando en la carpeta fofos 
                //    //y voy a usar el nombre generado por el id
                //    $archivo_subido=$archivo->storeAs('fotos', $nombre_archivo);
                //    $j->foto=$nombre_archivo;
                //}
                $j->save();

            break;
            case 'Eliminar':
                $j=Extra::find($context['id']);
                //if($j->foto!=''){
                //    // Borro el archivo al servidor
                //    Storage::delete('fotos/'.$j->foto);
                //}
                $j->delete();
            break;
        }
        // Se redirecciona a la ruta con el NOMBRE index_jugador
        return redirect()->route('index_extra');
    }

}
