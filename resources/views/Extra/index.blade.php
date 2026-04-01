@extends('app.master')

    @section('titulo')
    Extras
    @endsection
    
    @section('contenido')
        
        <div class="row">
            <div class="col-md-12">
                <a href="{{ action([App\Http\Controllers\ExtraController::class, 'formulario']) }}" class="btn btn-info">Agregar</a>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <table class="table">
                    <tr>
                        <td>Id</td>
                        <td>Nombre</td>
                        <td>Id_categoria</td>
                        <td>Precio</td>
                        
                    </tr>
                        @foreach($lista as $elemento)
                    <tr>
                        <td>{{$elemento->extra_id}}</td>
                        <td><a href="{{ action([App\Http\Controllers\ExtraController::class, 'formulario'], ['id' => $elemento->extra_id]) }}">{{$elemento->nombre}}</a></td>
                        <td>{{$elemento->idcategoria}}</td>
                        <td>{{$elemento->precio}}</td>
                        
                        
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    @endsection('contenido')





