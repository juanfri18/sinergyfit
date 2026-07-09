@extends('layouts.legal')

@section('titulo', 'Términos y Condiciones')

@section('contenido')
<h2>1. Objeto</h2>
<p>
    Estos Términos y Condiciones regulan el uso de SinergyFit, una aplicación web para el
    registro y seguimiento de entrenamientos, objetivos y métricas físicas personales. El
    registro en SinergyFit implica la aceptación íntegra de estos términos.
</p>

<h2>2. Registro de cuenta</h2>
<ul>
    <li>Para usar SinergyFit debes registrarte facilitando datos veraces y actualizados.</li>
    <li>Eres responsable de mantener la confidencialidad de tu contraseña y de toda la actividad realizada desde tu cuenta.</li>
    <li>Debes notificarnos cualquier uso no autorizado de tu cuenta tan pronto como tengas constancia de ello.</li>
    <li>Puedes registrarte manualmente o mediante inicio de sesión social (Google y, próximamente, otros proveedores).</li>
</ul>

<h2>3. Uso del servicio</h2>
<p>Al usar SinergyFit te comprometes a:</p>
<ul>
    <li>No introducir datos falsos o de terceros sin su consentimiento.</li>
    <li>No utilizar la aplicación con fines ilícitos o que puedan dañar a otros usuarios o al propio servicio.</li>
    <li>No intentar acceder a cuentas ajenas ni a áreas restringidas del sistema.</li>
</ul>

<h2>4. Naturaleza del servicio — no es asesoramiento médico</h2>
<p>
    SinergyFit es una herramienta de registro y seguimiento personal de actividad física.
    Los cálculos y estimaciones mostrados (por ejemplo, el porcentaje estimado de grasa
    corporal) son orientativos y se basan en fórmulas generales, <strong>no en una
    valoración médica individualizada</strong>. Antes de iniciar cualquier programa de
    entrenamiento o cambio significativo en tu actividad física, consulta con un
    profesional sanitario o del deporte.
</p>

<h2>5. Baja y eliminación de cuenta</h2>
<p>
    Puedes solicitar en cualquier momento la eliminación de tu cuenta y de los datos
    asociados escribiendo a Juanfranciscocort@gmail.com. Nos reservamos el derecho de suspender
    o eliminar cuentas que incumplan estos términos.
</p>

<h2>6. Propiedad intelectual</h2>
<p>
    El código, diseño y contenidos de SinergyFit están protegidos por derechos de propiedad
    intelectual. Los datos que introduces (tus entrenamientos, métricas, etc.) son tuyos;
    solo los tratamos para prestarte el servicio, conforme a la
    <a href="{{ route('legal.privacidad') }}">Política de Privacidad</a>.
</p>

<h2>7. Modificaciones</h2>
<p>
    Podemos actualizar estos Términos y Condiciones para adaptarlos a cambios legales o del
    propio servicio. Te avisaremos de cambios relevantes y, si continúas usando SinergyFit
    tras dicho aviso, se entenderá que los aceptas.
</p>

<h2>8. Legislación y jurisdicción</h2>
<p>
    Estos términos se rigen por la legislación española. Cualquier controversia se someterá
    a los juzgados y tribunales competentes conforme a la normativa aplicable en materia de
    consumidores y usuarios.
</p>
@endsection
