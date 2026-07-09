<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SINERGYFIT - Completa tu perfil</title>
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
        .login-card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 560px; padding: 2rem; background: white; }
        .btn-login { background-color: var(--primary-color); color: white; border-radius: 25px; font-weight: 600; padding: 12px; width: 100%; }
        .btn-login:hover { background-color: #1e3c72; color: white; }
    </style>
</head>
<body>

    <div class="login-card text-center mb-5 mt-5">
        <div class="mb-3 text-center">
            <img src="{{ asset('images/logo.webp') }}" alt="SINERGYFIT Logo" style="height: 100px; width: auto; margin: 0 auto 1rem auto; display: block;">
        </div>
        <h4 class="mb-1 fw-bold" style="color: var(--primary-color);">¡Ya casi está!</h4>
        <p class="text-muted mb-4 small">Completa estos datos para poder usar SinergyFit (los necesitamos para tus estadísticas y objetivos).</p>

        @if ($errors->any())
            <div class="alert alert-danger text-start small">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/completar-perfil" method="POST" class="text-start">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Apellidos</label>
                <input type="text" name="apellidos" class="form-control" placeholder="Tus apellidos" value="{{ old('apellidos') }}" required autofocus>
            </div>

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

            @unless($yaAceptoTerminos)
                <div class="form-check mb-3 text-start">
                    <input class="form-check-input" type="checkbox" name="acepta_terminos" id="aceptaTerminos" value="1" {{ old('acepta_terminos') ? 'checked' : '' }} required>
                    <label class="form-check-label small text-muted" for="aceptaTerminos">
                        He leído y acepto la <a href="/legal/privacidad" target="_blank" style="color: var(--primary-color);">Política de Privacidad</a>
                        y los <a href="/legal/terminos" target="_blank" style="color: var(--primary-color);">Términos y Condiciones</a>.
                    </label>
                </div>
            @endunless

            <button type="submit" class="btn btn-login shadow-sm mb-3">Guardar y continuar</button>
        </form>
    </div>

    @include('partials.cookie-banner')

</body>
</html>
