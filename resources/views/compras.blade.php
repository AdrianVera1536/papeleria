<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Compras | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body { 
    background-color: #fdfaf6; 
    display: flex; 
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
  }

  /* Sidebar */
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
  .sidebar a i { margin-right: 10px; font-size: 1.2rem; color: #93c47d; }
  .sidebar a:hover, .sidebar a.active { background-color: #93c47d; color: white; }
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
  h3, h5 { color: #555; font-weight: bold; margin-bottom: 1rem; }

  .form-inline { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 10px; }
  .form-inline input, .form-inline select { flex: 1; }

  /* Tabla estilo moderno */
  table { border-collapse: separate; border-spacing: 0 10px; width: 100%; }
  thead tr { background-color: #ffe599; border-radius: 12px; }
  th, td { padding: 12px 15px; }
  tbody tr { background-color: #fff8e1; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; }
  tbody tr:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }

  /* Botones */
  .btn-add, .btn-primary, .btn-danger {
    border-radius: 8px;
    padding: 6px 12px;
    font-weight: 500;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .btn-add { background: linear-gradient(135deg, #93c47d, #6aa84f); color: white; }
  .btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
  .btn-primary { background: linear-gradient(135deg, #6fa8dc, #3d85c6); color: white; }
  .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }
  .btn-danger { background: linear-gradient(135deg, #e06666, #cc0000); color: white; }
  .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,0,0,0.2); }

  #totalCompra { font-weight: bold; }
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
  <a href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i> Proveedores</a>
  <a href="{{ route('compras.index') }}" class="active"><i class="bi bi-cart-plus"></i> Compras</a>
  <a href="{{ route('ventas.index') }}"><i class="bi bi-truck"></i> Ventas</a>
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
  </form>
  <button class="btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</button>
</div>

<!-- Contenido -->
<div class="content">
  <h3>Registrar Compra</h3>

  <!-- Datos del usuario, proveedor y fecha -->
  <div class="mb-4">
    <div class="mb-2">
      <label>Usuario:</label>
      <input type="text" class="form-control" id="usuario" value="{{ $user->nombre }}" readonly>
    </div>
    <div class="mb-2">
      <label>Proveedor:</label>
      <select class="form-select" id="proveedor">
        @foreach($proveedores as $proveedor)
          <option value="{{ $proveedor->id }}">{{ $proveedor->nombre }}</option>
        @endforeach
      </select>
    </div>
    <div class="mb-2">
      <label>Fecha:</label>
      <input type="text" class="form-control" id="fecha" value="{{ now()->format('Y-m-d') }}" readonly>
    </div>
  </div>

  <!-- Productos -->
  <h5>Productos</h5>
  <div id="productosContainer"></div>
  <button class="btn btn-add mb-3" onclick="agregarProductoFila()">Agregar Producto</button>

  <!-- Tabla Ticket -->
  <h5>Ticket de Compra</h5>
  <table class="table table-borderless">
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio Compra</th>
        <th>Subtotal</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody id="ticketBody"></tbody>
    <tfoot>
      <tr>
        <th colspan="3">Total</th>
        <th id="totalCompra">$0.00</th>
        <th></th>
      </tr>
    </tfoot>
  </table>

  <button class="btn btn-add" onclick="guardarCompra()">Guardar Compra</button>
  <button class="btn btn-primary mt-2" onclick="generarPDF()">Generar PDF</button>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
  const productos = @json($productos);

  function agregarProductoFila() {
    const container = document.getElementById('productosContainer');
    const row = document.createElement('div');
    row.className = 'form-inline';

    const select = document.createElement('select');
    select.className = 'form-select';
    select.onchange = actualizarSubtotal;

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
    cantidad.oninput = actualizarSubtotal;

    const precio = document.createElement('input');
    precio.type = 'number';
    precio.step = '0.01';
    precio.value = select.selectedOptions[0].dataset.precio;
    precio.className = 'form-control';
    precio.oninput = actualizarSubtotal;

    const subtotal = document.createElement('input');
    subtotal.type = 'text';
    subtotal.className = 'form-control';
    subtotal.value = (cantidad.value * precio.value).toFixed(2);
    subtotal.readOnly = true;

    const btnEliminar = document.createElement('button');
    btnEliminar.type = 'button';
    btnEliminar.className = 'btn btn-danger';
    btnEliminar.innerText = 'Eliminar';
    btnEliminar.onclick = () => { row.remove(); actualizarTotal(); };

    row.appendChild(select);
    row.appendChild(cantidad);
    row.appendChild(precio);
    row.appendChild(subtotal);
    row.appendChild(btnEliminar);
    container.appendChild(row);

    actualizarTotal();
  }

  function actualizarSubtotal() {
    const container = document.getElementById('productosContainer');
    Array.from(container.children).forEach(row => {
      const select = row.children[0];
      const cantidad = row.children[1];
      const precio = row.children[2];
      const subtotal = row.children[3];
      subtotal.value = (cantidad.value * precio.value).toFixed(2);
    });
    actualizarTotal();
  }

  function actualizarTotal() {
    const container = document.getElementById('productosContainer');
    let total = 0;
    Array.from(container.children).forEach(row => total += parseFloat(row.children[3].value));
    document.getElementById('totalCompra').innerText = `$${total.toFixed(2)}`;
  }

  function guardarCompra() {
    const proveedorId = document.getElementById('proveedor').value;
    const fecha = document.getElementById('fecha').value;
    const usuarioId = {{ $user->id }};

    const container = document.getElementById('productosContainer');

    if(container.children.length === 0) {
        return alert("Agrega al menos un producto.");
    }

    let productosData = [];

    Array.from(container.children).forEach(row => {
        productosData.push({
            producto_id: row.children[0].value,
            cantidad: row.children[1].value,
            precio: row.children[2].value,
            subtotal: row.children[3].value
        });
    });

    fetch("{{ route('compras.store') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({
            usuario_id: usuarioId,
            proveedor_id: proveedorId,
            fecha: fecha,
            productos: productosData
        })
    })
    .then(res => res.json())
    .then(data => {
        alert("Compra guardada correctamente.");
        container.innerHTML = "";
    })
    .catch(err => console.error(err));
}

  function generarPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    const proveedor = document.getElementById('proveedor').selectedOptions[0].innerText;
    const usuario = document.getElementById('usuario').value;
    const fecha = document.getElementById('fecha').value;

    doc.setFontSize(16);
    doc.text("Papelería - Ticket de Compra", 105, 10, null, null, "center");
    doc.setFontSize(12);
    doc.text(`Usuario: ${usuario}`, 14, 20);
    doc.text(`Proveedor: ${proveedor}`, 14, 27);
    doc.text(`Fecha: ${fecha}`, 14, 34);

    const ticketBody = document.getElementById('ticketBody');
    const filas = Array.from(ticketBody.querySelectorAll('tr'));
    const data = filas.map(fila => Array.from(fila.querySelectorAll('td')).slice(0,4).map(td => td.innerText));

    doc.autoTable({
      startY: 45,
      head: [["Producto", "Cantidad", "Precio", "Subtotal"]],
      body: data,
      theme: 'grid',
      headStyles: { fillColor: [255, 229, 153] }
    });

    const total = document.getElementById('totalCompra').innerText;
    doc.text(`Total: ${total}`, 14, doc.lastAutoTable.finalY + 10);
    doc.save("ticket_compra.pdf");
  }

</script>
</body>
</html>
