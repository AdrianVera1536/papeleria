<!-- resources/views/productos/index.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Productos | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { background-color: #fdfaf6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
  .sidebar { width: 220px; background-color: #ffd966; min-height: 100vh; padding: 1rem 0; position: fixed; }
  .sidebar a { display: flex; align-items: center; padding: 10px 20px; color: #555; text-decoration: none; font-weight: 500; border-radius: 8px; margin-bottom: 5px; transition: background 0.2s, color 0.2s; }
  .sidebar a i { margin-right: 10px; font-size: 1.2rem; color: #93c47d; }
  .sidebar a:hover, .sidebar a.active { background-color: #93c47d; color: white; }
  .btn-logout { background-color: #e06666; color: white; width: calc(100% - 40px); margin: 10px 20px 0 20px; border: none; border-radius: 8px; padding: 10px; }
  .content { margin-left: 220px; padding: 2rem; width: 100%; }
  h3 { color: #555; margin-bottom: 2rem; font-weight: bold; }
  table { border-collapse: separate; border-spacing: 0 10px; width: 100%; }
  thead tr { background-color: #ffe599; }
  th, td { padding: 12px 15px; }
  tbody tr { background-color: #fff8e1; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; }
  tbody tr:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
  .btn-add, .btn-edit, .btn-delete { border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: transform 0.2s, box-shadow 0.2s; }
  .btn-add { background: linear-gradient(135deg, #93c47d, #6aa84f); color: white; }
  .btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
  .btn-edit { background: linear-gradient(135deg, #6fa8dc, #3d85c6); color: white; }
  .btn-edit:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
  .btn-delete { background: linear-gradient(135deg, #e06666, #cc0000); color: white; }
  .btn-delete:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
  .modal-content { border-radius: 15px; padding: 1rem; }
  .modal-header { background-color: #ffd966; border-bottom: none; border-radius: 15px 15px 0 0; }
  .modal-footer { border-top: none; justify-content: flex-end; }
</style>
</head>
<body>
<div class="sidebar">
  <h4 class="text-center mb-4 fw-bold">Papelería</h4>
  <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
  <a href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
  <a href="{{ route('productos.index') }}" class="active"><i class="bi bi-box-seam"></i> Productos</a>
  <a href="{{ route('clientes.index') }}"><i class="bi bi-people"></i> Clientes</a>
  <a href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i> Proveedores</a>
  <a href="{{ route('compras.index') }}"><i class="bi bi-truck"></i> Compras</a>
  <a href="{{ route('ventas.index') }}"><i class="bi bi-truck"></i> Ventas</a>
  <form method="POST" action="{{ route('logout') }}" class="text-center mt-3">
    @csrf
    <button type="submit" class="btn-logout">Cerrar sesión</button>
  </form>
</div>

<div class="content">
  <h3>Productos</h3>
  <button class="btn btn-add mb-3" data-bs-toggle="modal" data-bs-target="#addProducto">
    <i class="bi bi-plus-lg"></i> Agregar producto
  </button>

  <table class="table table-borderless">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Precio</th>
        <th>Existencias</th>
        <th>Categoría</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($productos as $producto)
      <tr>
        <td>{{ $producto->nombre }}</td>
        <td>{{ $producto->descripcion }}</td>
        <td>${{ number_format($producto->precio, 2) }}</td>
        <td>{{ $producto->existencias }}</td>
        <td>{{ $producto->categoria->nombre }}</td>
        <td>
          <a href="{{ route('productos.edit', $producto) }}" class="btn btn-edit btn-sm"><i class="bi bi-pencil"></i> Editar</a>
          <form action="{{ route('productos.destroy', $producto) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-delete btn-sm"><i class="bi bi-trash"></i> Eliminar</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<!-- Modal agregar producto -->
<div class="modal fade" id="addProducto" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar producto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="{{ route('productos.store') }}">
          @csrf

          <div class="mb-2">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" name="nombre" id="nombre"
                   value="{{ old('nombre') }}" required>
          </div>

          <div class="mb-2">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" id="descripcion" required>{{ old('descripcion') }}</textarea>
          </div>

          <div class="mb-2">
            <label for="precio" class="form-label">Precio</label>
            <input type="number" step="0.01" class="form-control" name="precio" id="precio"
                   value="{{ old('precio') }}" required>
          </div>

          <div class="mb-2">
            <label for="existencias" class="form-label">Existencias</label>
            <input type="number" class="form-control" name="existencias" id="existencias"
                   value="{{ old('existencias', 0) }}" min="0" required>
          </div>

          <div class="mb-2">
            <label for="categoria_id" class="form-label">Categoría</label>
            <select class="form-select" name="categoria_id" id="categoria_id" required>
              @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                  {{ $categoria->nombre }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>

            <!-- 🔥 BOTÓN MODIFICADO PARA EVITAR DOBLE ENVÍO -->
            <button type="submit" class="btn btn-add" 
                    onclick="this.disabled=true; this.innerText='Guardando...'; this.form.submit();">
              Guardar
            </button>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
