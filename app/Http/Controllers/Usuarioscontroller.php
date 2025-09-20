<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UsuariosController extends Controller
{
    public function Registrar(){

        return view('registro');
    }

    public function HacerRegistrar(Request $request){

        //dd($request);
        $request->validate([
            'nombre' => 'required|max:50',
            'email' => 'required|email|unique:users|min:5',
            'password' => 'required|confirmed|min:3'
        ]);
        $rol = 'usuario';
        User::create([
            'name' => $request -> nombre,
            'rol' => $rol,
            'email' => $request -> email,
            'password' => Hash::make($request -> password),
        ]);
        return back()->with('success', 'Usuario registrado correctamente');
    }
}
