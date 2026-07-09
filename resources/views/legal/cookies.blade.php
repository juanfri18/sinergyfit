@extends('layouts.legal')

@section('titulo', 'Política de Cookies')

@section('contenido')
<h2>1. ¿Qué son las cookies?</h2>
<p>
    Las cookies son pequeños archivos que un sitio web guarda en tu navegador para
    recordar información entre visitas, como mantener tu sesión iniciada.
</p>

<h2>2. Cookies que usa SinergyFit</h2>
<p>
    Actualmente SinergyFit solo utiliza <strong>cookies técnicas o esenciales</strong>,
    necesarias para el funcionamiento básico del sitio. Este tipo de cookies está exenta de
    solicitar consentimiento según la normativa (art. 22.2 LSSI-CE), aunque igualmente te
    informamos de ellas:
</p>
<table class="table table-sm table-bordered mt-3">
    <thead class="table-light">
        <tr>
            <th>Cookie</th>
            <th>Finalidad</th>
            <th>Duración</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>sinergyfit_session</code></td>
            <td>Mantiene tu sesión iniciada mientras usas la aplicación.</td>
            <td>De sesión / hasta cierre de sesión</td>
        </tr>
        <tr>
            <td><code>XSRF-TOKEN</code></td>
            <td>Protección contra ataques de falsificación de peticiones (seguridad).</td>
            <td>De sesión</td>
        </tr>
    </tbody>
</table>

<p>
    No utilizamos cookies de analítica, publicidad ni de seguimiento de terceros. Si esto
    cambia en el futuro, actualizaremos esta política y te pediremos tu consentimiento
    explícito antes de instalarlas.
</p>

<h2>3. Cómo gestionar o eliminar las cookies</h2>
<p>
    Puedes permitir, bloquear o eliminar las cookies instaladas en tu equipo mediante la
    configuración de tu navegador. Ten en cuenta que bloquear la cookie de sesión impedirá
    que puedas mantener la sesión iniciada en SinergyFit.
</p>
<ul>
    <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener">Google Chrome</a></li>
    <li><a href="https://support.mozilla.org/es/kb/habilitar-y-deshabilitar-cookies-sitios-web-rastrear-preferencias" target="_blank" rel="noopener">Mozilla Firefox</a></li>
    <li><a href="https://support.apple.com/es-es/guide/safari/sfri11471/mac" target="_blank" rel="noopener">Safari</a></li>
    <li><a href="https://support.microsoft.com/es-es/microsoft-edge" target="_blank" rel="noopener">Microsoft Edge</a></li>
</ul>
@endsection
