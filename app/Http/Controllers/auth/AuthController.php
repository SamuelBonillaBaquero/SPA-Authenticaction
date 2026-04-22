<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function Registrar(Request $request){


        $reglas = [
        'name' => 'required|max:255',
        'email' => 'required|max:255|unique:users,email',
        'password' => 'required|max:255|confirmed',
        'password_confirmation' => 'required|max:255'
        ];

        $mensajes = [
        'name.required' => 'El campo nombre es obligatorio',
        'name.max' => 'Maximo 255 caracteres',
        'email.required' => 'El campo email es obligatorio',
        'email.max' => 'Maximo 255 caracteres',
        'email.unique' => 'El campo email no esta disponible',
        'password.required' => 'El campo password es obligatorio',
        'password.max' => 'Maximo de 255 caracteres',
        'password.confirmed' => 'Las contraseñas no coinciden',
        'password_confirmation.required' => 'El campo Repetir contraseña es obligatorio',
        'password_confirmation.max' => 'Maximo de 255 caracteres',
    ];


        $validator = Validator::make($request->all(), $reglas, $mensajes);

        if($validator->fails()) {
            return response()->json([
                'message' => 'Error en el registro',
                'errors' => $validator->errors()  // debe coincindir con lo que tenemos en el js y es el entandar
            ],422);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' =>$request->password
        ]);

        return response()->json([
            'message' => 'Usuario creado correctamente'
        ]);

    }

    public function iniciarSesion(Request $request){
        $reglas = [
            'email' => 'required|max:255',
            'password' => 'required|max:255',
        ];

        $mensajes = [
            'email.required' => 'El campo email es obligatorio',
            'email.max' => 'Maximo 255 caracteres',
            'password.required' => 'El campo password es obligatorio',
            'password.max' => 'Maximo de 255 caracteres',
        ];

        $validator = Validator::make($request->all(), $reglas, $mensajes);

        if($validator->fails()) {
            return response()->json([
                'message' => 'Error con el formulario, campos incorrectos',
                'errors' => $validator->errors()
                ],422);
        }

        if(!Auth::attempt(['email'=> $request->email, 'password'=> $request->password])){

            return response()->json([
                'messages' => 'Las credenciales no son validas',
                'errors' => [
                    'email' => 'Las credenciales no son validas'
                ]
            ],401);
        }

        //gracias al middleware no nececitamos generar la cookie a mano el metodo ya la crea y la envia para que axios la guarde

    }

}
