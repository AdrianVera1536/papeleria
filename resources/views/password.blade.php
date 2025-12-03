<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recuperar contraseña</title>
<style>
/* === ESTILOS DEL FORMULARIO === */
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
  max-width: 420px;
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
  width: 100%;
  margin-top: 0.5rem;
  transition: 0.3s;
}
.form-control:focus {
  border-color: #93c47d;
  box-shadow: 0 0 8px rgba(147,196,125,0.3);
  outline: none;
}
.btn-primary {
  background: linear-gradient(45deg, #93c47d, #6aa84f); 
  color: white; 
  font-weight: bold; 
  border-radius: 12px;
  padding: 10px 0;
  width: 100%;
  border: none;
  cursor: pointer;
  transition: 0.4s;
  margin-top: 1rem;
}
.btn-primary:hover {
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
.invalid-feedback {
  color: red;
  font-size: 0.9rem;
  margin-top: 0.3rem;
}
.alert-success {
  color: green;
  font-size: 0.95rem;
  margin-bottom: 1rem;
}
</style>
</head>
<body>

<div class="card">
    <h3>¿Olvidaste tu contraseña?</h3>

    <p>No hay problema. Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>

    <!-- Mensaje de éxito -->
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-primary">Enviar enlace de restablecimiento</button>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('login') }}" class="text-link">Volver al login</a>
        </div>
    </form>
</div>

</body>
</html>
