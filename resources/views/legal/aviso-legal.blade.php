@extends('layouts.legal')

@section('titulo', 'Aviso Legal')

@section('contenido')
<h2>1. Datos identificativos</h2>
<p>
    En cumplimiento del artículo 10 de la Ley 34/2002, de 11 de julio, de Servicios de la
    Sociedad de la Información y de Comercio Electrónico (LSSI-CE), se informa de los
    siguientes datos:
</p>
<ul>
    <li><strong>Titular:</strong> Juan Francisco Cortejosa Galindo</li>
    <li><strong>NIF:</strong> disponible previa solicitud a través del correo de contacto</li>
    <li><strong>Domicilio:</strong> Barbate (Cádiz), 11160</li>
    <li><strong>Correo electrónico de contacto:</strong> Juanfranciscocort@gmail.com</li>
    <li><strong>Sitio web:</strong> https://sinergyfit.eu</li>
</ul>

<h2>2. Objeto</h2>
<p>
    SinergyFit es una aplicación web para el registro y seguimiento de entrenamientos,
    métricas físicas, objetivos y logros deportivos personales. El acceso y uso del sitio
    atribuye la condición de usuario y supone la aceptación de este Aviso Legal, de la
    <a href="{{ route('legal.privacidad') }}">Política de Privacidad</a> y de los
    <a href="{{ route('legal.terminos') }}">Términos y Condiciones</a>.
</p>

<h2>3. Condiciones de acceso y uso</h2>
<p>
    El acceso a determinadas funcionalidades de SinergyFit requiere registro previo. El
    usuario se compromete a facilitar información veraz y a hacer un uso lícito del
    servicio, sin realizar actividades que puedan dañar, inutilizar o sobrecargar el sitio,
    o impedir su normal utilización por otros usuarios.
</p>

<h2>4. Propiedad intelectual e industrial</h2>
<p>
    El diseño, código fuente, logotipos, textos e imágenes de SinergyFit son propiedad de
    su titular o se utilizan con la correspondiente autorización, y están protegidos por la
    normativa de propiedad intelectual e industrial. Queda prohibida su reproducción,
    distribución o transformación sin autorización expresa.
</p>

<h2>5. Exclusión de responsabilidad</h2>
<p>
    SinergyFit es una herramienta de registro y seguimiento personal, no un servicio de
    asesoramiento médico, nutricional o deportivo profesional. Las estimaciones de
    calorías, grasa corporal u otros cálculos mostrados son aproximaciones orientativas y
    no sustituyen la valoración de un profesional sanitario. El titular no se hace
    responsable del uso indebido de la información facilitada por los usuarios ni de las
    decisiones tomadas a partir de los datos mostrados en la aplicación.
</p>

<h2>6. Legislación aplicable</h2>
<p>
    Las presentes condiciones se rigen por la legislación española. Para cualquier
    controversia derivada del uso del sitio, las partes se someten a los juzgados y
    tribunales que correspondan conforme a la normativa vigente de protección de
    consumidores.
</p>
@endsection
