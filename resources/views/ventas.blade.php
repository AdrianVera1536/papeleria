<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ventas | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
body { background-color: #fdfaf6; display: flex; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
.sidebar { width: 220px; background-color: #ffd966; min-height: 100vh; padding: 1rem 0; position: fixed; }
.sidebar a { display: flex; align-items: center; padding: 10px 20px; color: #555; text-decoration: none; font-weight: 500; border-radius: 8px; margin-bottom: 5px; transition: background 0.2s, color 0.2s; }
.sidebar a i { margin-right: 10px; font-size: 1.2rem; color: #93c47d; }
.sidebar a:hover, .sidebar a.active { background-color: #93c47d; color: white; }
.btn-logout { background-color: #e06666; color: white; width: calc(100% - 40px); margin: 10px 20px 0 20px; border: none; border-radius: 8px; padding: 10px; }
.content { margin-left: 220px; padding: 2rem; width: 100%; }
h3, h5 { color: #555; font-weight: bold; margin-bottom: 1rem; }
.form-inline { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
.form-inline input, .form-inline select { flex: 1; }
table { border-collapse: separate; border-spacing: 0 10px; width: 100%; }
thead tr { background-color: #ffe599; border-radius: 12px; }
th, td { padding: 12px 15px; }
tbody tr { background-color: #fff8e1; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; }
tbody tr:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.btn-add, .btn-primary, .btn-danger { border-radius: 8px; padding: 6px 12px; font-weight: 500; transition: transform 0.2s, box-shadow 0.2s; }
.btn-add { background: linear-gradient(135deg, #93c47d, #6aa84f); color: white; }
.btn-primary { background: linear-gradient(135deg, #6fa8dc, #3d85c6); color: white; }
.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
.btn-danger { background: linear-gradient(135deg, #e06666, #cc0000); color: white; }
#totalVenta { font-weight: bold; }
</style>
</head>
<body>

<div class="sidebar">
  <h4 class="text-center mb-4 fw-bold">Papelería</h4>
  <a href="{{ route('dashboard') }}"><i class="bi bi-house-door"></i> Dashboard</a>
  <a href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
  <a href="{{ route('productos.index') }}"><i class="bi bi-box-seam"></i> Productos</a>
  <a href="{{ route('clientes.index') }}"><i class="bi bi-people"></i> Clientes</a>
  <a href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i> Proveedores</a>
  <a href="{{ route('compras.index') }}"><i class="bi bi-cart-plus"></i> Compras</a>
  <a href="{{ route('ventas.index') }}" class="active"><i class="bi bi-truck"></i> Ventas</a>
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
  </form>
  <button class="btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</button>
</div>

<div class="content">
<h3>Registrar Venta</h3>

<div class="mb-4">
  <label>Usuario:</label>
  <input type="text" class="form-control" value="{{ session('user')->nombre }}" readonly>

  <label>Cliente:</label>
  <select class="form-select" id="cliente">
    @foreach($clientes as $cliente)
      <option value="{{ $cliente->id }}">{{ $cliente->nombre }} {{ $cliente->apellido ?? '' }}</option>
    @endforeach
  </select>

  <label>Fecha:</label>
  <input type="text" class="form-control" id="fecha" value="{{ date('Y-m-d') }}" readonly>
</div>

<h5>Productos</h5>
<div id="productosContainer"></div>
<button class="btn btn-add mb-3" onclick="agregarProductoFila()">Agregar Producto</button>

<h5>Ticket de venta</h5>
<table class="table table-borderless">
<thead>
<tr>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio Venta</th>
<th>Subtotal</th>
<th>Acciones</th>
</tr>
</thead>
<tbody id="ticketBody"></tbody>
<tfoot>
<tr>
<th colspan="3">Total</th>
<th id="totalVenta">$0.00</th>
<th></th>
</tr>
</tfoot>
</table>

<button class="btn btn-add" id="btnGuardarVenta">Guardar Venta</button>
<button class="btn btn-primary mt-2" onclick="generarPDF()">Generar PDF</button>
</div>

<script>
const productos = @json($productos);

function agregarProductoFila() {
  const container = document.getElementById('productosContainer');
  const row = document.createElement('div');
  row.className = 'form-inline';

  const select = document.createElement('select');
  select.className = 'form-select';
  productos.forEach(p => {
    const opt = document.createElement('option');
    opt.value = p.id;
    opt.dataset.precio = p.precio;
    opt.innerText = p.nombre;
    select.appendChild(opt);
  });

  const cantidad = document.createElement('input');
  cantidad.type = 'number';
  cantidad.value = 1;
  cantidad.min = 1;
  cantidad.className = 'form-control';

  const precio = document.createElement('input');
  precio.type = 'number';
  precio.step = '0.01';
  precio.value = select.selectedOptions[0].dataset.precio;
  precio.className = 'form-control';

  const subtotal = document.createElement('input');
  subtotal.type = 'text';
  subtotal.className = 'form-control';
  subtotal.value = (cantidad.value * precio.value).toFixed(2);
  subtotal.readOnly = true;

  const btnEliminar = document.createElement('button');
  btnEliminar.type = 'button';
  btnEliminar.className = 'btn btn-danger';
  btnEliminar.innerText = 'Eliminar';

  row.appendChild(select);
  row.appendChild(cantidad);
  row.appendChild(precio);
  row.appendChild(subtotal);
  row.appendChild(btnEliminar);
  container.appendChild(row);

  // Crear fila de ticket
  const ticketRow = document.createElement('tr');
  ticketRow.innerHTML = `
    <td>${select.selectedOptions[0].text}</td>
    <td>${cantidad.value}</td>
    <td>$${parseFloat(precio.value).toFixed(2)}</td>
    <td>$${parseFloat(subtotal.value).toFixed(2)}</td>
    <td></td>
  `;
  document.getElementById('ticketBody').appendChild(ticketRow);

  // Eventos
  cantidad.oninput = () => {
    subtotal.value = (cantidad.value * precio.value).toFixed(2);
    ticketRow.children[1].innerText = cantidad.value;
    ticketRow.children[3].innerText = '$' + subtotal.value;
    actualizarTotal();
  };
  precio.oninput = () => {
    subtotal.value = (cantidad.value * precio.value).toFixed(2);
    ticketRow.children[2].innerText = '$' + parseFloat(precio.value).toFixed(2);
    ticketRow.children[3].innerText = '$' + subtotal.value;
    actualizarTotal();
  };
  select.onchange = () => {
    precio.value = select.selectedOptions[0].dataset.precio;
    subtotal.value = (cantidad.value * precio.value).toFixed(2);
    ticketRow.children[0].innerText = select.selectedOptions[0].text;
    ticketRow.children[2].innerText = '$' + parseFloat(precio.value).toFixed(2);
    ticketRow.children[3].innerText = '$' + subtotal.value;
    actualizarTotal();
  };

  btnEliminar.onclick = () => {
    row.remove();
    ticketRow.remove();
    actualizarTotal();
  };

  actualizarTotal();
}

function actualizarTotal() {
  let total = 0;
  Array.from(document.getElementById('productosContainer').children).forEach(row => {
    total += parseFloat(row.children[3].value);
  });
  document.getElementById('totalVenta').innerText = '$' + total.toFixed(2);
}

function guardarVenta() {
  const usuarioId = "{{ session('user')->id }}";
  const clienteId = document.getElementById('cliente').value;
  const fecha = document.getElementById('fecha').value;
  const container = document.getElementById('productosContainer');

  if(container.children.length === 0)
    return alert('Agrega al menos un producto');

  const productosData = Array.from(container.children).map(row => ({
    producto_id: row.children[0].value,
    cantidad: parseInt(row.children[1].value),
    precio: parseFloat(row.children[2].value),
    subtotal: parseFloat(row.children[3].value)
  }));

  const total = productosData.reduce((s, p) => s + p.subtotal, 0);

  fetch("{{ route('ventas.store') }}", {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    },
    body: JSON.stringify({
      usuario_id: usuarioId,
      cliente_id: clienteId,
      fecha,
      total,
      productos: productosData
    })
  })
  .then(res => res.json())
  .then(data => {
    alert(data.message || "Venta registrada correctamente");
    document.getElementById('productosContainer').innerHTML = '';
    document.getElementById('ticketBody').innerHTML = '';
    document.getElementById('totalVenta').innerText = "$0.00";
  })
  .catch(err => {
    console.error(err);
    alert("Error al guardar la venta");
  });
}

// Asegurar que el botón sí llama la función
document.getElementById("btnGuardarVenta").addEventListener("click", guardarVenta);

</script>

</body>
</html>
