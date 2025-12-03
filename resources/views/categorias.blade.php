<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Categorías | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* === Tus estilos (idénticos a los anteriores) === */
body { background-color: #fdfaf6; min-height: 100vh; display: flex; font-family: 'Segoe UI', sans-serif; }
.sidebar { width: 220px; background-color: #ffd966; min-height: 100vh; padding: 1rem 0; position: fixed; }
.sidebar a { display: flex; align-items: center; padding: 10px 20px; color: #555; text-decoration: none; font-weight: 500; border-radius: 8px; margin-bottom: 5px; transition: 0.2s; }
.sidebar a i { margin-right: 10px; font-size: 1.2rem; color: #93c47d; }
.sidebar a:hover { background-color: #93c47d; color: white; }
.btn-logout { background-color: #e06666; color: white; width: calc(100% - 40px); margin: 10px 20px 0 20px; border: none; border-radius: 8px; padding: 10px; }
.content { margin-left: 220px; padding: 2rem; width: 100%; }
h3 { color: #555; margin-bottom: 2rem; font-weight: bold; text-shadow: 1px 1px 2px rgba(0,0,0,0.1); }
table { border-collapse: separate; border-spacing: 0 10px; width: 100%; }
thead tr { background-color: #ffe599; border-radius: 12px; }
th, td { padding: 12px 15px; }
tbody tr { background-color: #fff8e1; border-radius: 12px; transition: 0.2s; }
tbody tr:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.btn-add, .btn-edit { border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: 0.2s; }
.btn-add { background: linear-gradient(135deg, #93c47d, #6aa84f); color: white; }
.btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
.btn-edit { background: linear-gradient(135deg, #6fa8dc, #3d85c6); color: white; }
.btn-edit:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
.modal-content { border-radius: 15px; padding: 1rem; }
.modal-header { background-color: #ffd966; border-bottom: none; border-radius: 15px 15px 0 0; }
.modal-footer { border-top: none; justify-content: flex-end; }
.modal .btn-add { margin-left: 10px; }
</style>
</head>
<body>
  <<div class="sidebar">
    <h4 class="text-center mb-4 fw-bold">Papelería</h4>
    <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
    <a href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
    <a href="{{ route('productos.index') }}"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="{{ route('clientes.index') }}"><i class="bi bi-box-seam"></i> Clientes</a>
    <a href="{{ route('proveedores.index') }}" class="active"><i class="bi bi-truck"></i> Proveedores</a>
    <a href="{{ route('compras.index') }}" class="active"><i class="bi bi-truck"></i> Compras</a>
    <a href="{{ route('ventas.index') }}"><i class="bi bi-truck"></i> Ventas</a>
    
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn-logout">Cerrar sesión</button>
    </form>
</div>


  <div class="content">
    <h3>Categorías</h3>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-add mb-3" data-bs-toggle="modal" data-bs-target="#addCategoria">
      <i class="bi bi-plus-lg"></i> Agregar categoría
    </button>

    <table class="table table-borderless">
      <thead>
        <tr>
          <th>Nombre de la categoría</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($categorias as $categoria)
          <tr>
            <td>{{ $categoria->nombre }}</td>
            <td>
              <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit">Eliminar</button>
</form>

            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <!-- Modal agregar -->
  <div class="modal fade" id="addCategoria" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Agregar categoría</h5></div>
        <form method="POST" action="{{ route('categorias.store') }}">
          @csrf
          <div class="modal-body">
            <label>Nombre de la categoría</label>
            <input type="text" class="form-control" name="nombre" placeholder="Ej. Lápices y Plumas" required>
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal" type="button">Cancelar</button>
            <button class="btn btn-add" type="submit">Guardar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
