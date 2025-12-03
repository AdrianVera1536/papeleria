<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
  body { 
    background-color: #fdfaf6; 
    min-height: 100vh;
    display: flex;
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
  .sidebar a i {
    margin-right: 10px;
    font-size: 1.2rem;
    color: #93c47d;
  }
  .sidebar a:hover, .sidebar a.active {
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
    cursor: pointer;
  }

  /* Contenido */
  .content {
    margin-left: 220px;
    padding: 2rem;
    width: 100%;
  }

  h2 {
    color: #555;
    font-weight: bold;
    margin-bottom: 2rem;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
  }

  .card-stat {
    border-radius: 15px;
    text-align: center;
    padding: 1.5rem;
    color: white;
    margin-bottom: 20px;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
  }
  .card-stat::before {
    content: "";
    position: absolute;
    width: 200%;
    height: 200%;
    background: rgba(255,255,255,0.1);
    top: -50%;
    left: -50%;
    transform: rotate(45deg);
    animation: float 6s ease-in-out infinite;
  }
  @keyframes float {
    0%,100%{ transform: rotate(45deg) translate(0,0);}
    50%{ transform: rotate(45deg) translate(20px,20px);}
  }
  .card-stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
  }

  .bg-products { background: linear-gradient(135deg, #6fa8dc, #3d85c6); }
  .bg-sales { background: linear-gradient(135deg, #93c47d, #6aa84f); }
  .bg-purchases { background: linear-gradient(135deg, #f6b26b, #e69138); }
  .bg-clients { background: linear-gradient(135deg, #e06666, #cc0000); }

  .card-stat h5 {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    opacity: 0.9;
  }
  .card-stat h3 {
    font-size: 2rem;
    font-weight: bold;
    letter-spacing: 1px;
  }

  .card.p-3 {
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
  }
  .card.p-3:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
  }
  .card h5 {
    font-weight: bold;
    margin-bottom: 1rem;
    color: #555;
  }

  table {
    border-collapse: separate;
    border-spacing: 0 8px;
  }
  th {
    background-color: #ffd966;
    color: #555;
  }
  td {
    background-color: #fff8e1;
  }

  .summary-card {
    border-radius: 15px;
    padding: 1rem;
    color: white;
    transition: transform 0.3s, box-shadow 0.3s;
    cursor: pointer;
  }
  .summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
  }
  .bg-income { background: linear-gradient(135deg, #6aa84f, #93c47d); }
  .bg-expense { background: linear-gradient(135deg, #e06666, #cc0000); }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <h4 class="text-center mb-4 fw-bold">Papelería</h4>
  <a href="{{ route('dashboard') }}" class="active"><i class="bi bi-house-door"></i> Dashboard</a>
  <a href="{{ route('categorias.index') }}"><i class="bi bi-tags"></i> Categorías</a>
  <a href="{{ route('productos.index') }}"><i class="bi bi-box-seam"></i> Productos</a>
  <a href="{{ route('clientes.index') }}"><i class="bi bi-people"></i> Clientes</a>
  <a href="{{ route('proveedores.index') }}"><i class="bi bi-truck"></i> Proveedores</a>
  <a href="{{ route('compras.index') }}"><i class="bi bi-truck"></i> Compras</a>
  <a href="{{ route('ventas.index') }}"><i class="bi bi-truck"></i> Ventas</a>

  <!-- Formulario oculto para logout -->
  <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
  </form>
  <button class="btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Cerrar sesión</button>
</div>

<!-- Main content -->
<div class="content">
  <h2 class="mb-4">Bienvenido al Dashboard de Papelería</h2>

  <div class="row g-4 mb-4">
    <div class="col-md-3"><div class="card-stat bg-products"><h5>Productos</h5><h3>120</h3></div></div>
    <div class="col-md-3"><div class="card-stat bg-sales"><h5>Ventas</h5><h3>45</h3></div></div>
    <div class="col-md-3"><div class="card-stat bg-purchases"><h5>Compras</h5><h3>30</h3></div></div>
    <div class="col-md-3"><div class="card-stat bg-clients"><h5>Clientes</h5><h3>25</h3></div></div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="card p-3">
        <h5>Ventas por mes</h5>
        <canvas id="ventasChart"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3">
        <h5>Compras por mes</h5>
        <canvas id="comprasChart"></canvas>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-6"><div class="summary-card bg-income p-3"><h5>Ingresos Totales</h5><h3>$12,500</h3></div></div>
    <div class="col-md-6"><div class="summary-card bg-expense p-3"><h5>Egresos Totales</h5><h3>$7,200</h3></div></div>
  </div>

  <div class="card p-3 mb-4">
    <h5>Últimas Ventas</h5>
    <table class="table table-borderless">
      <thead><tr><th>Cliente</th><th>Fecha</th><th>Monto</th><th>Método</th></tr></thead>
      <tbody>
        <tr><td>Carlos Ruiz</td><td>2025-10-12</td><td>$1,500</td><td>Efectivo</td></tr>
        <tr><td>María López</td><td>2025-10-11</td><td>$2,200</td><td>Transferencia</td></tr>
        <tr><td>Juan Pérez</td><td>2025-10-10</td><td>$750</td><td>Tarjeta</td></tr>
      </tbody>
    </table>
  </div>

  <div class="card p-3 mb-4">
    <h5>Últimas Compras</h5>
    <table class="table table-borderless">
      <thead><tr><th>Proveedor</th><th>Fecha</th><th>Monto</th><th>Método</th></tr></thead>
      <tbody>
        <tr><td>Papeles del Norte</td><td>2025-10-10</td><td>$3,000</td><td>Transferencia</td></tr>
        <tr><td>Distribuciones ABC</td><td>2025-10-09</td><td>$1,800</td><td>Efectivo</td></tr>
      </tbody>
    </table>
  </div>

  <div class="row g-4">
    <div class="col-md-6">
      <div class="card p-3 bg-warning text-dark">
        <h5>Pagos Pendientes</h5>
        <p>2 facturas de clientes aún no han sido cobradas.</p>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card p-3 bg-info text-white">
        <h5>Recomendaciones</h5>
        <p>Revisa el stock de productos que están bajos para evitar quiebres.</p>
      </div>
    </div>
  </div>
</div>

<script>
const ventasData = {
  labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
  datasets: [{
    label: 'Ventas ($)',
    data: [500, 750, 400, 900, 650, 800],
    backgroundColor: ['#93c47d','#6aa84f','#93c47d','#6aa84f','#93c47d','#6aa84f'],
    borderColor: '#6aa84f',
    borderWidth: 1
  }]
};
const comprasData = {
  labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
  datasets: [{
    label: 'Compras ($)',
    data: [400, 600, 300, 800, 500, 700],
    backgroundColor: ['#f6b26b','#e69138','#f6b26b','#e69138','#f6b26b','#e69138'],
    borderColor: '#e69138',
    borderWidth: 1
  }]
};

new Chart(document.getElementById('ventasChart'), {
  type: 'bar',
  data: ventasData,
  options: { responsive: true, plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('comprasChart'), {
  type: 'bar',
  data: comprasData,
  options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
</body>
</html>
