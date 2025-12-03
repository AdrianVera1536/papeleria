<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

use App\Models\Persona;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Proveedor;
use App\Models\Venta;
use App\Models\Compra;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Rutas web de la aplicación usando base de datos real y permisos por rol.
*/

// ======================================================
// 🔹 FUNCIÓN DE PERMISOS
// ======================================================
if (!function_exists('checkPermission')) {
    function checkPermission($tabla, $accion) {
        $user = session('user');
        if (!$user) return false;
        $rol = $user->rol;
        $permisos = config('permisos');
        return isset($permisos[$tabla][$rol][$accion])
            && $permisos[$tabla][$rol][$accion];
    }
}

// ======================================================
// 🔹 LANDING PAGE
// ======================================================
Route::get('/', fn() => view('info'))->name('info');

// ======================================================
// 🔹 LOGIN
// ======================================================
Route::get('/login', fn() => view('login'))->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = Persona::where('email', $request->email)->first();

    if ($user && Hash::check($request->password, $user->password)) {
        session(['user' => $user]);
        return redirect()->route('dashboard');
    }

    return back()->withErrors(['email' => 'Credenciales incorrectas']);
})->name('login.process');


// ======================================================
// 🔹 REGISTRO (CORREGIDO: Se usa 'name' en lugar de 'nombre' para coincidir con el HTML)
// ======================================================
Route::get('/register', fn() => view('register'))->name('register');

Route::post('/register', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:100', // <-- CORREGIDO: Usar 'name'
        'email' => 'required|email|unique:personas,email',
        'password' => 'required|min:6|confirmed',
        'rol' => 'required|in:Administrador,Empleado,Cliente,Proveedor,Cajero'
    ]);

    // Crear usuario en tabla personas
    $user = Persona::create([
        'nombre' => $request->name, // <-- CORREGIDO: Leer $request->name y guardar en 'nombre' (DB)
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'rol' => $request->rol
    ]);

    // Crear en tabla clientes o proveedores según el rol
    if ($request->rol === 'Cliente') {
        Cliente::create([
            'nombre' => $request->name, // <-- CORREGIDO: Usar $request->name
            'email' => $request->email
        ]);
    }

    if ($request->rol === 'Proveedor') {
        Proveedor::create([
            'nombre' => $request->name, // <-- CORREGIDO: Usar $request->name
            'email' => $request->email
        ]);
    }

    // Mantener usuario logueado
    session(['user' => $user]);

    return redirect()->route('dashboard')
        ->with('status', 'Usuario registrado correctamente.');
})->name('register.store');


// ======================================================
// 🔹 RECUPERAR CONTRASEÑA
// ======================================================
Route::get('/password/reset', fn() => view('password'))->name('password.request');
Route::post('/password/email', fn(Request $request) =>
    back()->with('status', 'Enlace de restablecimiento enviado.')
)->name('password.email');


// ======================================================
// 🔹 DASHBOARD
// ======================================================
Route::get('/dashboard', function () {
    if (!session('user')) return redirect()->route('login');
    return view('dashboard');
})->name('dashboard');


// ======================================================
// 🔹 CERRAR SESIÓN
// ======================================================
Route::post('/logout', function () {
    session()->forget('user');
    return redirect()->route('login')->with('status', 'Sesión cerrada correctamente.');
})->name('logout');


// ======================================================
// 🔹 CATEGORÍAS
// ======================================================
Route::get('/categorias', function () {
    if (!checkPermission('Categorías', 'select')) abort(403);
    $categorias = Categoria::all();
    return view('categorias', compact('categorias'));
})->name('categorias.index');

Route::post('/categorias', function (Request $request) {
    if (!checkPermission('Categorías', 'insert')) abort(403);
    $request->validate(['nombre' => 'required|string|max:100']);
    Categoria::create(['nombre' => $request->nombre]);
    return redirect()->route('categorias.index')->with('status', 'Categoría creada correctamente');
})->name('categorias.store');

Route::get('/categorias/{categoria}/edit', function (Categoria $categoria) {
    if (!checkPermission('Categorías', 'update')) abort(403);
    return view('categorias_edit', compact('categoria'));
})->name('categorias.edit');

Route::put('/categorias/{categoria}', function (Request $request, Categoria $categoria) {
    if (!checkPermission('Categorías', 'update')) abort(403);
    $request->validate(['nombre' => 'required|string|max:100']);
    $categoria->update($request->only('nombre'));
    return redirect()->route('categorias.index')->with('status', 'Categoría actualizada correctamente');
})->name('categorias.update');

Route::delete('/categorias/{categoria}', function (Categoria $categoria) {
    if (!checkPermission('Categorías', 'delete')) abort(403);
    $categoria->delete();
    return redirect()->route('categorias.index')->with('status', 'Categoría eliminada correctamente');
})->name('categorias.destroy');


// ======================================================
// 🔹 PRODUCTOS
// ======================================================
Route::get('/productos', function () {
    if (!checkPermission('Productos', 'select')) abort(403);
    $productos = Producto::all();
    $categorias = Categoria::all();
    return view('productos', compact('productos', 'categorias'));
})->name('productos.index');

Route::post('/productos', function (Request $request) {
    if (!checkPermission('Productos', 'insert')) abort(403);

    $request->validate([
        'nombre' => 'required|string|max:100',
        'categoria_id' => 'required|exists:categorias,id',
        'precio' => 'required|numeric|min:0',
        'descripcion' => 'nullable|string|max:255',
        'existencias' => 'required|integer|min:0',
    ]);

    Producto::create($request->only('nombre','categoria_id','precio','descripcion','existencias'));

    return redirect()->route('productos.index')->with('status', 'Producto creado correctamente');
})->name('productos.store');

Route::get('/productos/{producto}/edit', function (Producto $producto) {
    if (!checkPermission('Productos', 'update')) abort(403);
    $productos = Producto::all();
    $categorias = Categoria::all();
    return view('productos', compact('productos', 'categorias', 'producto'));
})->name('productos.edit');

Route::put('/productos/{producto}', function (Request $request, Producto $producto) {
    if (!checkPermission('Productos', 'update')) abort(403);

    $request->validate([
        'nombre' => 'required|string|max:100',
        'categoria_id' => 'required|exists:categorias,id',
        'precio' => 'required|numeric|min:0',
        'descripcion' => 'nullable|string|max:255',
        'existencias' => 'required|integer|min:0',
    ]);

    $producto->update($request->only('nombre','categoria_id','precio','descripcion','existencias'));

    return redirect()->route('productos.index')->with('status', 'Producto actualizado correctamente');
})->name('productos.update');

Route::delete('/productos/{producto}', function (Producto $producto) {
    if (!checkPermission('Productos', 'delete')) abort(403);
    $producto->delete();
    return redirect()->route('productos.index')->with('status', 'Producto eliminado correctamente');
})->name('productos.destroy');


// ======================================================
// 🔹 CLIENTES
// ======================================================
Route::get('/clientes', function () {
    if (!checkPermission('Clientes', 'select')) abort(403);
    $clientes = Cliente::all();
    return view('clientes', compact('clientes'));
})->name('clientes.index');

Route::post('/clientes', function (Request $request) {
    if (!checkPermission('Clientes', 'insert')) abort(403);
    $request->validate([
        'nombre' => 'required|string|max:100',
        'email' => 'required|email|unique:clientes,email'
    ]);
    Cliente::create($request->all());
    return redirect()->route('clientes.index')->with('status', 'Cliente creado correctamente');
})->name('clientes.store');

Route::get('/clientes/{cliente}/edit', function (Cliente $cliente) {
    if (!checkPermission('Clientes', 'update')) abort(403);
    return view('clientes_edit', compact('cliente'));
})->name('clientes.edit');

Route::put('/clientes/{cliente}', function (Request $request, Cliente $cliente) {
    if (!checkPermission('Clientes', 'update')) abort(403);
    $request->validate([
        'nombre' => 'required|string|max:100',
        'email' => 'required|email|unique:clientes,email,' . $cliente->id
    ]);
    $cliente->update($request->only('nombre','email'));
    return redirect()->route('clientes.index')->with('status', 'Cliente actualizado correctamente');
})->name('clientes.update');

Route::delete('/clientes/{cliente}', function (Cliente $cliente) {
    if (!checkPermission('Clientes', 'delete')) abort(403);
    $cliente->delete();
    return redirect()->route('clientes.index')->with('status', 'Cliente eliminado correctamente');
})->name('clientes.destroy');


// ======================================================
// 🔹 PROVEEDORES
// ======================================================
Route::get('/proveedores', function () {
    if (!checkPermission('Proveedores', 'select')) abort(403);
    $proveedores = Proveedor::all();
    return view('proveedores', compact('proveedores'));
})->name('proveedores.index');

Route::post('/proveedores', function (Request $request) {
    if (!checkPermission('Proveedores', 'insert')) abort(403);
    $request->validate([
        'nombre' => 'required|string|max:100',
        'email' => 'required|email|unique:proveedores,email'
    ]);
    Proveedor::create($request->all());
    return redirect()->route('proveedores.index')->with('success', 'Proveedor creado correctamente.');
})->name('proveedores.store');

Route::delete('/proveedores/{proveedor}', function (Proveedor $proveedor) {
    if (!checkPermission('Proveedores', 'delete')) abort(403);
    $proveedor->delete();
    return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado correctamente.');
})->name('proveedores.destroy');


// ======================================================
// 🔹 VENTAS
// ======================================================
Route::get('/ventas', function () {
    if (!checkPermission('Ventas', 'select')) abort(403);

    $ventas = Venta::with('cliente', 'productos')->get();
    $clientes = Cliente::all();
    $productos = Producto::all();
    $user = session('user');

    return view('ventas', compact('ventas', 'clientes', 'productos', 'user'));
})->name('ventas.index');

Route::post('/ventas', function (Request $request) {
    if (!checkPermission('Ventas', 'insert')) abort(403);

    $request->validate([
        'cliente_id' => 'required|exists:clientes,id',
        'total' => 'required|numeric|min:0',
        'productos' => 'required|array'
    ]);

    $venta = Venta::create([
        'cliente_id' => $request->cliente_id,
        'total' => $request->total,
        'fecha' => now()
    ]);

    foreach ($request->productos as $p) {
        $venta->productos()->attach($p['producto_id'], [
            'cantidad' => $p['cantidad'],
            'precio' => $p['precio']
        ]);
    }

    return $request->ajax()
        ? response()->json(['message' => 'Venta registrada correctamente'])
        : redirect()->route('ventas.index')->with('status', 'Venta registrada correctamente');
})->name('ventas.store');

Route::delete('/ventas/{venta}', function (Venta $venta, Request $request) {
    if (!checkPermission('Ventas', 'delete')) abort(403);

    $venta->productos()->detach();
    $venta->delete();

    return $request->ajax()
        ? response()->json(['message' => 'Venta eliminada correctamente'])
        : redirect()->route('ventas.index')->with('status', 'Venta eliminada correctamente');
})->name('ventas.destroy');


// ======================================================
// 🔹 COMPRAS
// ======================================================
Route::get('/compras', function () {
    if (!checkPermission('Compras', 'select')) abort(403);

    $user = session('user');
    $productos = Producto::all();
    $proveedores = Proveedor::all();
    $compras = Compra::all();

    return view('compras', compact('user', 'productos', 'proveedores', 'compras'));
})->name('compras.index');

Route::post('/compras', function (Request $request) {

    if (!checkPermission('Compras', 'insert')) abort(403);

    $request->validate([
        'usuario_id' => 'required|integer',
        'proveedor_id' => 'required|exists:proveedores,id',
        'fecha' => 'required|date',
        'productos' => 'required|array|min:1'
    ]);

    DB::beginTransaction();

    try {

        $compra = Compra::create([
            'usuario_id' => $request->usuario_id,
            'proveedor_id' => $request->proveedor_id,
            'fecha' => $request->fecha,
            'total' => collect($request->productos)->sum('subtotal')
        ]);

        foreach ($request->productos as $prod) {
            DB::table('compra_producto')->insert([
                'compra_id' => $compra->id,
                'producto_id' => $prod['producto_id'],
                'cantidad' => $prod['cantidad'],
                'precio_compra' => $prod['precio'],
                'subtotal' => $prod['subtotal'],
                'created_at' => now(),
                'updated_at' => now()
            ]);

            Producto::where('id', $prod['producto_id'])
                ->increment('existencias', $prod['cantidad']);
        }

        DB::commit();
        return response()->json(['success' => true]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }

})->name('compras.store');


// ======================================================
// 🔹 PROCEDIMIENTO ALMACENADO PRUEBA
// ======================================================
Route::get('/probar-procedimiento', function () {
    DB::statement("CALL crear_producto('Cuaderno grande', 1, 35.00, 'Rayado profesional', 50)");
    return "Producto creado mediante procedimiento almacenado.";
});


use App\Http\Controllers\VentaController;

Route::post('/ventas/store', [VentaController::class, 'store'])->name('ventas.store');
