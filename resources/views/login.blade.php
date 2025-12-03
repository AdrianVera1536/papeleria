<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Papelería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* === ESTILOS ORIGINALES === */
body { 
  margin: 0;
  height: 100vh; 
  display: flex; 
  justify-content: center; 
  align-items: center; 
  font-family: 'Arial', sans-serif;
  background: linear-gradient(120deg, #fdfaf6, #ffd966, #93c47d);
  background-size: 300% 300%;
  animation: gradientBG 10s ease infinite;
}
@keyframes gradientBG {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
.card { 
  padding: 2.5rem 2rem; 
  border-radius: 20px; 
  box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
  background: rgba(255, 255, 255, 0.95);
  position: relative;
  overflow: hidden;
  width: 100%;
  max-width: 400px;
  animation: fadeInUp 1s ease;
}
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px);}
  to { opacity: 1; transform: translateY(0);}
}
h3 { 
  color: #555; 
  text-align: center; 
  margin-bottom: 2rem; 
  font-weight: bold;
  font-size: 1.8rem;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
}
.form-control {
  border-radius: 12px;
  padding: 10px 15px;
  border: 1px solid #ccc;
  transition: 0.3s;
}
.form-control:focus {
  border-color: #93c47d;
  box-shadow: 0 0 8px rgba(147,196,125,0.3);
  outline: none;
}
.btn-login { 
  background: linear-gradient(45deg, #93c47d, #6aa84f); 
  color: white; 
  font-weight: bold; 
  border-radius: 12px;
  padding: 10px 0;
  transition: 0.4s;
}
.btn-login:hover {
  background: linear-gradient(45deg, #6aa84f, #4e8234);
  transform: translateY(-2px);
}
.text-link { 
  cursor: pointer; 
  color: #6fa8dc; 
  text-decoration: underline; 
  transition: 0.3s;
}
.text-link:hover { 
  color: #3d85c6; 
}
</style>
</head>
<body>

<div class="card">
  <h3>Inicio de sesión</h3>

  <!-- FORMULARIO DE LOGIN REAL DE LARAVEL -->
  <form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input id="email" type="email" 
             class="form-control @error('email') is-invalid @enderror" 
             name="email" value="{{ old('email') }}" required autofocus>
      @error('email')
        <span class="invalid-feedback" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Contraseña</label>
      <input id="password" type="password" 
             class="form-control @error('password') is-invalid @enderror" 
             name="password" required autocomplete="current-password">
      @error('password')
        <span class="invalid-feedback" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror
    </div>

    <div class="mb-3 form-check">
      <input class="form-check-input" type="checkbox" name="remember" id="remember">
      <label class="form-check-label" for="remember">Recordarme</label>
    </div>

    <button type="submit" class="btn btn-login w-100 mb-2">Ingresar</button>
  </form>

  <div class="d-flex justify-content-between mt-2">
    @if (Route::has('password.request'))
      <a class="text-link" href="{{ route('password.request') }}">Olvidé mi contraseña</a>
    @endif
    <a class="text-link" href="{{ route('register') }}">Registrarse</a>
  </div>

  <div class="mt-3 text-center">
    <a href="{{ route('info') }}" class="btn btn-secondary w-100">Regresar</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
