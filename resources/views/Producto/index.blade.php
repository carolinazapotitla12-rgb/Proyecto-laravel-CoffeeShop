  @extends('app.master')<!--le esta indicando donde se va a dirigir esta vista-->
  @section('titulo')
  Producto
  @endsection
  @section('contenido')
  <div class="row">
      <div class="col-md-12">
          <a href="{{ action([App\Http\Controllers\ProductoController::class, 'formulario']) }}" class="btn btn-info">Agregar</a>
      </div>
  </div>
  <div class="row">
      <div class="col-md-12">
          <table class="table">
              <tr>
                  <td>Id</td>
                  <td>Nombre</td>
                  <td>Precio</td>
                  <td>Categoria</td>
                  <td>Foto</td>

              </tr>

              @foreach($lista as $elemento)
              <tr>
                  <td>{{$elemento->id}}</td>
                  <td><a href="{{ action([App\Http\Controllers\ProductoController::class, 'formulario'], ['id' => $elemento->id]) }}"><!--este enlace lo va a llervar a el formulario. significa que va a usar el id del elemneto-->
                          {{$elemento->nombre}}</a>
                  </td>
                  <td>{{$elemento->precio}}</td> <!--si quiero ponerle el nombre del rol en vez del id, solo se le agrega el nombre y se le quita el id-->
                  <td>{{$elemento->categoria}}</td> <!--si quiero ponerle el nombre del rol en vez del id, solo se le agrega el nombre y se le quita el id-->
                  <td>
                      @if($elemento->foto!='')
                      <img width="100" class="img-responsive img-circle" src="{{ action([App\Http\Controllers\ProductoController::class, 'mostrar_foto'], ['archivo' => $elemento->foto]) }}" alt="">
                      @endif
                  </td>

              </tr>
              @endforeach

          </table>
      </div>
  </div>
  @endsection