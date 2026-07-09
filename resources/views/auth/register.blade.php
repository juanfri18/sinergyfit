<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SINERGYFIT - Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #2A5199; --bg-light: #f0f2f5; }

        body { 
            background-color: var(--bg-light); 
            background-image: linear-gradient(rgba(240, 242, 245, 0.60), rgba(240, 242, 245, 0.60)), url('{{ asset("images/background.webp") }}');
            background-size: 65%;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            font-family: 'Segoe UI', sans-serif; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            margin: 0; 
            padding: 20px; 
        }
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; padding: 2rem; background: white; }
        .btn-login { background-color: var(--primary-color); color: white; border-radius: 25px; font-weight: 600; padding: 12px; width: 100%; }
        .btn-login:hover { background-color: #1e3c72; color: white; }
        .icon-container { width: 70px; height: 70px; background: rgba(42, 81, 153, 0.1); color: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 1.5rem auto; }
    </style>
</head>
<body>

    <div class="login-card text-center mb-5 mt-5" style="max-width: 560px;">
        <div class="mb-3 text-center">
            <img src="{{ asset('images/logo.webp') }}" alt="SINERGYFIT Logo" style="height: 120px; width: auto; margin: 0 auto 1.5rem auto; display: block;">
        </div>
        <h3 class="mb-1 d-flex justify-content-center align-items-center" style="font-family: 'Arial Black', 'Segoe UI', sans-serif; text-transform: uppercase;">
            <span style="color: var(--primary-color); font-weight: 900; font-size: 2rem; letter-spacing: 2px; text-shadow: -2px 2px 0px rgba(42, 81, 153, 0.2), -4px 4px 0px rgba(42, 81, 153, 0.1);">SINERGY</span>
            <span style="background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 900; font-size: 2.4rem; font-style: italic; margin-left: -2px; padding-right: 8px; filter: drop-shadow(-2px 2px 4px rgba(255, 65, 108, 0.8)) drop-shadow(-4px 4px 0px rgba(255, 65, 108, 0.4));">FIT</span>
        </h3>
        <p class="text-muted mb-4 small">Crea tu cuenta de atleta.</p>

        @if ($errors->any())
            <div class="alert alert-danger text-start small">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/registro-usuario" method="POST" class="text-start">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">Nombre</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" name="nombre" class="form-control border-start-0 ps-0" placeholder="Tu nombre" value="{{ old('nombre') }}" required autofocus>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">Apellidos</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-user text-muted"></i></span>
                        <input type="text" name="apellidos" class="form-control border-start-0 ps-0" placeholder="Tus apellidos" value="{{ old('apellidos') }}" required>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="correo" class="form-control border-start-0 ps-0" placeholder="atleta@ejemplo.com" value="{{ old('correo') }}" required>
                </div>
            </div>

            <h6 class="text-muted fw-bold small text-uppercase mt-4 mb-2" style="letter-spacing: 0.5px;"><i class="fas fa-weight me-1"></i> Datos físicos y deportivos</h6>
            <div class="row g-3 mb-3">
                <div class="col-4">
                    <label class="form-label small fw-bold text-muted">Edad</label>
                    <input type="number" name="edad" class="form-control" placeholder="Ej: 28" value="{{ old('edad') }}" required>
                </div>
                <div class="col-4">
                    <label class="form-label small fw-bold text-muted">Altura (cm)</label>
                    <input type="number" name="altura" class="form-control" placeholder="Ej: 175" value="{{ old('altura') }}" required>
                </div>
                <div class="col-4">
                    <label class="form-label small fw-bold text-muted">Peso (kg)</label>
                    <input type="number" step="0.1" name="peso" class="form-control" placeholder="Ej: 75.5" value="{{ old('peso') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">Género</label>
                    <select name="genero" class="form-select" required>
                        <option value="" disabled {{ old('genero') ? '' : 'selected' }}>Selecciona...</option>
                        <option value="Hombre" {{ old('genero') === 'Hombre' ? 'selected' : '' }}>Hombre</option>
                        <option value="Mujer" {{ old('genero') === 'Mujer' ? 'selected' : '' }}>Mujer</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-muted">Nivel de Actividad</label>
                    <select name="nivel_actividad" class="form-select" required>
                        <option value="" disabled {{ old('nivel_actividad') ? '' : 'selected' }}>Selecciona...</option>
                        <option value="Sedentario" {{ old('nivel_actividad') === 'Sedentario' ? 'selected' : '' }}>Sedentario</option>
                        <option value="Ligero" {{ old('nivel_actividad') === 'Ligero' ? 'selected' : '' }}>Ligero</option>
                        <option value="Moderado" {{ old('nivel_actividad') === 'Moderado' ? 'selected' : '' }}>Moderado</option>
                        <option value="Intenso" {{ old('nivel_actividad') === 'Intenso' ? 'selected' : '' }}>Intenso</option>
                        <option value="Muy Intenso" {{ old('nivel_actividad') === 'Muy Intenso' ? 'selected' : '' }}>Muy Intenso</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="contrasena" class="form-control border-start-0 ps-0" placeholder="Mín. 8 caracteres" required>
                </div>
                <small class="text-muted" style="font-size: 0.75rem;">Debe incluir mayúscula, minúscula, número y símbolo.</small>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-muted">Confirmar Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="contrasena_confirmation" class="form-control border-start-0 ps-0" placeholder="Repite la contraseña" required>
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="acepta_terminos" id="aceptaTerminos" value="1" {{ old('acepta_terminos') ? 'checked' : '' }} required>
                <label class="form-check-label small text-muted" for="aceptaTerminos">
                    He leído y acepto la <a href="/legal/privacidad" target="_blank" style="color: var(--primary-color);">Política de Privacidad</a>
                    y los <a href="/legal/terminos" target="_blank" style="color: var(--primary-color);">Términos y Condiciones</a>.
                </label>
            </div>

            <button type="submit" class="btn btn-login shadow-sm mb-3">Registrarse</button>
        </form>

        @include('partials.social-login-buttons')

        <div class="text-center mt-3">
            <small class="text-muted">¿Ya tienes cuenta? <a href="/login" style="color: var(--primary-color); text-decoration: none; font-weight: bold;">Inicia Sesión</a></small>
        </div>
    </div>

    @include('partials.cookie-banner')

</body>
</html>
