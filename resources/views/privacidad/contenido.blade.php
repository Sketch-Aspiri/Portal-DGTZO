{{-- Aviso de privacidad integral (art. 21 LGPDPPSO). Describe lo que el portal hace de verdad: al cambiar qué datos se
     guardan, con quién se comparten o cuánto duran, revisar este texto y su fecha. Los datos oficiales del responsable
     salen de config/privacidad.php. --}}
@php
    $tarjeta = 'rounded-2xl border border-brand-green/10 bg-white p-5 sm:p-8';
    $titulo = 'font-heading text-xl font-semibold text-brand-green';
    $subtitulo = 'mt-5 font-semibold text-brand-green';
    $lista = 'mt-3 list-disc space-y-2 pl-6';
    $enlace = 'font-semibold text-brand-teal underline';
    $pendiente = 'Pendiente de publicar.';
@endphp

<div class="mx-auto w-full max-w-3xl space-y-6 px-4 py-8 leading-relaxed [overflow-wrap:anywhere] sm:px-6 lg:px-8">
    <header>
        <h1 class="font-heading text-3xl font-bold text-brand-green">Aviso de privacidad</h1>
        <p class="mt-2 text-sm text-gray-600">Aviso integral del {{ __('portal.system_name') }}. Última actualización: 3 de diciembre de 2026.</p>
    </header>

    @if ($incompleto)
        <div class="{{ $tarjeta }}">
            <p><strong>Aviso en preparación.</strong> Faltan datos oficiales del responsable, marcados como «pendiente de publicar». Lo que se describe sobre el uso de tus datos corresponde al funcionamiento actual del portal.</p>
        </div>
    @endif

    <section class="{{ $tarjeta }}" aria-labelledby="priv-responsable">
        <h2 id="priv-responsable" class="{{ $titulo }}">1. Responsable de tus datos</h2>
        <dl class="mt-3 space-y-3">
            <div><dt class="font-semibold">Denominación</dt><dd>{{ $datos['responsable'] ?? $pendiente }}</dd></div>
            <div><dt class="font-semibold">Domicilio</dt><dd>{{ $datos['domicilio'] ?? $pendiente }}</dd></div>
        </dl>
        <p class="mt-3">Este aviso se refiere al Portal y a los datos que intercambia con el Dashboard, Tickets, Oficios y Temayin IA de la Zona Oriente.</p>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-datos">
        <h2 id="priv-datos" class="{{ $titulo }}">2. Datos que se tratan</h2>
        <h3 class="{{ $subtitulo }}">Los que se registran de tu persona</h3>
        <ul class="{{ $lista }}">
            <li><strong>Cuenta:</strong> nombre, correo electrónico y contraseña (se guarda cifrada de forma irreversible). Los escribes tú al registrarte, o quien administra el portal al crear tu cuenta.</li>
            <li><strong>Solicitud de acceso:</strong> puesto, ubicación, funciones, sistemas, equipos, estación y área que pides; si quieres, teléfono y justificación.</li>
            <li><strong>Foto de perfil</strong>, solo si decides subirla.</li>
        </ul>
        <h3 class="{{ $subtitulo }}">Los que se generan al usar el portal</h3>
        <ul class="{{ $lista }}">
            <li>Estado de la cuenta, rol, accesos a cada sistema y quién aprobó o cambió tu cuenta.</li>
            <li>Dirección IP, navegador y fecha de tus sesiones, y un registro de actividad (por ejemplo, inicios de sesión y cambios en la cuenta).</li>
            <li>Datos de la verificación en dos pasos, protegidos con cifrado.</li>
            <li>Tus avisos y preferencias de notificación y, si activas las notificaciones, los identificadores que entrega tu navegador para enviarlas.</li>
        </ul>
        <h3 class="{{ $subtitulo }}">Los que llegan del Dashboard, Tickets y Oficios</h3>
        <ul class="{{ $lista }}">
            <li>Los avisos que te envían esos sistemas y tu foto de perfil, si la cambias en Tickets.</li>
            <li>Para el calendario oficial: nombre y fecha de cumpleaños, y nombre y periodo de vacaciones del personal. Solo los ven las cuentas autorizadas.</li>
        </ul>
        <h3 class="{{ $subtitulo }}">Los de Temayin IA, el asistente con los manuales</h3>
        <ul class="{{ $lista }}">
            <li>Solo si decides usarlo: la <strong>clave de IA</strong> de tu propio proveedor (se guarda cifrada y solo se muestran sus últimos cuatro dígitos), el proveedor y el modelo que elegiste y, si es el caso, la dirección del servicio compatible.</li>
            <li>Un conteo de uso (fecha, proveedor y cantidad de texto procesado) para aplicar los límites diarios. <strong>Tus preguntas y las respuestas no se guardan</strong> en Temayin: la conversación vive solo en tu pantalla.</li>
        </ul>
        <p class="mt-3"><strong>El portal no pide datos personales sensibles</strong> (por ejemplo, de salud, origen étnico, creencias o datos biométricos). No los escribas en los campos de texto libre. No los escribas tampoco en el chat de Temayin IA. El Dashboard, Tickets y Oficios pueden tratar otros datos propios de su función, que este aviso no detalla.</p>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-fundamento">
        <h2 id="priv-fundamento" class="{{ $titulo }}">3. Fundamento legal</h2>
        <p class="mt-3">El tratamiento se rige por la Ley General de Protección de Datos Personales en Posesión de Sujetos Obligados (publicada en el Diario Oficial de la Federación el 20 de marzo de 2025).</p>
        <p class="mt-3"><strong>Disposiciones que facultan al responsable:</strong> {{ $datos['fundamento'] ?? $pendiente }}</p>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-finalidades">
        <h2 id="priv-finalidades" class="{{ $titulo }}">4. Para qué se usan</h2>
        <h3 class="{{ $subtitulo }}">Finalidades necesarias para darte el servicio</h3>
        <ul class="{{ $lista }}">
            <li>Crear tu cuenta, revisar tu solicitud y darte, cambiar o quitarte accesos.</li>
            <li>Identificarte y permitirte entrar al Portal, el Dashboard, Tickets, Oficios y Temayin IA.</li>
            <li>Enviarte correos de la cuenta (por ejemplo, para definir o recuperar tu contraseña) y mostrarte los avisos del trabajo.</li>
            <li>Mostrar el calendario oficial.</li>
            <li>Proteger las cuentas, prevenir abusos y dejar constancia de los cambios.</li>
        </ul>
        <h3 class="{{ $subtitulo }}">Funciones opcionales, que dependen de tu consentimiento</h3>
        <ul class="{{ $lista }}">
            <li>Mostrar tu foto de perfil.</li>
            <li>Contactarte al teléfono que indiques en tu solicitud.</li>
            <li>Enviarte notificaciones a tu celular o computadora.</li>
            <li>Usar Temayin IA con tu propia clave de un proveedor de inteligencia artificial: solo ocurre si tú guardas la clave y hace una pregunta.</li>
        </ul>
        <p class="mt-3">Puedes negarte a ellas sin perder el acceso: no subas foto o quítala en <strong>Mi perfil</strong>, deja vacío el teléfono, no actives las notificaciones (o desactívalas cuando quieras) y no guardes una clave en Temayin IA (o elimínala en <strong>Mi IA</strong>). Para retirar un teléfono ya enviado, usa el procedimiento del apartado 6.</p>
        <p class="mt-3">Tus datos no se usan para publicidad.</p>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-comparte">
        <h2 id="priv-comparte" class="{{ $titulo }}">5. Con quién se comparten</h2>
        <ul class="{{ $lista }}">
            <li><strong>Personas que administran cuentas</strong> (administración del portal y jefatura de Zona): ven tu solicitud y tu cuenta para decidir sobre los accesos.</li>
            <li><strong>Dashboard, Tickets y Oficios</strong>, cuando se te da acceso: reciben nombre, correo, un identificador de cuenta, la contraseña en su forma cifrada irreversible, tu rol y tu ubicación, equipo o área. Tickets puede recibir además tu foto.</li>
            <li><strong>Temayin IA</strong>, cuando se te da acceso: recibe nombre, correo, un identificador de cuenta, la contraseña en su forma cifrada irreversible, tu rol y los sistemas a los que tienes acceso, para mostrarte solo los manuales que te corresponden.</li>
            <li><strong>El proveedor de inteligencia artificial que tú elijas</strong> (por ejemplo Anthropic, OpenAI o Google): cuando preguntas en Temayin IA, recibe tu pregunta, lo reciente de la conversación y los fragmentos de los manuales relacionados, junto con tu clave. Lo decides y lo activas tú con tu propia cuenta; el responsable no contrata ese servicio y se rige por las condiciones y el aviso de privacidad de ese proveedor. Sus equipos pueden estar fuera de México.</li>
            <li><strong>Proveedores de servicios</strong> que tratan datos por cuenta del responsable, como el alojamiento del servidor y el envío de correo, y el servicio de notificaciones de tu navegador si las activas. Sus equipos pueden estar fuera de México.</li>
        </ul>
        <p class="mt-3"><strong>No se hacen transferencias de datos que requieran tu consentimiento.</strong> Las transferencias sin consentimiento solo proceden en los casos que permite la ley, como un requerimiento fundado y motivado de una autoridad competente.</p>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-arco">
        <h2 id="priv-arco" class="{{ $titulo }}">6. Tus derechos (ARCO) y portabilidad</h2>
        <p class="mt-3">Puedes pedir el <strong>acceso</strong> a tus datos, su <strong>rectificación</strong> o su <strong>cancelación</strong>, y <strong>oponerte</strong> a su uso. También puedes pedir la portabilidad en los casos que prevé la ley. El nombre, la foto y la contraseña los puedes cambiar tú en <strong>Mi perfil</strong>.</p>
        <h3 class="{{ $subtitulo }}">Dónde presentar la solicitud</h3>
        <p class="mt-3">Ante la Unidad de Transparencia del responsable, por escrito libre, formato o medio electrónico.</p>
        <dl class="mt-3 space-y-3">
            <div><dt class="font-semibold">Domicilio de la Unidad de Transparencia</dt><dd>{{ $datos['unidad_domicilio'] ?? $pendiente }}</dd></div>
            @if ($datos['unidad_correo'])
                <div><dt class="font-semibold">Correo</dt><dd><a href="mailto:{{ $datos['unidad_correo'] }}" class="{{ $enlace }}">{{ $datos['unidad_correo'] }}</a></dd></div>
            @endif
        </dl>
        <h3 class="{{ $subtitulo }}">Qué debe incluir</h3>
        <ul class="{{ $lista }}">
            <li>Tu nombre y tu domicilio u otro medio para recibir notificaciones.</li>
            <li>Un documento que acredite tu identidad y, si actúa otra persona por ti, su identidad y representación.</li>
            <li>De ser posible, el área que trata tus datos.</li>
            <li>Una descripción clara de los datos (no es necesaria para el acceso) y del derecho que quieres ejercer o lo que solicitas.</li>
            <li>Cualquier dato que ayude a localizarlos. Para el acceso, cómo quieres recibirlos; para la cancelación u oposición, tus motivos.</li>
        </ul>
        <h3 class="{{ $subtitulo }}">Plazos y costo</h3>
        <ul class="{{ $lista }}">
            <li>Respuesta en un máximo de 20 días, que pueden ampliarse una sola vez hasta por 10 días si se te avisa.</li>
            <li>Si procede, se cumple en un máximo de 15 días a partir de la notificación de la respuesta.</li>
            <li>El trámite es gratuito; solo pueden cobrarse costos de reproducción, certificación o envío.</li>
            <li>Si no estás de acuerdo con la respuesta o no la recibes, puedes presentar un recurso de revisión dentro de los 15 días siguientes, ante la Unidad de Transparencia que atendió tu solicitud o ante la Secretaría Anticorrupción y Buen Gobierno o la autoridad garante que corresponda.</li>
        </ul>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-conservacion">
        <h2 id="priv-conservacion" class="{{ $titulo }}">7. Conservación, seguridad y cookies</h2>
        <p class="mt-3">Los datos de la cuenta, la solicitud y el registro de actividad se conservan aunque la cuenta se rechace o se desactive: hoy el portal no los borra automáticamente. Puedes pedir su cancelación, que procederá salvo que exista un impedimento legal.</p>
        <p class="mt-3">Tu clave de IA se conserva hasta que la elimines en <strong>Mi IA</strong>. Los conteos de uso de Temayin IA se conservan para aplicar sus límites.</p>
        <p class="mt-3">Para protegerlos, el portal usa conexión cifrada, permisos por rol y verificación en dos pasos obligatoria para quienes aprueban cuentas.</p>
        <p class="mt-3">El portal usa cookies y almacenamiento del navegador para funcionar: mantener tu sesión (y recordarla si lo pides), proteger los formularios, cerrar la sesión en los tres sistemas y recordar el tema y las preferencias de accesibilidad. No usa cookies de publicidad ni de análisis de terceros.</p>
    </section>

    <section class="{{ $tarjeta }}" aria-labelledby="priv-cambios">
        <h2 id="priv-cambios" class="{{ $titulo }}">8. Cambios a este aviso</h2>
        <p class="mt-3">Los cambios se publicarán en esta misma página, con su nueva fecha de actualización. El enlace está al pie de las pantallas del portal.</p>
    </section>
</div>
