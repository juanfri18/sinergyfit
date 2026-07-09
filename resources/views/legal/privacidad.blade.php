@extends('layouts.legal')

@section('titulo', 'Política de Privacidad')

@section('contenido')
<h2>1. Responsable del tratamiento</h2>
<p>
    Juan Francisco Cortejosa Galindo, con domicilio en Barbate (Cádiz) y correo de contacto
    Juanfranciscocort@gmail.com, es el responsable del tratamiento de los datos personales
    recogidos a través de SinergyFit. El NIF está disponible previa solicitud a través de
    dicho correo.
</p>

<h2>2. Qué datos recogemos</h2>
<p>Al registrarte y usar SinergyFit podemos tratar los siguientes datos:</p>
<ul>
    <li><strong>Datos de cuenta:</strong> nombre, apellidos, correo electrónico y contraseña (cifrada).</li>
    <li><strong>Datos de perfil físico:</strong> edad, altura, peso, género y nivel de actividad.</li>
    <li><strong>Datos de actividad:</strong> entrenamientos registrados, series, repeticiones, distancias, objetivos, logros conseguidos y fotografía de perfil (opcional).</li>
    <li><strong>Datos técnicos:</strong> dirección IP, cookies técnicas de sesión (ver <a href="{{ route('legal.cookies') }}">Política de Cookies</a>).</li>
    <li><strong>Datos de proveedores de login social</strong> (si inicias sesión con Google u otros): nombre, correo e identificador de la cuenta usada para iniciar sesión.</li>
</ul>

<div class="alert alert-light border small">
    <i class="fas fa-heart-pulse me-2" style="color: var(--primary-color);"></i>
    <strong>Sobre tus datos físicos (peso, altura, % de grasa corporal):</strong> estos datos
    pueden considerarse datos relativos a la salud según el artículo 9 del RGPD, una
    categoría especial de datos con protección reforzada. Solo los tratamos con tu
    consentimiento explícito, para ofrecerte las funciones de seguimiento de la propia
    aplicación, y nunca los compartimos con terceros con fines comerciales.
</div>

<h2>3. Finalidad del tratamiento</h2>
<ul>
    <li>Gestionar tu registro y tu cuenta de usuario.</li>
    <li>Prestar el servicio de seguimiento de entrenamientos, objetivos, estadísticas y logros.</li>
    <li>Calcular estimaciones orientativas (como el % de grasa corporal) a partir de tus propios datos.</li>
    <li>Garantizar la seguridad de la cuenta y prevenir usos fraudulentos.</li>
</ul>

<h2>4. Base legal</h2>
<p>
    El tratamiento se basa en la ejecución del contrato de prestación del servicio (al
    registrarte aceptas estas condiciones) y, para los datos de salud/físicos, en tu
    consentimiento explícito, que puedes retirar en cualquier momento eliminando esos datos
    desde tu perfil o solicitando la baja de tu cuenta.
</p>

<h2>5. Conservación de los datos</h2>
<p>
    Conservamos tus datos mientras mantengas tu cuenta activa. Si solicitas la baja,
    eliminamos o anonimizamos tus datos personales, salvo que la ley exija conservar
    determinada información durante un plazo mayor.
</p>

<h2>6. Destinatarios y encargados del tratamiento</h2>
<p>
    Tus datos se almacenan en los servidores de nuestro proveedor de hosting (Hostinger).
    Si utilizas el inicio de sesión con Google, dicho proveedor procesa los datos
    estrictamente necesarios para autenticarte, conforme a su propia política de
    privacidad. No vendemos ni cedemos tus datos a terceros con fines publicitarios.
</p>

<h2>7. Tus derechos</h2>
<p>Puedes ejercer en cualquier momento, escribiendo a Juanfranciscocort@gmail.com, los siguientes derechos:</p>
<ul>
    <li><strong>Acceso:</strong> saber qué datos tenemos sobre ti.</li>
    <li><strong>Rectificación:</strong> corregir datos inexactos (también puedes hacerlo tú mismo desde "Mi Perfil").</li>
    <li><strong>Supresión:</strong> solicitar la eliminación de tu cuenta y tus datos ("derecho al olvido").</li>
    <li><strong>Portabilidad:</strong> recibir tus datos en un formato estructurado.</li>
    <li><strong>Oposición y limitación:</strong> oponerte a determinados tratamientos.</li>
</ul>
<p>
    También tienes derecho a presentar una reclamación ante la Agencia Española de
    Protección de Datos (<a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>)
    si consideras que el tratamiento no se ajusta a la normativa.
</p>

<h2>8. Menores de edad</h2>
<p>
    SinergyFit no está dirigida a menores de 14 años. Si detectamos una cuenta creada por
    un menor sin el consentimiento de sus padres o tutores, procederemos a eliminarla.
</p>
@endsection
