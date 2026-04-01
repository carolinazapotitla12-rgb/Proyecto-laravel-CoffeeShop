<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
  //use AuthenticatesUsers;

  function login()
  {
    return view('auth.login');
  }

   function redirectPath()
   {
     switch (Auth::user()->idrol) {
       case 1:
         return '/coffee_shop';
         break;
         
      default:
         return '/coffee_shop';
         break;
     }
  }

  // function redirectPath()
  // {
  //   return '/jugador';
  // }

  // function iniciar_sesion(Request $r)
  // {
  //   $context = $r->all();


  //   if (Auth::attempt(['email' => $context['email'], 'password' => $context['password']])) {
  //     $user = Auth::user();
  //       ?: redirect()->intended($this->redirectPath());
  //   } else {
  //     return redirect()->route('login');
  //   }
  // }

  function iniciar_sesion(Request $r) //pide todos los datos que se envio del formulario
  {
    $context = $r->only('email', 'password'); //aqui esta diciendo que de todos los datos que se envio del formulario solo quiere el de email y el de contraseña

    if (Auth::attempt($context)) { //aqui laravel verfica si los datos email y contraseña existen, si existe guardara el inicio de sesion, si no existe entonces marcara false
      // Si las credenciales son correctas
      return redirect()->intended($this->redirectPath());
      dd();
    } else {
      // Si falla el login, regresa al formulario con un mensaje
      return redirect()->route('login');
    }
  }

  function logout()
  {
    Session::flush();//borra toda la sesion del usuario
    return redirect()->route('login');
  }
}
