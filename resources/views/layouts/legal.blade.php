<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SinergyFit - @yield('titulo')</title>
    <meta name="robots" content="noindex, follow">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #2A5199; }
        body { font-family: 'Segoe UI', sans-serif; color: #212529; background: #f8f9fa; }
        .navbar-legal { background-color: var(--primary-color); padding: 0.9rem 0; }
        .brand-text { font-family: 'Arial Black', 'Segoe UI', sans-serif; text-transform: uppercase; }
        .brand-sinergy { color: #ffffff; font-weight: 900; font-size: 1.2rem; letter-spacing: 1px; }
        .brand-fit { background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 900; font-size: 1.45rem; font-style: italic; }
        .legal-card { background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); padding: 2.5rem; }
        .legal-card h1 { color: var(--primary-color); font-weight: 800; font-size: 1.6rem; margin-bottom: 0.25rem; }
        .legal-card h2 { color: var(--primary-color); font-weight: 700; font-size: 1.15rem; margin-top: 1.75rem; }
        .legal-card p, .legal-card li { color: #495057; line-height: 1.7; }
        .legal-updated { color: #adb5bd; font-size: 0.85rem; }
        .legal-nav a { color: var(--primary-color); text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .legal-nav a:hover { text-decoration: underline; }
        footer.legal-footer { background: #1c2b40; color: rgba(255,255,255,0.7); padding: 1.5rem 0; font-size: 0.85rem; margin-top: 3rem; }
        footer.legal-footer a { color: rgba(255,255,255,0.85); text-decoration: none; }
        footer.legal-footer a:hover { color: white; }
    </style>
</head>
<body>

    <nav class="navbar-legal">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="/" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo SinergyFit" style="height: 36px; width: auto;" class="me-2">
                <span class="brand-text"><span class="brand-sinergy">SINERGY</span><span class="brand-fit">FIT</span></span>
            </a>
            <a href="/" class="text-white text-decoration-none small"><i class="fas fa-arrow-left me-1"></i>Volver al inicio</a>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="legal-card">
                    <h1>@yield('titulo')</h1>
                    <p class="legal-updated">Última actualización: {{ $ultimaActualizacion ?? 'julio de 2026' }}</p>

                    @yield('contenido')

                    <div class="legal-nav d-flex flex-wrap gap-3 mt-5 pt-4 border-top">
                        <a href="{{ route('legal.aviso') }}">Aviso Legal</a>
                        <a href="{{ route('legal.privacidad') }}">Política de Privacidad</a>
                        <a href="{{ route('legal.cookies') }}">Política de Cookies</a>
                        <a href="{{ route('legal.terminos') }}">Términos y Condiciones</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="legal-footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} SinergyFit. Todos los derechos reservados.</span>
            <div class="d-flex gap-3">
                <a href="/login">Iniciar sesión</a>
                <a href="/registro-usuario">Registrarse</a>
            </div>
        </div>
    </footer>

</body>
</html>
