 @extends('app.master')<!--le esta indicando donde se va a dirigir esta vista-->
 @section('titulo')
Categoria
 @endsection
 @section('contenido')
        <form action="{{ action([App\Http\Controllers\CategoriaController::class, 'save']) }}" method="POST">
             {{csrf_field()}}  <!--sirve para proteger los formularios contra ataques, es un token -->
            <input type="hidden" value="{{$categoria->id}}" name="id">
            
             <div class="form-group">
                <label for="exampleInputEmail1">Categorias</label>
                <input type="text" class="form-control" value="{{$categoria->nombre}}" name="categoria">
            </div>

            <input type="submit" name="operacion" value="{{$operacion}}" class="btn btn-primary">

            <input type="submit" name="operacion" value="Eliminar" class="btn btn-danger">
            
        </form>

    @endsection