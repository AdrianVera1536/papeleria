<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Proveedores | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { 
    background-color: #fdfaf6; 
    display: flex;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
  }

  /* Sidebar igual al dashboard */
  .sidebar {
    width: 220px;
    background-color: #ffd966;
    min-height: 100vh;
    padding: 1rem 0;
    position: fixed;
  }
  .sidebar a {
    display: flex;
    align-items: center;
    padding: 10px 20px;
    color: #555;
    text-decoration: none;
    font-weight: 500;
    border-radius: 8px;
    margin-bottom: 5px;
    transition: background 0.2s, color 0.2s;
  }
  .sidebar a i {
    margin-right: 10px;
    font-size: 1.2rem;
    color: #93c47d;
  }
  .sidebar a:hover {
    background-color: #93c47d;
    color: white;
  }
  .btn-logout {
    background-color: #e06666;
    color: white;
    width: calc(100% - 40px);
    margin: 10px 20px 0 20px;
    border: none;
    border-radius: 8px;
    padding: 10px;
  }

  /* Contenido principal */
  .content {
    margin-left: 220px;
    padding: 2rem;
    width: 100%;
  }

  h3 {
    color: #555;
    margin-bottom: 1.5rem;
    font-weight: bold;
  }

  /* Tabla moderna */
  table {
    border-collapse: separate;
    border-spacing: 0 10px;
    width: 100%;
  }
  thead tr {
    background-color: #ffe599;
    border-radius: 12px;
  }
  th, td {
    padding: 12px 15px;
  }
  tbody tr {
    background-color: #fff8e1;
    border-radius: 12px;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  tbody tr:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
  }

  /* Botones */
  .btn-add, .btn-edit {
    border-radius: 8px;
    padding: 6px 12px;
    font-weight: 500;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .btn-add {
    background: linear-gradient(135deg, #93c47d, #6aa84f);
    color: white;
  }
  .btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  }
  .btn-edit {
    background: linear-gradient(135deg, #6fa8dc, #3d85c6);
    color: white;
  }
  .btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
  }
</style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center mb-4 fw-bold">Papelería</h4>
    <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
    <a href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
    <a href="{{ route('productos.index') }}"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="{{ route('clientes.index') }}"><i class="bi bi-people"></i> Clientes</a>
    <a href="{{ route('proveedores.index') }}" class="active"><i class="bi bi-truck"></i> Proveedores</a>
    <a href="{{ route('compras.index') }}" class="active"><i class="bi bi-truck"></i> Compras</a>
    <a href="{{ route('ventas.index') }}"><i class="bi bi-truck"></i> Ventas</a>
    
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
  </form>
  <button class="btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</button>
  </div>

 

    <!-- Tabla de proveedores -->
<div class="content">
  <h3>Proveedores</h3>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table table-borderless">
    <thead>
      <tr>
        <th>Nombre completo</th>
        <th>Email</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      @foreach($proveedores as $proveedor)
      <tr>
        <td>{{ $proveedor->nombre }}</td>
        <td>{{ $proveedor->email }}</td>
        <td>
          <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-add btn-sm"><i class="bi bi-trash"></i> Eliminar</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<!-- Modal agregar proveedor -->
<div class="modal fade" id="addProveedor" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Agregar proveedor</h5></div>
      <form method="POST" action="{{ route('proveedores.store') }}">
        @csrf
        <div class="modal-body">
          <label>Nombre completo</label>
          <input type="text" class="form-control mb-2" name="nombre" required>
          <label>Email</label>
          <input type="email" class="form-control mb-2" name="email" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-add">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function logout() {
    window.location.href = 'login.html';
  }

  function cargarProveedores() {
    const proveedores = JSON.parse(localStorage.getItem('proveedores') || '[]');
    const tbody = document.getElementById('proveedoresTbody');
    tbody.innerHTML = '';
    proveedores.forEach(p => {
      const fila = document.createElement('tr');
      fila.innerHTML = `
        <td>${p.nombre}</td>
        <td>${p.apellido}</td>
        <td>${p.telefono}</td>
        <td>${p.email}</td>
        <td>
          <button class="btn btn-edit btn-sm" onclick="editarFila(this)"><i class="bi bi-pencil"></i> Editar</button>
          <button class="btn btn-add btn-sm" onclick="guardarFila(this)"><i class="bi bi-check-lg"></i> Guardar</button>
        </td>
      `;
      tbody.appendChild(fila);
    });
  }

  function editarFila(btn) {
    const fila = btn.closest('tr');
    for(let i=0; i<4; i++){
      const celda = fila.cells[i];
      const valor = celda.innerText;
      celda.innerHTML = `<input type="text" class="form-control" value="${valor}">`;
    }
  }

  function guardarFila(btn) {
    const fila = btn.closest('tr');
    const proveedorActualizado = {};
    for(let i=0; i<4; i++){
      const celda = fila.cells[i];
      const valor = celda.querySelector('input').value;
      celda.innerText = valor;
      if(i===0) proveedorActualizado.nombre = valor;
      if(i===1) proveedorActualizado.apellido = valor;
      if(i===2) proveedorActualizado.telefono = valor;
      if(i===3) proveedorActualizado.email = valor;
    }

    let proveedores = JSON.parse(localStorage.getItem('proveedores') || '[]');
    const index = proveedores.findIndex(p => p.email === proveedorActualizado.email);
    if(index !== -1){
      proveedores[index] = proveedorActualizado;
    } else {
      proveedores.push(proveedorActualizado);
    }
    localStorage.setItem('proveedores', JSON.stringify(proveedores));
  }

  function agregarProveedor() {
    const nombre = document.getElementById('newNombre').value.trim();
    const apellido = document.getElementById('newApellido').value.trim();
    const telefono = document.getElementById('newTelefono').value.trim();
    const email = document.getElementById('newEmail').value.trim();

    if(!nombre || !apellido || !telefono || !email) return alert('Todos los campos son obligatorios');

    const tbody = document.getElementById('proveedoresTbody');
    const nuevaFila = document.createElement('tr');
    nuevaFila.innerHTML = `
      <td>${nombre}</td>
      <td>${apellido}</td>
      <td>${telefono}</td>
      <td>${email}</td>
      <td>
        <button class="btn btn-edit btn-sm" onclick="editarFila(this)"><i class="bi bi-pencil"></i> Editar</button>
        <button class="btn btn-add btn-sm" onclick="guardarFila(this)"><i class="bi bi-check-lg"></i> Guardar</button>
      </td>
    `;
    tbody.appendChild(nuevaFila);

    let proveedores = JSON.parse(localStorage.getItem('proveedores') || '[]');
    proveedores.push({nombre, apellido, telefono, email});
    localStorage.setItem('proveedores', JSON.stringify(proveedores));

    const modal = bootstrap.Modal.getInstance(document.getElementById('addProveedor'));
    modal.hide();

    document.getElementById('newNombre').value = '';
    document.getElementById('newApellido').value = '';
    document.getElementById('newTelefono').value = '';
    document.getElementById('newEmail').value = '';
  }

  window.addEventListener('DOMContentLoaded', cargarProveedores);
</script>
</body>
</html>
