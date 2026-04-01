 @extends('app.master')<!--le esta indicando donde se va a dirigir esta vista-->
 @section('titulo')
 Productos
 @endsection
 @section('contenido')
 <form action="{{ action([App\Http\Controllers\ProductoController::class, 'save']) }}" enctype="multipart/form-data" method="POST">
     {{csrf_field()}} <!--sirve para proteger los formularios contra ataques, es un token -->
     <input type="hidden" name="operacion" value="{{ $operacion }}">
     <input type="hidden" value="{{$producto->id}}" name="id">

     <div class="form-group">
         <label for="exampleInputEmail1">Nombre</label>
         <input type="text" class="form-control" value="{{$producto->nombre}}" name="nombre">
     </div>
     <div class="form-group">
         <label for="exampleInputPassword1">Precio</label>
         <input type="text" class="form-control" value="{{$producto->precio}}" name="precio">
     </div>


     <div class="form-group">
         <label for="exampleInputPassword1">Categoria</label>
         <select name="tipo" class="form-control">
             @foreach ($categoria as $cat)
             <option value="{{$cat->id}}" {{ $producto->tipo == $cat->id ? 'selected' : '' }}>{{$cat->nombre}}</option>
             @endforeach
         </select>
     </div>

     <div class="form-group">
         <label for="exampleInputPassword1">Foto</label>
         <input type="file" class="form-control" name="foto"> <!--type="file" es para insertar el apartado en donde se insertara la imagen-->
     </div>


     <input type="submit" name="operacion" value="{{$operacion}}" class="btn btn-primary">

     <input type="submit" name="operacion" value="Eliminar" class="btn btn-danger">

 </form>
 @endsection