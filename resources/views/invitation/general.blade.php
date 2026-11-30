@php
    $fechaFormacion = 'Viernes, 11 de diciembre de 2026';
    $horaFormacion  = '9:00 a.m.';
    $lugarLinea1    = 'Auditorio del Centro Tecnológico';
    $lugarLinea2    = 'Olof Palme, Estelí';

    $fechaTecnica = 'Sábado, 12 de diciembre de 2026';
    $horaTecnica  = '10:00 a.m.';

    $logoGobierno = file_exists(public_path('logo-gobierno.jpg'))
        ? asset('logo-gobierno.jpg')
        : asset('logo-gobierno.png');

    $logoInatec = file_exists(public_path('inatec-blanco.png'))
        ? asset('inatec-blanco.png')
        : asset('inatec-blanco.jpg');

    $logoOlof = file_exists(public_path('logo-olof.jpg'))
        ? asset('logo-olof.jpg')
        : asset('logo-olof.png');

    $logo4719 = file_exists(public_path('logo-4719.jpg'))
        ? asset('logo-4719.jpg')
        : asset('logo-4719.png');

    $tarjetasFormacion = [
        [
            'etiqueta'       => 'Tarjeta 1 • Curso de Formación',
            'titulo_panel'   => 'Facilitador de la Formación Profesional',
            'subtitulo_acto' => 'Formación Profesional • Generación 2026',
            'texto_intro'    => 'El Centro Nacional de Formación de Maestras y Maestros tiene el honor de invitarle a la ceremonia de graduación y entrega de certificados de nuestros egresados del curso de formación:',
            'programa'       => 'FACILITADOR DE LA FORMACIÓN PROFESIONAL',
            'archivo'        => 'Invitacion-Facilitador-Formacion-Profesional-2026.png',
        ],
        [
            'etiqueta'       => 'Tarjeta 2 • Formación Docente',
            'titulo_panel'   => 'Técnico Especialista en Didáctica del Idioma Inglés',
            'subtitulo_acto' => 'Formación Docente • Generación 2026',
            'texto_intro'    => 'El Centro Nacional de Formación de Maestras y Maestros tiene el honor de invitarle a la ceremonia de graduación y entrega de títulos de nuestros nuevos egresados en formación:',
            'programa'       => 'TÉCNICO ESPECIALISTA EN DIDÁCTICA DEL IDIOMA INGLÉS',
            'archivo'        => 'Invitacion-TE-Didactica-Idioma-Ingles-2026.png',
        ],
        [
            'etiqueta'       => 'Tarjeta 3 • Formación Docente',
            'titulo_panel'   => 'Técnico Especialista en Tecnología Educativa',
            'subtitulo_acto' => 'Formación Docente • Generación 2026',
            'texto_intro'    => 'El Centro Nacional de Formación de Maestras y Maestros tiene el honor de invitarle a la ceremonia de graduación y entrega de títulos de nuestros nuevos egresados en formación:',
            'programa'       => 'TÉCNICO ESPECIALISTA EN TECNOLOGÍA EDUCATIVA',
            'archivo'        => 'Invitacion-TE-Tecnologia-Educativa-2026.png',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invitaciones Oficiales | CNFM y Centro Tecnológico Olof Palme</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #071124;
            color: #f8fafc;
        }

        .font-ceremonial {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .tarjeta-horizontal {
            aspect-ratio: 3 / 2;
            background: radial-gradient(ellipse at 50% 38%, #0042b3 0%, #002b7a 52%, #00194d 100%);
            position: relative;
            overflow: hidden;
            box-shadow: 0 30px 70px -15px rgba(0, 0, 0, 0.75);
        }

        .tarjeta-horizontal::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.055) 1px, transparent 0);
            background-size: 6px 6px;
            pointer-events: none;
        }

        .logo-screen {
            mix-blend-mode: screen;
        }

        .linea-ornamental {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(229, 199, 123, 0.75) 25%, rgba(255, 255, 255, 0.9) 50%, rgba(229, 199, 123, 0.75) 75%, transparent 100%);
        }
    </style>
</head>
<body class="min-h-screen py-10 px-4 sm:px-8 antialiased selection:bg-[#00aeef] selection:text-white">

    <div class="max-w-5xl mx-auto space-y-16">

        <!-- BLOQUE 1: FORMACIÓN DOCENTE Y PROFESIONAL (CNFM) -->
        <div class="space-y-12">
            <div class="border-l-4 border-[#e5c77b] pl-4">
                <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#e5c77b]">Centro Nacional de Formación de Maestras y Maestros</p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white mt-0.5">Invitaciones de Formación • Viernes 11 de Diciembre</h1>
            </div>

            @foreach($tarjetasFormacion as $indice => $tarjeta)
                <section class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#e5c77b]">{{ $tarjeta['etiqueta'] }}</span>
                            <h2 class="text-base sm:text-lg font-bold text-white">{{ $tarjeta['titulo_panel'] }}</h2>
                        </div>
                        <button
                            type="button"
                            onclick="descargarInvitacionFormacion({{ $indice }}, this)"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0042b3] hover:bg-[#0052db] border border-white/20 text-white text-xs font-bold uppercase tracking-wider shadow-lg transition cursor-pointer shrink-0"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>Descargar PNG HD</span>
                        </button>
                    </div>

                    <div class="tarjeta-horizontal w-full rounded-sm select-none">
                        <div class="absolute inset-3 sm:inset-4 border border-white/30 pointer-events-none"></div>
                        <div class="absolute inset-4 sm:inset-6 border border-[#e5c77b]/50 pointer-events-none"></div>

                        <svg class="absolute top-7 left-7 w-8 h-8 text-white/25 pointer-events-none" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.2">
                            <path d="M20 2v36M2 20h36M8 8l24 24M32 8L8 32"/>
                        </svg>
                        <svg class="absolute top-7 right-7 w-8 h-8 text-white/25 pointer-events-none" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.2">
                            <path d="M20 2v36M2 20h36M8 8l24 24M32 8L8 32"/>
                        </svg>

                        <svg class="absolute bottom-0 inset-x-0 w-full h-10 sm:h-14 pointer-events-none" viewBox="0 0 1800 110" preserveAspectRatio="none">
                            <path d="M0,45 Q480,105 960,55 T1800,35 L1800,110 L0,110 Z" fill="#8ce043" fill-opacity="0.9"/>
                            <path d="M0,62 Q520,110 1050,68 T1800,52 L1800,110 L0,110 Z" fill="#ffffff" fill-opacity="0.95"/>
                            <path d="M0,78 Q600,115 1200,82 T1800,72 L1800,110 L0,110 Z" fill="#00194d"/>
                        </svg>

                        <div class="relative z-10 h-full flex flex-col justify-between px-8 sm:px-16 py-7 sm:py-11 text-center">
                            <header class="flex flex-col items-center">
                                <div class="flex items-center justify-center gap-5 sm:gap-7">
                                    <img @if($indice === 0) id="img-gobierno" @endif src="{{ $logoGobierno }}" alt="Gobierno de Reconciliación y Unidad Nacional" class="logo-screen h-10 sm:h-14 w-auto object-contain">
                                    <span class="h-8 sm:h-10 w-[1px] bg-white/35"></span>
                                    <img @if($indice === 0) id="img-inatec" @endif src="{{ $logoInatec }}" alt="INATEC - Tecnológico Nacional" class="logo-screen h-10 sm:h-14 w-auto object-contain">
                                </div>

                                <p class="mt-3 text-[10px] sm:text-xs font-extrabold uppercase tracking-[0.24em] text-white">
                                    Centro Nacional de Formación de Maestras y Maestros
                                </p>
                                <p class="text-[9px] sm:text-[11px] font-medium tracking-wider text-sky-200 mt-0.5">
                                    Sede Centro Tecnológico Olof Palme • Estelí
                                </p>
                            </header>

                            <div class="my-auto py-1">
                                <div class="linea-ornamental max-w-md mx-auto mb-2.5 sm:mb-3.5"></div>

                                <p class="text-[9px] sm:text-[11px] font-extrabold uppercase tracking-[0.32em] text-[#e5c77b]">
                                    Invitación Oficial
                                </p>

                                <h1 class="font-ceremonial text-2xl sm:text-5xl font-bold text-white tracking-wide mt-0.5 leading-none">
                                    Acto Solemne de Promoción
                                </h1>

                                <p class="font-ceremonial italic text-sm sm:text-xl text-sky-200 mt-1">
                                    {{ $tarjeta['subtitulo_acto'] }}
                                </p>

                                <p class="text-[10px] sm:text-xs text-white/90 max-w-2xl mx-auto mt-2.5 sm:mt-3.5 leading-relaxed font-normal">
                                    {{ $tarjeta['texto_intro'] }}
                                </p>

                                <div class="max-w-3xl mx-auto mt-2.5 sm:mt-3.5 py-2.5 sm:py-3.5 border-y border-[#e5c77b]/55 px-2">
                                    <h2 class="text-[11px] sm:text-lg font-extrabold uppercase tracking-[0.14em] text-white">
                                        {{ $tarjeta['programa'] }}
                                    </h2>
                                </div>
                            </div>

                            <footer class="space-y-2.5 sm:space-y-3.5 pb-3 sm:pb-5">
                                <div class="max-w-3xl mx-auto grid grid-cols-3 divide-x divide-white/25 border-y border-white/20 bg-white/[0.04] py-2 sm:py-2.5 px-2">
                                    <div class="px-2">
                                        <span class="block text-[8px] sm:text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#e5c77b]">Fecha</span>
                                        <span class="block text-[9.5px] sm:text-xs font-bold text-white mt-0.5">{{ $fechaFormacion }}</span>
                                    </div>
                                    <div class="px-2">
                                        <span class="block text-[8px] sm:text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#e5c77b]">Hora</span>
                                        <span class="block text-[9.5px] sm:text-xs font-bold text-white mt-0.5">{{ $horaFormacion }}</span>
                                    </div>
                                    <div class="px-2">
                                        <span class="block text-[8px] sm:text-[9.5px] font-bold uppercase tracking-[0.2em] text-[#e5c77b]">Lugar</span>
                                        <span class="block text-[9px] sm:text-[11px] font-bold text-white mt-0.5 leading-tight">{{ $lugarLinea1 }} {{ $lugarLinea2 }}</span>
                                    </div>
                                </div>

                                <div>
                                    <p class="font-ceremonial italic text-xs sm:text-base text-white">
                                        ¡Su distinguida presencia dará mayor realce a este logro!
                                    </p>
                                    <p class="text-[8px] sm:text-[10px] font-extrabold uppercase tracking-[0.24em] text-[#9be858] mt-0.5">
                                        Tecnológico Nacional • Educación Gratuita y de Calidad
                                    </p>
                                </div>
                            </footer>
                        </div>
                    </div>
                </section>
            @endforeach
        </div>

        <!-- SEPARADOR DE SECCIÓN -->
        <div class="border-t border-white/15 pt-4"></div>

        <!-- BLOQUE 2: EDUCACIÓN TÉCNICA - CENTRO TECNOLÓGICO OLOF PALME -->
        <div class="space-y-12">
            <div class="border-l-4 border-[#9be858] pl-4">
                <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#9be858]">Centro Tecnológico Olof Palme • Estelí</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-white mt-0.5">Promoción de Educación Técnica • Sábado 12 de Diciembre</h2>
            </div>

            <!-- TARJETA 4: INVITACIÓN GENERAL EDUCACIÓN TÉCNICA OLOF PALME -->
            <section class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#9be858]">Tarjeta 4 • Invitación General</span>
                        <h3 class="text-base sm:text-lg font-bold text-white">Promoción de Educación Técnica — Centro Tecnológico Olof Palme</h3>
                    </div>
                    <button
                        type="button"
                        onclick="descargarInvitacionOlof('general', this)"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0042b3] hover:bg-[#0052db] border border-white/20 text-white text-xs font-bold uppercase tracking-wider shadow-lg transition cursor-pointer shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Descargar PNG HD</span>
                    </button>
                </div>

                <div class="tarjeta-horizontal w-full rounded-sm select-none">
                    <!-- Marcos ceremoniales -->
                    <div class="absolute inset-3 sm:inset-4 border border-white/30 pointer-events-none"></div>
                    <div class="absolute inset-4 sm:inset-6 border border-[#e5c77b]/50 pointer-events-none"></div>

                    <!-- Ornamentos decembrinos elegantes (estrellas facetadas colgantes, destellos y copos de nieve) -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1800 1200" preserveAspectRatio="none">
                        <defs>
                            <!-- Estrella facetada de 6 puntas -->
                            <g id="orn-estrella-facetada">
                                <polygon points="0,-44 19,-11 38,-22 22,0 38,22 19,11 0,44 -19,11 -38,22 -22,0 -38,-22 -19,-11" fill="none" stroke="rgba(255,255,255,0.48)" stroke-width="2" stroke-linejoin="round"/>
                                <line x1="0" y1="-44" x2="0" y2="44" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                                <line x1="-38" y1="-22" x2="38" y2="22" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                                <line x1="38" y1="-22" x2="-38" y2="22" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                                <line x1="19" y1="-11" x2="-19" y2="11" stroke="rgba(255,255,255,0.28)" stroke-width="1.3"/>
                                <line x1="-19" y1="-11" x2="19" y2="11" stroke="rgba(255,255,255,0.28)" stroke-width="1.3"/>
                                <line x1="-22" y1="0" x2="22" y2="0" stroke="rgba(255,255,255,0.28)" stroke-width="1.3"/>
                                <circle cx="0" cy="0" r="3.5" fill="rgba(255,255,255,0.65)"/>
                            </g>

                            <!-- Destello de 8 rayos -->
                            <g id="orn-destello">
                                <circle cx="0" cy="0" r="3" fill="none" stroke="rgba(255,255,255,0.52)" stroke-width="1.8"/>
                                <line x1="0" y1="-22" x2="0" y2="-6" stroke="rgba(255,255,255,0.55)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="0" y1="6" x2="0" y2="22" stroke="rgba(255,255,255,0.55)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="-22" y1="0" x2="-6" y2="0" stroke="rgba(255,255,255,0.55)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="6" y1="0" x2="22" y2="0" stroke="rgba(255,255,255,0.55)" stroke-width="2" stroke-linecap="round"/>
                                <line x1="-12" y1="-12" x2="-5" y2="-5" stroke="rgba(255,255,255,0.42)" stroke-width="1.6" stroke-linecap="round"/>
                                <line x1="5" y1="5" x2="12" y2="12" stroke="rgba(255,255,255,0.42)" stroke-width="1.6" stroke-linecap="round"/>
                                <line x1="12" y1="-12" x2="5" y2="-5" stroke="rgba(255,255,255,0.42)" stroke-width="1.6" stroke-linecap="round"/>
                                <line x1="-5" y1="5" x2="-12" y2="12" stroke="rgba(255,255,255,0.42)" stroke-width="1.6" stroke-linecap="round"/>
                            </g>

                            <!-- Copo de nieve de 6 brazos -->
                            <g id="orn-copo-nieve">
                                <g stroke="rgba(255,255,255,0.42)" stroke-width="2.1" stroke-linecap="round" fill="none">
                                    <line x1="0" y1="-28" x2="0" y2="28"/>
                                    <polyline points="-7,-19 0,-12 7,-19"/>
                                    <polyline points="-7,19 0,12 7,19"/>
                                </g>
                                <g transform="rotate(60)" stroke="rgba(255,255,255,0.42)" stroke-width="2.1" stroke-linecap="round" fill="none">
                                    <line x1="0" y1="-28" x2="0" y2="28"/>
                                    <polyline points="-7,-19 0,-12 7,-19"/>
                                    <polyline points="-7,19 0,12 7,19"/>
                                </g>
                                <g transform="rotate(120)" stroke="rgba(255,255,255,0.42)" stroke-width="2.1" stroke-linecap="round" fill="none">
                                    <line x1="0" y1="-28" x2="0" y2="28"/>
                                    <polyline points="-7,-19 0,-12 7,-19"/>
                                    <polyline points="-7,19 0,12 7,19"/>
                                </g>
                                <circle cx="0" cy="0" r="3" fill="rgba(255,255,255,0.5)"/>
                            </g>
                        </defs>

                        <!-- Izquierda superior: estrellas colgantes + destellos -->
                        <line x1="138" y1="48" x2="138" y2="122" stroke="rgba(255,255,255,0.42)" stroke-width="1.8"/>
                        <use href="#orn-estrella-facetada" transform="translate(138, 166)"/>
                        <line x1="234" y1="48" x2="234" y2="94" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                        <use href="#orn-estrella-facetada" transform="translate(234, 120) scale(0.58)"/>
                        <use href="#orn-destello" transform="translate(182, 266) scale(0.92)"/>
                        <use href="#orn-destello" transform="translate(134, 348) scale(0.75)"/>

                        <!-- Derecha superior: estrellas colgantes + destellos -->
                        <line x1="1662" y1="48" x2="1662" y2="122" stroke="rgba(255,255,255,0.42)" stroke-width="1.8"/>
                        <use href="#orn-estrella-facetada" transform="translate(1662, 166)"/>
                        <line x1="1566" y1="48" x2="1566" y2="94" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                        <use href="#orn-estrella-facetada" transform="translate(1566, 120) scale(0.58)"/>
                        <use href="#orn-destello" transform="translate(1618, 266) scale(0.92)"/>
                        <use href="#orn-destello" transform="translate(1666, 348) scale(0.75)"/>

                        <!-- Flancos medios e inferiores: copos de nieve y destellos -->
                        <use href="#orn-copo-nieve" transform="translate(116, 495) scale(0.82)"/>
                        <use href="#orn-copo-nieve" transform="translate(1684, 495) scale(0.82)"/>

                        <use href="#orn-copo-nieve" transform="translate(148, 865) scale(0.95)"/>
                        <use href="#orn-destello" transform="translate(232, 945) scale(0.85)"/>
                        <use href="#orn-destello" transform="translate(122, 995) scale(0.68)"/>

                        <use href="#orn-copo-nieve" transform="translate(1652, 865) scale(0.95)"/>
                        <use href="#orn-destello" transform="translate(1568, 945) scale(0.85)"/>
                        <use href="#orn-destello" transform="translate(1678, 995) scale(0.68)"/>
                    </svg>

                    <!-- Ondas institucionales inferiores -->
                    <svg class="absolute bottom-0 inset-x-0 w-full h-9 sm:h-11 pointer-events-none" viewBox="0 0 1800 85" preserveAspectRatio="none">
                        <path d="M0,34 Q480,82 960,42 T1800,24 L1800,85 L0,85 Z" fill="#8ce043" fill-opacity="0.9"/>
                        <path d="M0,48 Q520,85 1050,52 T1800,38 L1800,85 L0,85 Z" fill="#ffffff" fill-opacity="0.95"/>
                        <path d="M0,62 Q600,88 1200,66 T1800,56 L1800,85 L0,85 Z" fill="#00194d"/>
                    </svg>

                    <div class="relative z-10 h-full flex flex-col justify-between px-8 sm:px-14 pt-7 sm:pt-10 pb-5 sm:pb-7 text-center">

                        <!-- Cabecera con Logos Gobierno + INATEC y Logo Olof Palme -->
                        <header class="flex flex-col items-center">
                            <div class="flex items-center justify-center gap-5 sm:gap-7">
                                <img src="{{ $logoGobierno }}" alt="Gobierno de Reconciliación y Unidad Nacional" class="logo-screen h-9 sm:h-12 w-auto object-contain">
                                <span class="h-7 sm:h-9 w-[1px] bg-white/35"></span>
                                <img src="{{ $logoInatec }}" alt="INATEC - Tecnológico Nacional" class="logo-screen h-9 sm:h-12 w-auto object-contain">
                            </div>

                            <img id="preview-logo-olof-1" src="{{ $logoOlof }}" alt="Centro Tecnológico Olof Palme" class="mt-2.5 sm:mt-3.5 h-10 sm:h-14 w-auto object-contain">
                        </header>

                        <!-- Cuerpo central -->
                        <div class="my-auto">
                            <div class="linea-ornamental max-w-md mx-auto mb-2 sm:mb-2.5"></div>

                            <p class="text-[8.5px] sm:text-[10.5px] font-extrabold uppercase tracking-[0.32em] text-[#e5c77b]">
                                Invitación Oficial
                            </p>

                            <h2 class="font-ceremonial text-2xl sm:text-[46px] font-bold text-white tracking-wide mt-0.5 leading-none">
                                Promoción de Educación Técnica
                            </h2>

                            <p class="font-ceremonial italic text-xs sm:text-lg text-sky-200 mt-1">
                                Acto Solemne de Graduación • Generación 2026
                            </p>

                            <p class="text-[9.5px] sm:text-xs text-white/90 max-w-2xl mx-auto mt-2 sm:mt-2.5 leading-relaxed">
                                Tenemos el honor de invitarle a celebrar el esfuerzo, dedicación y culminación exitosa de los estudios de nuestros nuevos Técnicos Profesionales.
                            </p>

                            <!-- Franja horizontal ampliada de Fecha, Hora y Lugar -->
                            <div class="max-w-4xl mx-auto mt-3 sm:mt-4 grid grid-cols-3 divide-x divide-white/25 border-y border-white/25 bg-white/[0.05] py-2.5 sm:py-3.5 px-3">
                                <div class="px-3">
                                    <span class="block text-[8.5px] sm:text-[10.5px] font-bold uppercase tracking-[0.22em] text-[#e5c77b]">Fecha</span>
                                    <span class="block text-[10.5px] sm:text-sm font-bold text-white mt-1">{{ $fechaTecnica }}</span>
                                </div>
                                <div class="px-3">
                                    <span class="block text-[8.5px] sm:text-[10.5px] font-bold uppercase tracking-[0.22em] text-[#e5c77b]">Hora</span>
                                    <span class="block text-[10.5px] sm:text-sm font-bold text-white mt-1">{{ $horaTecnica }}</span>
                                </div>
                                <div class="px-3">
                                    <span class="block text-[8.5px] sm:text-[10.5px] font-bold uppercase tracking-[0.22em] text-[#e5c77b]">Lugar</span>
                                    <span class="block text-[10px] sm:text-[13px] font-bold text-white mt-1 leading-snug">{{ $lugarLinea1 }} {{ $lugarLinea2 }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pie con frase institucional y Logo 47/19 grande y centrado abajo -->
                        <footer class="flex flex-col items-center pb-1.5 sm:pb-2">
                            <p class="font-ceremonial italic text-[11px] sm:text-[15.5px] text-white leading-tight">
                                ¡Su distinguida presencia dará mayor realce a este logro!
                            </p>
                            <p class="text-[7.5px] sm:text-[9.5px] font-extrabold uppercase tracking-[0.24em] text-[#9be858] mt-0.5">
                                Tecnológico Nacional • Educación Gratuita y de Calidad
                            </p>

                            <img id="preview-logo-4719-1" src="{{ $logo4719 }}" alt="47/19 Viva Sandino - Siempre Más Allá" class="mt-2 sm:mt-2.5 h-16 sm:h-24 w-auto object-contain">
                        </footer>

                    </div>
                </div>
            </section>

            <!-- TARJETA 5: INVITACIÓN PARA INVITADOS (CON NOMBRE Y CARGO) -->
            <section class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-white/10 pb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#e5c77b]">Tarjeta 5 • Invitación Personalizada (Invitado)</span>
                        <h3 class="text-base sm:text-lg font-bold text-white">Promoción de Educación Técnica — Con Nombre y Cargo del Invitado</h3>
                    </div>
                    <button
                        type="button"
                        onclick="descargarInvitacionOlof('invitado', this)"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#0042b3] hover:bg-[#0052db] border border-white/20 text-white text-xs font-bold uppercase tracking-wider shadow-lg transition cursor-pointer shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Descargar PNG HD</span>
                    </button>
                </div>

                <!-- Formulario en tiempo real para Nombre y Cargo -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-white/[0.04] border border-white/10 rounded-xl p-4">
                    <div>
                        <label for="input-invitado-nombre" class="block text-[11px] font-bold uppercase tracking-wider text-sky-300 mb-1.5">
                            Nombre de la Persona
                        </label>
                        <input
                            id="input-invitado-nombre"
                            type="text"
                            value="Lic. Juan Carlos Mendoza"
                            placeholder="Ej. MSc. María Elena López"
                            oninput="actualizarVistaInvitado()"
                            class="w-full rounded-lg bg-[#041229] border border-white/20 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#e5c77b]"
                        >
                    </div>
                    <div>
                        <label for="input-invitado-cargo" class="block text-[11px] font-bold uppercase tracking-wider text-sky-300 mb-1.5">
                            Cargo
                        </label>
                        <input
                            id="input-invitado-cargo"
                            type="text"
                            value="Delegado Departamental"
                            placeholder="Ej. Directora de Centro Tecnológico"
                            oninput="actualizarVistaInvitado()"
                            class="w-full rounded-lg bg-[#041229] border border-white/20 px-3.5 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-[#e5c77b]"
                        >
                    </div>
                </div>

                <div class="tarjeta-horizontal w-full rounded-sm select-none">
                    <!-- Marcos ceremoniales -->
                    <div class="absolute inset-3 sm:inset-4 border border-white/30 pointer-events-none"></div>
                    <div class="absolute inset-4 sm:inset-6 border border-[#e5c77b]/50 pointer-events-none"></div>

                    <!-- Ornamentos decembrinos elegantes (estrellas facetadas colgantes, destellos y copos de nieve) -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none" viewBox="0 0 1800 1200" preserveAspectRatio="none">
                        <!-- Izquierda superior: estrellas colgantes + destellos -->
                        <line x1="138" y1="48" x2="138" y2="122" stroke="rgba(255,255,255,0.42)" stroke-width="1.8"/>
                        <use href="#orn-estrella-facetada" transform="translate(138, 166)"/>
                        <line x1="234" y1="48" x2="234" y2="94" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                        <use href="#orn-estrella-facetada" transform="translate(234, 120) scale(0.58)"/>
                        <use href="#orn-destello" transform="translate(182, 266) scale(0.92)"/>
                        <use href="#orn-destello" transform="translate(134, 348) scale(0.75)"/>

                        <!-- Derecha superior: estrellas colgantes + destellos -->
                        <line x1="1662" y1="48" x2="1662" y2="122" stroke="rgba(255,255,255,0.42)" stroke-width="1.8"/>
                        <use href="#orn-estrella-facetada" transform="translate(1662, 166)"/>
                        <line x1="1566" y1="48" x2="1566" y2="94" stroke="rgba(255,255,255,0.34)" stroke-width="1.5"/>
                        <use href="#orn-estrella-facetada" transform="translate(1566, 120) scale(0.58)"/>
                        <use href="#orn-destello" transform="translate(1618, 266) scale(0.92)"/>
                        <use href="#orn-destello" transform="translate(1666, 348) scale(0.75)"/>

                        <!-- Flancos medios e inferiores: copos de nieve y destellos -->
                        <use href="#orn-copo-nieve" transform="translate(116, 495) scale(0.82)"/>
                        <use href="#orn-copo-nieve" transform="translate(1684, 495) scale(0.82)"/>

                        <use href="#orn-copo-nieve" transform="translate(148, 865) scale(0.95)"/>
                        <use href="#orn-destello" transform="translate(232, 945) scale(0.85)"/>
                        <use href="#orn-destello" transform="translate(122, 995) scale(0.68)"/>

                        <use href="#orn-copo-nieve" transform="translate(1652, 865) scale(0.95)"/>
                        <use href="#orn-destello" transform="translate(1568, 945) scale(0.85)"/>
                        <use href="#orn-destello" transform="translate(1678, 995) scale(0.68)"/>
                    </svg>

                    <!-- Ondas institucionales inferiores -->
                    <svg class="absolute bottom-0 inset-x-0 w-full h-9 sm:h-11 pointer-events-none" viewBox="0 0 1800 85" preserveAspectRatio="none">
                        <path d="M0,34 Q480,82 960,42 T1800,24 L1800,85 L0,85 Z" fill="#8ce043" fill-opacity="0.9"/>
                        <path d="M0,48 Q520,85 1050,52 T1800,38 L1800,85 L0,85 Z" fill="#ffffff" fill-opacity="0.95"/>
                        <path d="M0,62 Q600,88 1200,66 T1800,56 L1800,85 L0,85 Z" fill="#00194d"/>
                    </svg>

                    <div class="relative z-10 h-full flex flex-col justify-between px-8 sm:px-14 pt-6 sm:pt-9 pb-4 sm:pb-6 text-center">

                        <!-- Cabecera con Logos Gobierno + INATEC y Logo Olof Palme -->
                        <header class="flex flex-col items-center">
                            <div class="flex items-center justify-center gap-5 sm:gap-7">
                                <img src="{{ $logoGobierno }}" alt="Gobierno de Reconciliación y Unidad Nacional" class="logo-screen h-9 sm:h-11 w-auto object-contain">
                                <span class="h-6 sm:h-8 w-[1px] bg-white/35"></span>
                                <img src="{{ $logoInatec }}" alt="INATEC - Tecnológico Nacional" class="logo-screen h-9 sm:h-11 w-auto object-contain">
                            </div>

                            <img id="preview-logo-olof-2" src="{{ $logoOlof }}" alt="Centro Tecnológico Olof Palme" class="mt-2 sm:mt-3 h-9 sm:h-13 w-auto object-contain" style="height: 3.1rem;">
                        </header>

                        <!-- Cuerpo central con Nombre y Cargo del Invitado ampliados -->
                        <div class="my-auto">
                            <p class="text-[9.5px] sm:text-xs font-extrabold uppercase tracking-[0.34em] text-[#e5c77b]">
                                Invitado
                            </p>

                            <h2 class="font-ceremonial text-xl sm:text-[40px] font-bold text-white tracking-wide mt-0.5 leading-none">
                                Promoción de Educación Técnica
                            </h2>

                            <!-- Bloque ceremonial ampliado para Nombre y Cargo -->
                            <div class="max-w-3xl mx-auto mt-2 sm:mt-3 py-2 sm:py-3 border-y border-[#e5c77b]/70 bg-white/[0.05] px-5">
                                <p id="preview-invitado-nombre" class="font-ceremonial text-lg sm:text-[32px] font-bold text-white leading-tight">
                                    Lic. Juan Carlos Mendoza
                                </p>
                                <p id="preview-invitado-cargo" class="text-[9.5px] sm:text-xs font-bold uppercase tracking-[0.22em] text-[#e5c77b] mt-1">
                                    Delegado Departamental
                                </p>
                            </div>

                            <p class="text-[9.5px] sm:text-xs text-white/90 max-w-2xl mx-auto mt-2 sm:mt-2.5 leading-relaxed">
                                Tenemos el honor de invitarle a celebrar el esfuerzo, dedicación y culminación exitosa de los estudios de nuestros nuevos Técnicos Profesionales.
                            </p>

                            <!-- Franja horizontal ampliada de Fecha, Hora y Lugar -->
                            <div class="max-w-4xl mx-auto mt-2.5 sm:mt-3 grid grid-cols-3 divide-x divide-white/25 border-y border-white/25 bg-white/[0.05] py-2 sm:py-3 px-3">
                                <div class="px-3">
                                    <span class="block text-[8px] sm:text-[10px] font-bold uppercase tracking-[0.22em] text-[#e5c77b]">Fecha</span>
                                    <span class="block text-[10px] sm:text-[13.5px] font-bold text-white mt-0.5">{{ $fechaTecnica }}</span>
                                </div>
                                <div class="px-3">
                                    <span class="block text-[8px] sm:text-[10px] font-bold uppercase tracking-[0.22em] text-[#e5c77b]">Hora</span>
                                    <span class="block text-[10px] sm:text-[13.5px] font-bold text-white mt-0.5">{{ $horaTecnica }}</span>
                                </div>
                                <div class="px-3">
                                    <span class="block text-[8px] sm:text-[10px] font-bold uppercase tracking-[0.22em] text-[#e5c77b]">Lugar</span>
                                    <span class="block text-[9.5px] sm:text-xs font-bold text-white mt-0.5 leading-snug">{{ $lugarLinea1 }} {{ $lugarLinea2 }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Pie con frase institucional y Logo 47/19 grande y centrado abajo -->
                        <footer class="flex flex-col items-center pb-1.5 sm:pb-2">
                            <p class="font-ceremonial italic text-[11px] sm:text-[14.5px] text-white leading-tight">
                                ¡Su distinguida presencia dará mayor realce a este logro!
                            </p>
                            <p class="text-[7.5px] sm:text-[9px] font-extrabold uppercase tracking-[0.24em] text-[#9be858] mt-0.5">
                                Tecnológico Nacional • Educación Gratuita y de Calidad
                            </p>

                            <img id="preview-logo-4719-2" src="{{ $logo4719 }}" alt="47/19 Viva Sandino - Siempre Más Allá" class="mt-1.5 sm:mt-2 h-15 sm:h-21 w-auto object-contain" style="height: 4.9rem;">
                        </footer>

                    </div>
                </div>
            </section>
        </div>

    </div>

    <script>
        const TARJETAS_FORMACION = @json($tarjetasFormacion);

        let canvasLogoOlofLimpio = null;
        let canvasLogo4719Limpio = null;

        function cargarImagen(src) {
            return new Promise((resolve) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
        }

        function recortarCanvasTransparente(sourceCanvas) {
            const w = sourceCanvas.width;
            const h = sourceCanvas.height;
            const ctx = sourceCanvas.getContext('2d');
            const data = ctx.getImageData(0, 0, w, h).data;

            let minX = w, minY = h, maxX = 0, maxY = 0;
            let encontrado = false;

            for (let y = 0; y < h; y++) {
                for (let x = 0; x < w; x++) {
                    const alpha = data[(y * w + x) * 4 + 3];
                    if (alpha > 15) {
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                        encontrado = true;
                    }
                }
            }

            if (!encontrado) return sourceCanvas;

            const cropW = maxX - minX + 1;
            const cropH = maxY - minY + 1;
            const trimmed = document.createElement('canvas');
            trimmed.width = cropW;
            trimmed.height = cropH;
            trimmed.getContext('2d').drawImage(sourceCanvas, minX, minY, cropW, cropH, 0, 0, cropW, cropH);
            return trimmed;
        }

        function limpiarFondoExteriorNegro(img) {
            const w = img.naturalWidth;
            const h = img.naturalHeight;
            const c = document.createElement('canvas');
            c.width = w;
            c.height = h;
            const ctx = c.getContext('2d');
            ctx.drawImage(img, 0, 0);

            const imgData = ctx.getImageData(0, 0, w, h);
            const data = imgData.data;
            const visited = new Uint8Array(w * h);
            const stack = [];

            const esNegroFondo = (idx) => {
                const p = idx * 4;
                return data[p] < 36 && data[p + 1] < 36 && data[p + 2] < 36;
            };

            for (let x = 0; x < w; x++) {
                const topIdx = x;
                const botIdx = (h - 1) * w + x;
                if (esNegroFondo(topIdx) && !visited[topIdx]) { visited[topIdx] = 1; stack.push(topIdx); }
                if (esNegroFondo(botIdx) && !visited[botIdx]) { visited[botIdx] = 1; stack.push(botIdx); }
            }
            for (let y = 0; y < h; y++) {
                const leftIdx = y * w;
                const rightIdx = y * w + (w - 1);
                if (esNegroFondo(leftIdx) && !visited[leftIdx]) { visited[leftIdx] = 1; stack.push(leftIdx); }
                if (esNegroFondo(rightIdx) && !visited[rightIdx]) { visited[rightIdx] = 1; stack.push(rightIdx); }
            }

            while (stack.length > 0) {
                const idx = stack.pop();
                data[idx * 4 + 3] = 0;

                const x = idx % w;
                const y = (idx - x) / w;

                if (x > 0) {
                    const n = idx - 1;
                    if (!visited[n] && esNegroFondo(n)) { visited[n] = 1; stack.push(n); }
                }
                if (x < w - 1) {
                    const n = idx + 1;
                    if (!visited[n] && esNegroFondo(n)) { visited[n] = 1; stack.push(n); }
                }
                if (y > 0) {
                    const n = idx - w;
                    if (!visited[n] && esNegroFondo(n)) { visited[n] = 1; stack.push(n); }
                }
                if (y < h - 1) {
                    const n = idx + w;
                    if (!visited[n] && esNegroFondo(n)) { visited[n] = 1; stack.push(n); }
                }
            }

            for (let y = 1; y < h - 1; y++) {
                for (let x = 1; x < w - 1; x++) {
                    const idx = y * w + x;
                    if (visited[idx]) continue;
                    if (visited[idx - 1] || visited[idx + 1] || visited[idx - w] || visited[idx + w]) {
                        const p = idx * 4;
                        const maxC = Math.max(data[p], data[p + 1], data[p + 2]);
                        if (maxC < 120) {
                            data[p + 3] = Math.round((maxC / 120) * 255);
                        }
                    }
                }
            }

            ctx.putImageData(imgData, 0, 0);
            return recortarCanvasTransparente(c);
        }

        function limpiarFondoNegroTotal(img) {
            const w = img.naturalWidth;
            const h = img.naturalHeight;
            const c = document.createElement('canvas');
            c.width = w;
            c.height = h;
            const ctx = c.getContext('2d');
            ctx.drawImage(img, 0, 0);

            const imgData = ctx.getImageData(0, 0, w, h);
            const data = imgData.data;

            for (let i = 0; i < data.length; i += 4) {
                const maxC = Math.max(data[i], data[i + 1], data[i + 2]);
                if (maxC <= 16) {
                    data[i + 3] = 0;
                } else if (maxC < 46) {
                    data[i + 3] = Math.round(((maxC - 16) / 30) * 255);
                }
            }

            ctx.putImageData(imgData, 0, 0);
            return recortarCanvasTransparente(c);
        }

        window.addEventListener('DOMContentLoaded', async () => {
            const [rawOlof, raw4719] = await Promise.all([
                cargarImagen(@json($logoOlof)),
                cargarImagen(@json($logo4719)),
            ]);

            if (rawOlof) {
                canvasLogoOlofLimpio = limpiarFondoExteriorNegro(rawOlof);
                const urlOlof = canvasLogoOlofLimpio.toDataURL('image/png');
                const p1 = document.getElementById('preview-logo-olof-1');
                const p2 = document.getElementById('preview-logo-olof-2');
                if (p1) p1.src = urlOlof;
                if (p2) p2.src = urlOlof;
            }

            if (raw4719) {
                canvasLogo4719Limpio = limpiarFondoNegroTotal(raw4719);
                const url4719 = canvasLogo4719Limpio.toDataURL('image/png');
                const p1 = document.getElementById('preview-logo-4719-1');
                const p2 = document.getElementById('preview-logo-4719-2');
                if (p1) p1.src = url4719;
                if (p2) p2.src = url4719;
            }
        });

        function actualizarVistaInvitado() {
            const nombre = document.getElementById('input-invitado-nombre').value.trim();
            const cargo = document.getElementById('input-invitado-cargo').value.trim();

            document.getElementById('preview-invitado-nombre').textContent = nombre || 'Nombre de la Persona';

            const elCargo = document.getElementById('preview-invitado-cargo');
            if (cargo) {
                elCargo.textContent = cargo;
                elCargo.classList.remove('hidden');
            } else {
                elCargo.textContent = '';
                elCargo.classList.add('hidden');
            }
        }

        function dibujarEstrellaDecorativa(ctx, cx, cy, radio) {
            ctx.save();
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.24)';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(cx, cy - radio);
            ctx.lineTo(cx, cy + radio);
            ctx.moveTo(cx - radio, cy);
            ctx.lineTo(cx + radio, cy);
            const diag = radio * 0.65;
            ctx.moveTo(cx - diag, cy - diag);
            ctx.lineTo(cx + diag, cy + diag);
            ctx.moveTo(cx + diag, cy - diag);
            ctx.lineTo(cx - diag, cy + diag);
            ctx.stroke();
            ctx.restore();
        }

        // Estrella facetada de 6 puntas con cordón colgante desde el marco superior
        function dibujarEstrellaColgante(ctx, cx, yInicioCordon, cy, radio, opacidad = 0.48) {
            ctx.save();
            ctx.lineJoin = 'round';
            ctx.lineCap = 'round';

            // Cordón vertical desde el borde superior
            ctx.strokeStyle = `rgba(255, 255, 255, ${opacidad * 0.88})`;
            ctx.lineWidth = Math.max(1.3, radio * 0.042);
            ctx.beginPath();
            ctx.moveTo(cx, yInicioCordon);
            ctx.lineTo(cx, cy - radio);
            ctx.stroke();

            const radioInterno = radio * 0.48;
            const puntos = [];
            for (let i = 0; i < 12; i++) {
                const ang = (-90 + i * 30) * (Math.PI / 180);
                const r = i % 2 === 0 ? radio : radioInterno;
                puntos.push({
                    x: cx + Math.cos(ang) * r,
                    y: cy + Math.sin(ang) * r,
                });
            }

            // Facetas internas radiales hacia el centro
            ctx.strokeStyle = `rgba(255, 255, 255, ${opacidad * 0.65})`;
            ctx.lineWidth = Math.max(1.1, radio * 0.032);
            ctx.beginPath();
            for (const pt of puntos) {
                ctx.moveTo(cx, cy);
                ctx.lineTo(pt.x, pt.y);
            }
            ctx.stroke();

            // Contorno exterior de la estrella
            ctx.strokeStyle = `rgba(255, 255, 255, ${opacidad})`;
            ctx.lineWidth = Math.max(1.5, radio * 0.048);
            ctx.beginPath();
            ctx.moveTo(puntos[0].x, puntos[0].y);
            for (let i = 1; i < puntos.length; i++) {
                ctx.lineTo(puntos[i].x, puntos[i].y);
            }
            ctx.closePath();
            ctx.stroke();

            // Núcleo central luminoso
            ctx.fillStyle = `rgba(255, 255, 255, ${Math.min(0.85, opacidad + 0.18)})`;
            ctx.beginPath();
            ctx.arc(cx, cy, Math.max(2, radio * 0.08), 0, Math.PI * 2);
            ctx.fill();

            ctx.restore();
        }

        // Destello de 8 rayos con anillo central
        function dibujarDestello(ctx, cx, cy, radio, opacidad = 0.52) {
            ctx.save();
            ctx.lineCap = 'round';
            const rCentro = Math.max(2.2, radio * 0.14);
            const rDiag = radio * 0.55;
            const rDiagInicio = rCentro * 1.45;

            ctx.strokeStyle = `rgba(255, 255, 255, ${opacidad})`;
            ctx.lineWidth = Math.max(1.4, radio * 0.085);
            ctx.beginPath();
            ctx.arc(cx, cy, rCentro, 0, Math.PI * 2);
            ctx.stroke();

            // 4 rayos cardinales
            ctx.beginPath();
            ctx.moveTo(cx, cy - radio);
            ctx.lineTo(cx, cy - rCentro * 1.8);
            ctx.moveTo(cx, cy + rCentro * 1.8);
            ctx.lineTo(cx, cy + radio);
            ctx.moveTo(cx - radio, cy);
            ctx.lineTo(cx - rCentro * 1.8, cy);
            ctx.moveTo(cx + rCentro * 1.8, cy);
            ctx.lineTo(cx + radio, cy);
            ctx.stroke();

            // 4 rayos diagonales cortos
            ctx.strokeStyle = `rgba(255, 255, 255, ${opacidad * 0.78})`;
            ctx.lineWidth = Math.max(1.2, radio * 0.068);
            const d1 = rDiagInicio * Math.SQRT1_2;
            const d2 = rDiag * Math.SQRT1_2;
            ctx.beginPath();
            ctx.moveTo(cx - d2, cy - d2);
            ctx.lineTo(cx - d1, cy - d1);
            ctx.moveTo(cx + d1, cy + d1);
            ctx.lineTo(cx + d2, cy + d2);
            ctx.moveTo(cx + d2, cy - d2);
            ctx.lineTo(cx + d1, cy - d1);
            ctx.moveTo(cx - d1, cy + d1);
            ctx.lineTo(cx - d2, cy + d2);
            ctx.stroke();

            ctx.restore();
        }

        // Copo de nieve simétrico de 6 brazos con ramificaciones en V
        function dibujarCopoNieve(ctx, cx, cy, radio, opacidad = 0.42) {
            ctx.save();
            ctx.strokeStyle = `rgba(255, 255, 255, ${opacidad})`;
            ctx.lineWidth = Math.max(1.5, radio * 0.075);
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';

            for (let i = 0; i < 6; i++) {
                const ang = (i * 60) * (Math.PI / 180);
                const cosA = Math.cos(ang);
                const sinA = Math.sin(ang);

                const tipX = cx + cosA * radio;
                const tipY = cy + sinA * radio;

                ctx.beginPath();
                ctx.moveTo(cx, cy);
                ctx.lineTo(tipX, tipY);

                // Ramificación V cerca de la punta
                const baseR = radio * 0.46;
                const baseX = cx + cosA * baseR;
                const baseY = cy + sinA * baseR;
                const ramaLen = radio * 0.34;
                const angIzq = ang - 0.72;
                const angDer = ang + 0.72;

                ctx.moveTo(baseX + Math.cos(angIzq) * ramaLen, baseY + Math.sin(angIzq) * ramaLen);
                ctx.lineTo(baseX, baseY);
                ctx.lineTo(baseX + Math.cos(angDer) * ramaLen, baseY + Math.sin(angDer) * ramaLen);
                ctx.stroke();
            }

            ctx.fillStyle = `rgba(255, 255, 255, ${opacidad * 1.15})`;
            ctx.beginPath();
            ctx.arc(cx, cy, Math.max(2, radio * 0.1), 0, Math.PI * 2);
            ctx.fill();

            ctx.restore();
        }

        function dibujarOrnamentosDecembrinos(ctx, W) {
            // Izquierda superior
            dibujarEstrellaColgante(ctx, 138, 48, 166, 44, 0.48);
            dibujarEstrellaColgante(ctx, 234, 48, 120, 25, 0.38);
            dibujarDestello(ctx, 182, 266, 20, 0.52);
            dibujarDestello(ctx, 134, 348, 16, 0.44);

            // Derecha superior
            dibujarEstrellaColgante(ctx, W - 138, 48, 166, 44, 0.48);
            dibujarEstrellaColgante(ctx, W - 234, 48, 120, 25, 0.38);
            dibujarDestello(ctx, W - 182, 266, 20, 0.52);
            dibujarDestello(ctx, W - 134, 348, 16, 0.44);

            // Flancos medios e inferiores
            dibujarCopoNieve(ctx, 116, 495, 23, 0.38);
            dibujarCopoNieve(ctx, W - 116, 495, 23, 0.38);

            dibujarCopoNieve(ctx, 148, 865, 27, 0.44);
            dibujarDestello(ctx, 232, 945, 19, 0.48);
            dibujarDestello(ctx, 122, 995, 15, 0.40);

            dibujarCopoNieve(ctx, W - 148, 865, 27, 0.44);
            dibujarDestello(ctx, W - 232, 945, 19, 0.48);
            dibujarDestello(ctx, W - 122, 995, 15, 0.40);
        }

        function dibujarLineaOrnamental(ctx, cx, y, ancho) {
            const grad = ctx.createLinearGradient(cx - ancho / 2, y, cx + ancho / 2, y);
            grad.addColorStop(0, 'rgba(229, 199, 123, 0)');
            grad.addColorStop(0.25, 'rgba(229, 199, 123, 0.75)');
            grad.addColorStop(0.5, 'rgba(255, 255, 255, 0.95)');
            grad.addColorStop(0.75, 'rgba(229, 199, 123, 0.75)');
            grad.addColorStop(1, 'rgba(229, 199, 123, 0)');
            ctx.fillStyle = grad;
            ctx.fillRect(cx - ancho / 2, y, ancho, 2);
        }

        function dibujarFondoCeremonial(ctx, W, H, alturaOnda = 110, conOrnamentosDecembrinos = false) {
            const gradBg = ctx.createRadialGradient(W / 2, H * 0.38, 80, W / 2, H * 0.5, W * 0.68);
            gradBg.addColorStop(0, '#0042b3');
            gradBg.addColorStop(0.55, '#002b7a');
            gradBg.addColorStop(1, '#00194d');
            ctx.fillStyle = gradBg;
            ctx.fillRect(0, 0, W, H);

            ctx.fillStyle = 'rgba(255, 255, 255, 0.045)';
            for (let x = 0; x < W; x += 8) {
                for (let y = 0; y < H; y += 8) {
                    ctx.fillRect(x, y, 1.5, 1.5);
                }
            }

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.32)';
            ctx.lineWidth = 2;
            ctx.strokeRect(32, 32, W - 64, H - 64);

            ctx.strokeStyle = 'rgba(229, 199, 123, 0.52)';
            ctx.lineWidth = 2;
            ctx.strokeRect(48, 48, W - 96, H - 96);

            if (conOrnamentosDecembrinos) {
                dibujarOrnamentosDecembrinos(ctx, W);
            } else {
                dibujarEstrellaDecorativa(ctx, 98, 98, 26);
                dibujarEstrellaDecorativa(ctx, W - 98, 98, 26);
                dibujarEstrellaDecorativa(ctx, 130, H - 155, 18);
                dibujarEstrellaDecorativa(ctx, W - 130, H - 155, 18);
            }

            const escala = alturaOnda / 110;
            ctx.save();
            ctx.beginPath();
            ctx.moveTo(0, H - 65 * escala);
            ctx.quadraticCurveTo(480, H - 5 * escala, 960, H - 55 * escala);
            ctx.quadraticCurveTo(1440, H - 105 * escala, W, H - 75 * escala);
            ctx.lineTo(W, H);
            ctx.lineTo(0, H);
            ctx.closePath();
            ctx.fillStyle = 'rgba(140, 224, 67, 0.9)';
            ctx.fill();

            ctx.beginPath();
            ctx.moveTo(0, H - 48 * escala);
            ctx.quadraticCurveTo(520, H, 1050, H - 42 * escala);
            ctx.quadraticCurveTo(1500, H - 78 * escala, W, H - 58 * escala);
            ctx.lineTo(W, H);
            ctx.lineTo(0, H);
            ctx.closePath();
            ctx.fillStyle = 'rgba(255, 255, 255, 0.95)';
            ctx.fill();

            ctx.beginPath();
            ctx.moveTo(0, H - 32 * escala);
            ctx.quadraticCurveTo(600, H + 5 * escala, 1200, H - 28 * escala);
            ctx.quadraticCurveTo(1550, H - 45 * escala, W, H - 38 * escala);
            ctx.lineTo(W, H);
            ctx.lineTo(0, H);
            ctx.closePath();
            ctx.fillStyle = '#00194d';
            ctx.fill();
            ctx.restore();
        }

        function dibujarLogosSuperiores(ctx, W, logosY, logosH, maxLogoW = 500) {
            const imgGob = document.getElementById('img-gobierno');
            const imgIna = document.getElementById('img-inatec');

            ctx.save();
            ctx.globalCompositeOperation = 'screen';
            if (imgGob && imgGob.naturalWidth > 0) {
                const rGob = imgGob.naturalWidth / imgGob.naturalHeight;
                let wGob = logosH * rGob, hGob = logosH;
                if (wGob > maxLogoW) { wGob = maxLogoW; hGob = wGob / rGob; }
                ctx.drawImage(imgGob, W / 2 - 44 - wGob, logosY + (logosH - hGob) / 2, wGob, hGob);
            }
            if (imgIna && imgIna.naturalWidth > 0) {
                const rIna = imgIna.naturalWidth / imgIna.naturalHeight;
                let wIna = logosH * rIna, hIna = logosH;
                if (wIna > maxLogoW) { wIna = maxLogoW; hIna = wIna / rIna; }
                ctx.drawImage(imgIna, W / 2 + 44, logosY + (logosH - hIna) / 2, wIna, hIna);
            }
            ctx.restore();

            ctx.fillStyle = 'rgba(255, 255, 255, 0.35)';
            ctx.fillRect(W / 2 - 1, logosY + 12, 2, logosH - 24);
        }

        function dibujarFranjaDatos(ctx, W, stripY, stripH, fecha, hora, lugar1, lugar2, ampliado = false) {
            const stripX = ampliado ? 140 : 160;
            const stripW = W - stripX * 2;

            ctx.fillStyle = ampliado ? 'rgba(255, 255, 255, 0.055)' : 'rgba(255, 255, 255, 0.045)';
            ctx.fillRect(stripX, stripY, stripW, stripH);

            ctx.fillStyle = 'rgba(255, 255, 255, 0.26)';
            ctx.fillRect(stripX, stripY, stripW, 1.5);
            ctx.fillRect(stripX, stripY + stripH, stripW, 1.5);

            const colW = stripW / 3;
            ctx.fillRect(stripX + colW, stripY + 18, 1.5, stripH - 36);
            ctx.fillRect(stripX + colW * 2, stripY + 18, 1.5, stripH - 36);

            ctx.textAlign = 'center';

            const fontLabel = ampliado ? '800 18.5px "Plus Jakarta Sans", sans-serif' : '700 16px "Plus Jakarta Sans", sans-serif';
            const fontFecha = ampliado ? '700 26px "Plus Jakarta Sans", sans-serif' : '700 22px "Plus Jakarta Sans", sans-serif';
            const fontHora  = ampliado ? '700 28px "Plus Jakarta Sans", sans-serif' : '700 24px "Plus Jakarta Sans", sans-serif';
            const fontLugar = ampliado ? '700 23px "Plus Jakarta Sans", sans-serif' : '700 20px "Plus Jakarta Sans", sans-serif';

            const yLabel  = ampliado ? stripY + 46 : stripY + 42;
            const yValor  = ampliado ? stripY + 96 : stripY + 84;
            const yLugar1 = ampliado ? stripY + 82 : stripY + 73;
            const yLugar2 = ampliado ? stripY + 113 : stripY + 99;

            const c1X = stripX + colW * 0.5;
            ctx.fillStyle = '#e5c77b';
            ctx.font = fontLabel;
            ctx.letterSpacing = '3.5px';
            ctx.fillText('FECHA', c1X, yLabel);
            ctx.letterSpacing = '0px';
            ctx.fillStyle = '#FFFFFF';
            ctx.font = fontFecha;
            ctx.fillText(fecha, c1X, yValor);

            const c2X = stripX + colW * 1.5;
            ctx.fillStyle = '#e5c77b';
            ctx.font = fontLabel;
            ctx.letterSpacing = '3.5px';
            ctx.fillText('HORA', c2X, yLabel);
            ctx.letterSpacing = '0px';
            ctx.fillStyle = '#FFFFFF';
            ctx.font = fontHora;
            ctx.fillText(hora, c2X, yValor);

            const c3X = stripX + colW * 2.5;
            ctx.fillStyle = '#e5c77b';
            ctx.font = fontLabel;
            ctx.letterSpacing = '3.5px';
            ctx.fillText('LUGAR', c3X, yLabel);
            ctx.letterSpacing = '0px';
            ctx.fillStyle = '#FFFFFF';
            ctx.font = fontLugar;
            ctx.fillText(lugar1, c3X, yLugar1);
            ctx.fillText(lugar2, c3X, yLugar2);
        }

        // EXPORTACIÓN TARJETAS 1, 2 Y 3: FORMACIÓN (CNFM)
        async function descargarInvitacionFormacion(indice, btn) {
            const datos = TARJETAS_FORMACION[indice];
            if (!datos) return;

            const span = btn.querySelector('span');
            const textoOriginal = span.textContent;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
            span.textContent = 'Generando PNG HD...';

            try {
                await document.fonts.ready;

                const W = 1800;
                const H = 1200;
                const canvas = document.createElement('canvas');
                canvas.width = W;
                canvas.height = H;
                const ctx = canvas.getContext('2d');

                dibujarFondoCeremonial(ctx, W, H, 110, false);
                dibujarLogosSuperiores(ctx, W, 86, 98, 520);

                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';
                ctx.fillStyle = '#FFFFFF';
                ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
                ctx.letterSpacing = '4.5px';
                ctx.fillText('CENTRO NACIONAL DE FORMACIÓN DE MAESTRAS Y MAESTROS', W / 2, 224);
                ctx.letterSpacing = '0px';

                ctx.fillStyle = '#bae6fd';
                ctx.font = '500 19px "Plus Jakarta Sans", sans-serif';
                ctx.letterSpacing = '1.5px';
                ctx.fillText('Sede Centro Tecnológico Olof Palme • Estelí', W / 2, 256);
                ctx.letterSpacing = '0px';

                dibujarLineaOrnamental(ctx, W / 2, 286, 760);

                ctx.fillStyle = '#e5c77b';
                ctx.font = '800 19px "Plus Jakarta Sans", sans-serif';
                ctx.letterSpacing = '6px';
                ctx.fillText('INVITACIÓN OFICIAL', W / 2, 334);
                ctx.letterSpacing = '0px';

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '700 80px "Cormorant Garamond", Georgia, serif';
                ctx.fillText('Acto Solemne de Promoción', W / 2, 410);

                ctx.fillStyle = '#bae6fd';
                ctx.font = 'italic 600 32px "Cormorant Garamond", Georgia, serif';
                ctx.fillText(datos.subtitulo_acto, W / 2, 452);

                ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
                ctx.font = '400 22px "Plus Jakarta Sans", sans-serif';
                const palabras = datos.texto_intro.split(' ');
                let linea1 = '', linea2 = '';
                for (const palabra of palabras) {
                    const prueba = linea1 ? linea1 + ' ' + palabra : palabra;
                    if (ctx.measureText(prueba).width <= 1120) linea1 = prueba;
                    else linea2 = linea2 ? linea2 + ' ' + palabra : palabra;
                }
                ctx.fillText(linea1, W / 2, 506);
                ctx.fillText(linea2, W / 2, 538);

                dibujarLineaOrnamental(ctx, W / 2, 576, 1260);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '800 32px "Plus Jakarta Sans", sans-serif';
                ctx.letterSpacing = '2px';
                ctx.fillText(datos.programa, W / 2, 668);
                ctx.letterSpacing = '0px';

                dibujarLineaOrnamental(ctx, W / 2, 740, 1260);

                dibujarFranjaDatos(ctx, W, 778, 126, 'Viernes, 11 de diciembre de 2026', '9:00 a.m.', 'Auditorio del Centro Tecnológico', 'Olof Palme, Estelí', false);

                ctx.fillStyle = '#FFFFFF';
                ctx.font = 'italic 600 28px "Cormorant Garamond", Georgia, serif';
                ctx.fillText('¡Su distinguida presencia dará mayor realce a este logro!', W / 2, 958);

                ctx.fillStyle = '#9be858';
                ctx.font = '800 17px "Plus Jakarta Sans", sans-serif';
                ctx.letterSpacing = '4px';
                ctx.fillText('TECNOLÓGICO NACIONAL • EDUCACIÓN GRATUITA Y DE CALIDAD', W / 2, 998);
                ctx.letterSpacing = '0px';

                const link = document.createElement('a');
                link.download = datos.archivo;
                link.href = canvas.toDataURL('image/png', 1.0);
                link.click();
            } catch (error) {
                console.error(error);
                alert('No se pudo exportar la imagen.');
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-wait');
                span.textContent = textoOriginal;
            }
        }

        // EXPORTACIÓN TARJETAS 4 Y 5: EDUCACIÓN TÉCNICA (CENTRO TECNOLÓGICO OLOF PALME)
        async function descargarInvitacionOlof(modo, btn) {
            const span = btn.querySelector('span');
            const textoOriginal = span.textContent;
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-wait');
            span.textContent = 'Generando PNG HD...';

            try {
                await document.fonts.ready;

                const W = 1800;
                const H = 1200;
                const canvas = document.createElement('canvas');
                canvas.width = W;
                canvas.height = H;
                const ctx = canvas.getContext('2d');

                dibujarFondoCeremonial(ctx, W, H, 76, true);
                ctx.textAlign = 'center';
                ctx.textBaseline = 'alphabetic';

                if (modo === 'general') {
                    dibujarLogosSuperiores(ctx, W, 88, 92, 500);

                    if (canvasLogoOlofLimpio) {
                        const hOlof = 112;
                        const wOlof = hOlof * (canvasLogoOlofLimpio.width / canvasLogoOlofLimpio.height);
                        ctx.drawImage(canvasLogoOlofLimpio, (W - wOlof) / 2, 196, wOlof, hOlof);
                    }

                    dibujarLineaOrnamental(ctx, W / 2, 330, 880);

                    ctx.fillStyle = '#e5c77b';
                    ctx.font = '800 19px "Plus Jakarta Sans", sans-serif';
                    ctx.letterSpacing = '6px';
                    ctx.fillText('INVITACIÓN OFICIAL', W / 2, 370);
                    ctx.letterSpacing = '0px';

                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = '700 84px "Cormorant Garamond", Georgia, serif';
                    ctx.fillText('Promoción de Educación Técnica', W / 2, 446);

                    ctx.fillStyle = '#bae6fd';
                    ctx.font = 'italic 600 32px "Cormorant Garamond", Georgia, serif';
                    ctx.fillText('Acto Solemne de Graduación • Generación 2026', W / 2, 488);

                    ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
                    ctx.font = '400 22.5px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText('Tenemos el honor de invitarle a celebrar el esfuerzo, dedicación y', W / 2, 540);
                    ctx.fillText('culminación exitosa de los estudios de nuestros nuevos Técnicos Profesionales.', W / 2, 574);

                    dibujarFranjaDatos(ctx, W, 610, 142, 'Sábado, 12 de diciembre de 2026', '10:00 a.m.', 'Auditorio del Centro Tecnológico', 'Olof Palme, Estelí', true);

                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = 'italic 600 29px "Cormorant Garamond", Georgia, serif';
                    ctx.fillText('¡Su distinguida presencia dará mayor realce a este logro!', W / 2, 804);

                    ctx.fillStyle = '#9be858';
                    ctx.font = '800 17.5px "Plus Jakarta Sans", sans-serif';
                    ctx.letterSpacing = '4px';
                    ctx.fillText('TECNOLÓGICO NACIONAL • EDUCACIÓN GRATUITA Y DE CALIDAD', W / 2, 840);
                    ctx.letterSpacing = '0px';

                    if (canvasLogo4719Limpio) {
                        const h4719 = 242;
                        const w4719 = h4719 * (canvasLogo4719Limpio.width / canvasLogo4719Limpio.height);
                        ctx.drawImage(canvasLogo4719Limpio, (W - w4719) / 2, 860, w4719, h4719);
                    }
                } else {
                    dibujarLogosSuperiores(ctx, W, 82, 88, 490);

                    if (canvasLogoOlofLimpio) {
                        const hOlof = 104;
                        const wOlof = hOlof * (canvasLogoOlofLimpio.width / canvasLogoOlofLimpio.height);
                        ctx.drawImage(canvasLogoOlofLimpio, (W - wOlof) / 2, 182, wOlof, hOlof);
                    }

                    const nombreInv = document.getElementById('input-invitado-nombre').value.trim() || 'Nombre de la Persona';
                    const cargoInv = document.getElementById('input-invitado-cargo').value.trim();

                    ctx.fillStyle = '#e5c77b';
                    ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
                    ctx.letterSpacing = '7.5px';
                    ctx.fillText('INVITADO', W / 2, 326);
                    ctx.letterSpacing = '0px';

                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = '700 76px "Cormorant Garamond", Georgia, serif';
                    ctx.fillText('Promoción de Educación Técnica', W / 2, 394);

                    const boxX = 210;
                    const boxY = 418;
                    const boxW = W - 420;
                    const boxH = cargoInv ? 142 : 104;

                    ctx.fillStyle = 'rgba(255, 255, 255, 0.055)';
                    ctx.fillRect(boxX, boxY, boxW, boxH);

                    ctx.fillStyle = 'rgba(229, 199, 123, 0.78)';
                    ctx.fillRect(boxX, boxY, boxW, 2);
                    ctx.fillRect(boxX, boxY + boxH, boxW, 2);

                    let fontSizeNombre = 60;
                    ctx.font = `700 ${fontSizeNombre}px "Cormorant Garamond", Georgia, serif`;
                    while (ctx.measureText(nombreInv).width > boxW - 60 && fontSizeNombre > 34) {
                        fontSizeNombre -= 2;
                        ctx.font = `700 ${fontSizeNombre}px "Cormorant Garamond", Georgia, serif`;
                    }
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillText(nombreInv, W / 2, cargoInv ? boxY + 66 : boxY + 68);

                    if (cargoInv) {
                        ctx.fillStyle = '#e5c77b';
                        ctx.font = '700 23px "Plus Jakarta Sans", sans-serif';
                        ctx.letterSpacing = '3.5px';
                        ctx.fillText(cargoInv.toUpperCase(), W / 2, boxY + 116);
                        ctx.letterSpacing = '0px';
                    }

                    const textY = boxY + boxH + 40;
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
                    ctx.font = '400 22px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText('Tenemos el honor de invitarle a celebrar el esfuerzo, dedicación y', W / 2, textY);
                    ctx.fillText('culminación exitosa de los estudios de nuestros nuevos Técnicos Profesionales.', W / 2, textY + 32);

                    const stripY = textY + 62;
                    dibujarFranjaDatos(ctx, W, stripY, 138, 'Sábado, 12 de diciembre de 2026', '10:00 a.m.', 'Auditorio del Centro Tecnológico', 'Olof Palme, Estelí', true);

                    const closeY = stripY + 182;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = 'italic 600 28px "Cormorant Garamond", Georgia, serif';
                    ctx.fillText('¡Su distinguida presencia dará mayor realce a este logro!', W / 2, closeY);

                    ctx.fillStyle = '#9be858';
                    ctx.font = '800 17.5px "Plus Jakarta Sans", sans-serif';
                    ctx.letterSpacing = '4px';
                    ctx.fillText('TECNOLÓGICO NACIONAL • EDUCACIÓN GRATUITA Y DE CALIDAD', W / 2, closeY + 34);
                    ctx.letterSpacing = '0px';

                    if (canvasLogo4719Limpio) {
                        const topLogo47 = closeY + 50;
                        const h4719 = Math.max(205, Math.min(220, 1110 - topLogo47));
                        const w4719 = h4719 * (canvasLogo4719Limpio.width / canvasLogo4719Limpio.height);
                        ctx.drawImage(canvasLogo4719Limpio, (W - w4719) / 2, topLogo47, w4719, h4719);
                    }
                }

                let nombreArchivo = 'Invitacion-General-Educacion-Tecnica-Olof-Palme-2026.png';
                if (modo === 'invitado') {
                    const slugInvitado = (document.getElementById('input-invitado-nombre').value.trim() || 'Invitado')
                        .normalize('NFD')
                        .replace(/[\u0300-\u036f]/g, '')
                        .replace(/[^a-zA-Z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '');
                    nombreArchivo = `Invitacion-Olof-Palme-${slugInvitado}-2026.png`;
                }

                const link = document.createElement('a');
                link.download = nombreArchivo;
                link.href = canvas.toDataURL('image/png', 1.0);
                link.click();
            } catch (error) {
                console.error(error);
                alert('No se pudo exportar la imagen.');
            } finally {
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-wait');
                span.textContent = textoOriginal;
            }
        }
    </script>
</body>
</html>