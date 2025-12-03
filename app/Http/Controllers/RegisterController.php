<?php

// app/Http/Controllers/RegisterController.php

namespace App\Http\Controllers;

use App\Models\User; // Asegúrate de importar tu modelo User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // ... otros métodos (ej. create para mostrar la vista)

    public function store(Request $request)
    {
        // 1. VALIDACIÓN
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // 'confirmed' verifica password_confirmation
            'rol' => ['required', 'string', 'in:Administrador,Empleado,Cliente,Proveedor,Cajero'], // Validación del Rol
        ]);

        // 2. CREACIÓN DEL USUARIO
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol, // Guardar el rol
        ]);
        
        // Opcional: Iniciar sesión automáticamente
        // auth()->login($user); 

        // 3. REDIRECCIÓN
        return redirect()->route('login')->with('success', '¡Registro exitoso! Por favor, inicia sesión.');
    }
}