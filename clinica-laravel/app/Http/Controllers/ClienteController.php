<?php

     namespace App\Http\Controllers;

     use Illuminate\Http\Request;
     use Illuminate\Support\Facades\Session;

     class ClienteController extends Controller
     {
         public function mostrarFormulario()
         {
             return view('formulario');
         }

         public function guardarCliente(Request $request)
         {
             $data = $request->validate([
                 'nombre' => 'required|string|max:255',
                 'telefono' => 'required|string|max:15',
                 'edad' => 'required|integer|min:0|max:150',
                 'atendido' => 'required|in:Si,No'
             ]);

             $cliente = [
                 'nombre' => $data['nombre'],
                 'telefono' => $data['telefono'],
                 'edad' => $data['edad']
             ];

             // Initialize session data if not set
             $clientes = Session::get('clientes', ['nuevos' => [], 'existentes' => []]);

             if ($data['atendido'] === 'No') {
                 $clientes['nuevos'][] = $cliente;
             } else {
                 $clientes['existentes'][] = $cliente;
             }

             Session::put('clientes', $clientes);

             return redirect()->route('resultados');
         }

         public function mostrarResultados()
         {
             $clientes = Session::get('clientes', ['nuevos' => [], 'existentes' => []]);
             return view('resultados', ['clientes' => $clientes]);
         }
     }