<!-- resources/views/info.blade.php -->
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bienvenido | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
  /* Base y fondo animado */
  body {
    font-family: 'Arial', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #fff8e1, #fdfaf6);
    overflow-x: hidden;
  }

  /* Navbar */
  .navbar {
    background-color: #ffd966;
    padding: 1rem 2rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  }
  .navbar .btn-login {
    background-color: #93c47d;
    color: white;
    font-weight: bold;
    transition: 0.3s;
  }
  .navbar .btn-login:hover {
    background-color: #6aa84f;
  }

  /* Hero */
  .hero {
    text-align: center;
    padding: 80px 20px 60px 20px;
    animation: fadeIn 1s ease-in-out;
  }
  .hero h1 {
    color: #ffb347;
    font-weight: bold;
    font-size: 3rem;
    margin-bottom: 20px;
    text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
    animation: fadeSlide 1.2s ease-in-out;
  }
  .hero p {
    font-size: 1.2rem;
    color: #555;
    margin-bottom: 40px;
    animation: fadeSlide 1.5s ease-in-out;
  }

  /* Features centrados */
  .features-container {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 30px;
    margin: 60px 20px;
  }
  .feature-card {
    background-color: #fff8e1;
    border-radius: 15px;
    padding: 30px 20px;
    width: 250px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.4s, box-shadow 0.4s;
    opacity: 0;
    transform: translateY(20px);
  }
  .feature-card.visible {
    opacity: 1;
    transform: translateY(0);
  }
  .feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  }
  .feature-card i {
    font-size: 3rem;
    color: #ffd966;
    margin-bottom: 15px;
  }
  .feature-card h5 {
    font-weight: bold;
    margin-bottom: 10px;
    color: #555;
  }
  .feature-card p {
    font-size: 0.95rem;
    color: #777;
  }

  /* Sección estadísticas */
  .stats {
    background: #fdfaf6;
    padding: 60px 20px;
    text-align: center;
  }
  .stats h2 {
    margin-bottom: 40px;
    color: #ffb347;
  }
  .progress {
    height: 25px;
    margin-bottom: 20px;
  }
  .progress-bar {
    background-color: #93c47d;
    transition: width 2s ease;
  }

  /* Servicios */
  .services {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
    padding: 60px 20px;
  }
  .service-card {
    background-color: #fff8e1;
    border-radius: 12px;
    padding: 25px;
    width: 220px;
    text-align: center;
    transition: transform 0.4s, box-shadow 0.4s;
  }
  .service-card:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  }
  .service-card i {
    font-size: 2.5rem;
    color: #ffb347;
    margin-bottom: 15px;
  }
  .service-card h6 {
    font-weight: bold;
    margin-bottom: 10px;
  }

  /* Testimonios */
  .testimonials {
    background-color: #fff8e1;
    padding: 60px 20px;
    text-align: center;
  }
  .testimonial-card {
    display: inline-block;
    background-color: #ffd966;
    border-radius: 15px;
    padding: 20px;
    margin: 10px;
    width: 250px;
    color: #fff;
    font-style: italic;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: transform 0.4s;
  }
  .testimonial-card:hover {
    transform: translateY(-10px);
  }

  /* Footer */
  footer {
    text-align: center;
    padding: 30px;
    background-color: #ffd966;
    color: #555;
  }

  /* Animaciones */
  @keyframes fadeIn { from { opacity: 0;} to {opacity:1;} }
  @keyframes fadeSlide { from { opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }

</style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <a class="navbar-brand fw-bold" href="#">Papelería</a>
    <div class="ms-auto">
      <!-- usamos route('login') para que apunte a la ruta de Laravel -->
      <button class="btn btn-login" onclick="goLogin()">
        <i class="bi bi-box-arrow-in-right"></i> Login
      </button>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <h1>Bienvenido a Papelería</h1>
    <p>Organiza productos, clientes, proveedores, ventas y compras de manera profesional y eficiente.</p>
  </section>

  <!-- Features centrados -->
  <section class="features-container">
    <div class="feature-card"><i class="bi bi-cart-check"></i><h5>Ventas y Compras</h5><p>Lleva control total de transacciones y tickets profesionales.</p></div>
    <div class="feature-card"><i class="bi bi-box-seam"></i><h5>Productos y Stock</h5><p>Gestiona inventario, precios y alertas de stock de manera eficiente.</p></div>
    <div class="feature-card"><i class="bi bi-currency-dollar"></i><h5>Pagos y Finanzas</h5><p>Registra pagos, métodos de cobro y genera reportes financieros completos.</p></div>
    <div class="feature-card"><i class="bi bi-gear"></i><h5>Gestión Eficiente</h5><p>Optimiza todos tus procesos administrativos y ahorra tiempo.</p></div>
  </section>

  <!-- Estadísticas -->
  <section class="stats">
    <h2>Estadísticas de la Papelería</h2>
    <p>Monitorea tu rendimiento en ventas, compras y stock</p>
    <div class="container" style="max-width:600px;">
      <div class="mb-3">Ventas: <span id="ventasVal">0%</span></div>
      <div class="progress"><div class="progress-bar" role="progressbar" id="ventasBar" style="width:0%">0%</div></div>
      <div class="mb-3">Compras: <span id="comprasVal">0%</span></div>
      <div class="progress"><div class="progress-bar" role="progressbar" id="comprasBar" style="width:0%">0%</div></div>
      <div class="mb-3">Stock Disponible: <span id="stockVal">0%</span></div>
      <div class="progress"><div class="progress-bar" role="progressbar" id="stockBar" style="width:0%">0%</div></div>
    </div>
  </section>

  <!-- Servicios -->
  <section class="services">
    <div class="service-card"><i class="bi bi-receipt"></i><h6>Tickets Profesionales</h6><p>Genera tickets de ventas y compras listos para impresión.</p></div>
    <div class="service-card"><i class="bi bi-bar-chart-line"></i><h6>Reportes Detallados</h6><p>Visualiza estadísticas y gráficos de tu negocio.</p></div>
    <div class="service-card"><i class="bi bi-gear-wide-connected"></i><h6>Automatización</h6><p>Reduce tareas repetitivas y ahorra tiempo.</p></div>
    <div class="service-card"><i class="bi bi-shield-check"></i><h6>Seguridad</h6><p>Protege la información de tu empresa con acceso controlado.</p></div>
  </section>

  <!-- Testimonios -->
  <section class="testimonials">
    <h2>Testimonios</h2>
    <div class="testimonial-card">"Esta papelería digital hizo que mi negocio sea mucho más organizado!" - Juan P.</div>
    <div class="testimonial-card">"El control de stock y pagos es increíblemente fácil." - Ana M.</div>
    <div class="testimonial-card">"Generar tickets y reportes nunca fue tan sencillo." - Carlos R.</div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Papelería | info@papeleria.com | +52 123 456 7890</p>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // botón redirige a la ruta 'login' definida en Laravel (esto se renderiza por Blade)
  function goLogin() { window.location.href = '{{ route("login") }}'; }

  // Animar progreso
  window.addEventListener('load', () => {
    let ventas = 75;
    let compras = 60;
    let stock = 90;
    animateBar('ventasBar','ventasVal',ventas);
    animateBar('comprasBar','comprasVal',compras);
    animateBar('stockBar','stockVal',stock);

    // Animar feature cards
    const cards = document.querySelectorAll('.feature-card');
    cards.forEach((card,i) => {
      setTimeout(()=>{ card.classList.add('visible'); }, i*300);
    });
  });

  function animateBar(barId,valId,percent) {
    let width = 0;
    const bar = document.getElementById(barId);
    const val = document.getElementById(valId);
    const interval = setInterval(()=>{
      if(width >= percent) clearInterval(interval);
      else { width++; bar.style.width = width+'%'; bar.innerText = width+'%'; val.innerText = width+'%'; }
    }, 20);
  }
</script>
</body>
</html>
