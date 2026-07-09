<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SinergyFit - Lleva tu entrenamiento al siguiente nivel</title>
    <meta name="description" content="SinergyFit es tu entrenador personal digital: registra tus entrenamientos, sigue tu progreso con gráficas, cúmplete objetivos y gana logros. Gratis, en español, y pensado para que no dejes de entrenar.">
    <link rel="canonical" href="https://sinergyfit.eu/">

    <meta property="og:type" content="website">
    <meta property="og:title" content="SinergyFit - Lleva tu entrenamiento al siguiente nivel">
    <meta property="og:description" content="Registra tus entrenamientos, sigue tu progreso y cumple tus objetivos de fitness con SinergyFit. Regístrate gratis.">
    <meta property="og:url" content="https://sinergyfit.eu/">
    <meta property="og:image" content="{{ asset('images/logo.webp') }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="SinergyFit - Lleva tu entrenamiento al siguiente nivel">
    <meta name="twitter:description" content="Registra tus entrenamientos, sigue tu progreso y cumple tus objetivos de fitness con SinergyFit.">
    <meta name="twitter:image" content="{{ asset('images/logo.webp') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #2A5199; --bg-light: #f0f2f5; }

        body { font-family: 'Segoe UI', sans-serif; color: #212529; }

        .navbar-landing { background-color: var(--primary-color); padding: 1rem 0; }
        .brand-text { font-family: 'Arial Black', 'Segoe UI', sans-serif; text-transform: uppercase; }
        .brand-sinergy { color: #ffffff; font-weight: 900; font-size: 1.3rem; letter-spacing: 1.5px; }
        .brand-fit { background: linear-gradient(135deg, #FF416C 0%, #FF4B2B 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 900; font-size: 1.6rem; font-style: italic; }

        .btn-primary-brand { background-color: var(--primary-color); border-color: var(--primary-color); color: white; border-radius: 25px; font-weight: 600; padding: 10px 28px; }
        .btn-primary-brand:hover { background-color: #1e3c72; border-color: #1e3c72; color: white; }
        .btn-outline-brand { color: white; border: 2px solid rgba(255,255,255,0.7); border-radius: 25px; font-weight: 600; padding: 8px 26px; }
        .btn-outline-brand:hover { background: rgba(255,255,255,0.15); color: white; }

        .hero { background: linear-gradient(135deg, var(--primary-color) 0%, #1e3c72 100%); color: white; padding: 5rem 0 6rem 0; }
        .hero h1 { font-weight: 800; font-size: 2.6rem; }
        .hero .lead { font-size: 1.2rem; opacity: 0.92; }

        .section-title { font-weight: 800; color: var(--primary-color); text-align: center; margin-bottom: 0.5rem; }
        .section-subtitle { text-align: center; color: #6c757d; max-width: 650px; margin: 0 auto 3rem auto; }

        .step-circle { width: 56px; height: 56px; border-radius: 50%; background: rgba(42,81,153,0.1); color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; font-weight: 800; margin: 0 auto 1rem auto; }

        .feature-card { border: none; border-radius: 15px; padding: 2rem 1.5rem; height: 100%; box-shadow: 0 5px 20px rgba(0,0,0,0.05); transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .feature-icon { width: 60px; height: 60px; border-radius: 50%; background: rgba(42,81,153,0.1); color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem; }

        .screenshot-frame { background: #fff; border-radius: 14px; box-shadow: 0 15px 40px rgba(0,0,0,0.12); overflow: hidden; border: 1px solid #eee; }
        .screenshot-frame .browser-bar { background: #f1f3f5; padding: 10px 14px; display: flex; gap: 6px; border-bottom: 1px solid #e9ecef; }
        .screenshot-frame .browser-dot { width: 10px; height: 10px; border-radius: 50%; background: #dcdfe3; }
        .screenshot-img { width: 100%; height: auto; display: block; }

        .cta-final { background: linear-gradient(135deg, var(--primary-color) 0%, #1e3c72 100%); color: white; padding: 4rem 0; text-align: center; }

        footer.landing-footer { background: #1c2b40; color: rgba(255,255,255,0.7); padding: 2rem 0; font-size: 0.9rem; }
        footer.landing-footer a { color: rgba(255,255,255,0.85); text-decoration: none; }
        footer.landing-footer a:hover { color: white; }
    </style>
</head>
<body>

    <nav class="navbar-landing">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="/" class="d-flex align-items-center text-decoration-none">
                <img src="{{ asset('images/logo.webp') }}" alt="Logo SinergyFit" style="height: 42px; width: auto;" class="me-2">
                <span class="brand-text"><span class="brand-sinergy">SINERGY</span><span class="brand-fit">FIT</span></span>
            </a>
            <div class="d-flex gap-2">
                <a href="/login" class="btn btn-outline-brand btn-sm">Iniciar sesión</a>
                <a href="/registro-usuario" class="btn btn-light btn-sm fw-bold" style="border-radius: 25px; color: var(--primary-color);">Regístrate gratis</a>
            </div>
        </div>
    </nav>

    <header class="hero text-center">
        <div class="container">
            <h1>Lleva tu entrenamiento al siguiente nivel</h1>
            <p class="lead mx-auto" style="max-width: 620px;">
                Registra tus entrenamientos, sigue tu progreso con gráficas claras y cumple tus
                objetivos de fitness. Todo en un solo sitio, en español y gratis.
            </p>
            <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                <a href="/registro-usuario" class="btn btn-light btn-lg fw-bold" style="border-radius: 25px; color: var(--primary-color);">
                    <i class="fas fa-rocket me-2"></i>Regístrate gratis
                </a>
                <a href="/login" class="btn btn-outline-brand btn-lg">Ya tengo cuenta</a>
            </div>
        </div>
    </header>

    <section class="py-5 py-md-6" style="padding-top: 4rem; padding-bottom: 4rem;">
        <div class="container">
            <h2 class="section-title">¿Qué es SinergyFit?</h2>
            <p class="section-subtitle">
                SinergyFit es tu compañero digital de entrenamiento: un espacio donde anotar cada
                sesión de fuerza, carrera o caminata, ver tu evolución de peso y rendimiento, marcarte
                metas realistas y mantenerte motivado con un sistema de rachas y logros. Sin
                complicaciones, sin hojas de cálculo, sin excusas.
            </p>
        </div>
    </section>

    <section class="py-5" style="background: var(--bg-light);">
        <div class="container">
            <h2 class="section-title">Cómo funciona</h2>
            <p class="section-subtitle">Cuatro pasos, y ya tienes tu progreso bajo control.</p>
            <div class="row g-4 text-center">
                <div class="col-md-3">
                    <div class="step-circle">1</div>
                    <h6 class="fw-bold">Regístrate</h6>
                    <small class="text-muted">Crea tu cuenta y cuéntanos tus datos: edad, altura, peso y nivel de actividad.</small>
                </div>
                <div class="col-md-3">
                    <div class="step-circle">2</div>
                    <h6 class="fw-bold">Anota tus entrenamientos</h6>
                    <small class="text-muted">Fuerza, carrera o caminata — con series, distancia, ritmo o sensación de esfuerzo.</small>
                </div>
                <div class="col-md-3">
                    <div class="step-circle">3</div>
                    <h6 class="fw-bold">Sigue tu progreso</h6>
                    <small class="text-muted">Gráficas de peso, calendario de actividad y estadísticas siempre a mano.</small>
                </div>
                <div class="col-md-3">
                    <div class="step-circle">4</div>
                    <h6 class="fw-bold">Cumple objetivos</h6>
                    <small class="text-muted">Márcate metas, gana logros y mantén tu racha de días activos.</small>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="padding-top: 4rem; padding-bottom: 4rem;">
        <div class="container">
            <h2 class="section-title">Todo lo que necesitas para no dejarlo</h2>
            <p class="section-subtitle">Funciones pensadas para el día a día de quien entrena en serio.</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-dumbbell"></i></div>
                        <h6 class="fw-bold">Entrenamientos de fuerza y cardio</h6>
                        <p class="text-muted small mb-0">Registra series, repeticiones y carga, o distancia y ritmo si prefieres correr o caminar.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                        <h6 class="fw-bold">Estadísticas y evolución de peso</h6>
                        <p class="text-muted small mb-0">Gráficas claras de tu progreso semanal, para ver de un vistazo si vas por buen camino.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="far fa-calendar-alt"></i></div>
                        <h6 class="fw-bold">Calendario de actividad</h6>
                        <p class="text-muted small mb-0">Visualiza cada sesión en su día y detecta de un vistazo tus semanas más flojas.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-bullseye"></i></div>
                        <h6 class="fw-bold">Objetivos personalizados</h6>
                        <p class="text-muted small mb-0">Marca metas de peso, entrenamientos o rendimiento y sigue tu progreso hacia ellas.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-fire"></i></div>
                        <h6 class="fw-bold">Rachas que te mantienen activo</h6>
                        <p class="text-muted small mb-0">No rompas la cadena: SinergyFit cuenta tus días consecutivos de entrenamiento.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-trophy"></i></div>
                        <h6 class="fw-bold">Logros y gamificación</h6>
                        <p class="text-muted small mb-0">Desbloquea medallas a medida que avanzas y suma puntos por tu constancia.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" style="background: var(--bg-light);">
        <div class="container">
            <h2 class="section-title">Así se ve SinergyFit</h2>
            <p class="section-subtitle">Un vistazo rápido a tu panel de entrenamiento.</p>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="screenshot-frame">
                        <div class="browser-bar">
                            <span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span>
                        </div>
                        <img src="{{ asset('images/landing/dashboard.webp') }}" alt="Panel de inicio de SinergyFit con peso, grasa corporal y progreso semanal" class="screenshot-img" loading="lazy">
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="screenshot-frame">
                        <div class="browser-bar">
                            <span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span>
                        </div>
                        <img src="{{ asset('images/landing/calendario.webp') }}" alt="Calendario de entrenamientos de SinergyFit" class="screenshot-img" loading="lazy">
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="screenshot-frame">
                        <div class="browser-bar">
                            <span class="browser-dot"></span><span class="browser-dot"></span><span class="browser-dot"></span>
                        </div>
                        <img src="{{ asset('images/landing/estadisticas.webp') }}" alt="Estadísticas de entrenamiento y objetivos en SinergyFit" class="screenshot-img" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-final">
        <div class="container">
            <h2 class="fw-bold mb-2">¿Listo para empezar a entrenar en serio?</h2>
            <p class="mb-4" style="opacity: 0.9;">Crear tu cuenta es gratis y solo lleva un par de minutos.</p>
            <a href="/registro-usuario" class="btn btn-light btn-lg fw-bold" style="border-radius: 25px; color: var(--primary-color);">
                <i class="fas fa-user-plus me-2"></i>Crear mi cuenta gratis
            </a>
        </div>
    </section>

    <footer class="landing-footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} SinergyFit. Todos los derechos reservados.</span>
            <div class="d-flex flex-wrap gap-3">
                <a href="/login">Iniciar sesión</a>
                <a href="/registro-usuario">Registrarse</a>
                <a href="{{ route('legal.aviso') }}">Aviso Legal</a>
                <a href="{{ route('legal.privacidad') }}">Privacidad</a>
                <a href="{{ route('legal.cookies') }}">Cookies</a>
                <a href="{{ route('legal.terminos') }}">Términos</a>
            </div>
        </div>
    </footer>

    @include('partials.cookie-banner')

</body>
</html>
