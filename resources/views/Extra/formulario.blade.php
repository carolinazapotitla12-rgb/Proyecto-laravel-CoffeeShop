
@extends('app.master')

    @section('titulo')
    Extras
    @endsection

    @section('contenido')
        
        <div class="row">
            <div class="col-md-12">
                <form action="{{ action([App\Http\Controllers\ExtraController::class, 'save']) }}" enctype="multipart/form-data" method="post">
                    <!--  toke de seguridad que todo formulario debe de tener -->
                    @csrf 
                    <input type="hidden" value="{{$extra->id}}" name="id">
                    <div class="form-group">
                        <label for="exampleInputEmail1">Nombre</label>
                        <input type="text" class="form-control" value="{{$extra->nombre}}" name="nombre">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">Precio</label>
                        <input type="text" class="form-control" value="{{$extra->precio}}" name="precio">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Categoria</label>
                        <select name="idcategoria" class="form-control">
                            @foreach($categoria as $cat)
                            <option value="{{$cat->id}}">{{$cat->nombre}}</option>
                            @endforeach
                        </select>
                        </div>
                        
                        
                    <input type="submit" name="operacion" value="{{$operacion}}" class="btn btn-primary">
                    <input type="submit" name="operacion" value="Eliminar" class="btn btn-danger">
                    
                </form>
            </div>
        </div>
    
    @endsection('contenido')