<?php
/**
 * Qué: portada del paquete de herramientas.
 * Propósito: presentar Bot SENA SOFIA, Consulta de SharePoint y las dos descargas.
 * Contexto: un ZIP para Windows y otro para Linux, cada uno con las dos herramientas.
 *
 * @author Cristian Deysdayr Jimenez
 */

$paginaActual = 'inicio';
$titulo = 'Paquete de Herramientas SENA';
require __DIR__ . '/parciales/cabecera.php';
?>
        <section class="hero contenedor">
            <div class="hero-texto">
                <h1>
                    <span class="h1-linea">Paquete de Herramientas</span>
                    <span class="h1-sena">SENA</span>
                </h1>
                <p>Automatiza tus procesos y accede a la información de forma más rápida y sencilla.</p>
            </div>
            <div class="hero-visual">
                <div class="hero-lema">
                    <?php $claseMarca = 'lema-icono'; require __DIR__ . '/parciales/marca.php'; ?>
                    <p class="script">Transformando vidas</p>
                </div>
                <div class="hero-foto" aria-hidden="true">
                    <svg viewBox="0 0 640 400" preserveAspectRatio="xMidYMid slice">
                        <defs>
                            <linearGradient id="cielo" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#f4f8f6"/>
                                <stop offset="1" stop-color="#c9ddd2"/>
                            </linearGradient>
                        </defs>
                        <rect width="640" height="400" fill="url(#cielo)"/>
                        <ellipse cx="90" cy="250" rx="90" ry="70" fill="#d5ebda"/>
                        <rect x="168" y="70" width="340" height="230" fill="#f3f6f4"/>
                        <rect x="188" y="92" width="300" height="150" fill="#d5e0da"/>
                        <?php for ($fila = 0; $fila < 5; $fila++) : ?>
                            <?php for ($col = 0; $col < 8; $col++) : ?>
                                <rect
                                    x="<?php echo 198 + ($col * 36); ?>"
                                    y="<?php echo 102 + ($fila * 27); ?>"
                                    width="24"
                                    height="16"
                                    fill="#8eaaa0"
                                />
                            <?php endfor; ?>
                        <?php endfor; ?>
                        <rect x="300" y="242" width="70" height="58" fill="#e7eee9"/>
                        <path d="M250 62 H430 L470 92 H210 Z" fill="#e7eee9"/>
                        <circle cx="70" cy="230" r="62" fill="#6eaf72"/>
                        <rect x="62" y="230" width="16" height="78" fill="#6a5142"/>
                        <circle cx="575" cy="214" r="70" fill="#2f7d49"/>
                        <rect x="566" y="220" width="18" height="92" fill="#5b4538"/>
                        <ellipse cx="250" cy="250" rx="46" ry="34" fill="#8fc48a"/>
                        <ellipse cx="330" cy="360" rx="250" ry="26" fill="#d3e6cc"/>
                    </svg>
                </div>
            </div>
        </section>

        <section class="herramientas contenedor" aria-label="Herramientas del paquete">
            <article class="tarjeta" data-herramienta="sofia">
                <div class="ilustracion">
                    <svg class="robot" viewBox="0 0 180 210" role="img" aria-label="Robot del Bot SENA SOFIA">
                        <line x1="90" y1="24" x2="90" y2="8" stroke="#147a38" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="90" cy="8" r="6" fill="#2dae4e"/>
                        <rect x="28" y="46" width="16" height="28" rx="6" fill="#147a38"/>
                        <rect x="136" y="46" width="16" height="28" rx="6" fill="#147a38"/>
                        <rect x="40" y="24" width="100" height="82" rx="28" fill="#f7f7f7" stroke="#173028" stroke-width="5"/>
                        <circle cx="68" cy="58" r="13" fill="#173028"/>
                        <circle cx="112" cy="58" r="13" fill="#173028"/>
                        <circle cx="72" cy="54" r="4" fill="#ffffff"/>
                        <circle cx="116" cy="54" r="4" fill="#ffffff"/>
                        <path d="M72 82 Q90 94 108 82" fill="none" stroke="#173028" stroke-width="4" stroke-linecap="round"/>
                        <path d="M58 112 Q46 150 38 168" fill="none" stroke="#173028" stroke-width="12" stroke-linecap="round"/>
                        <circle cx="36" cy="172" r="8" fill="#f7f7f7" stroke="#173028" stroke-width="4"/>
                        <path d="M122 108 L150 78" fill="none" stroke="#173028" stroke-width="12" stroke-linecap="round"/>
                        <circle cx="156" cy="70" r="9" fill="#f7f7f7" stroke="#173028" stroke-width="4"/>
                        <path d="M156 58 V48" stroke="#2dae4e" stroke-width="3" stroke-linecap="round"/>
                        <rect x="58" y="112" width="64" height="62" rx="22" fill="#f7f7f7" stroke="#173028" stroke-width="5"/>
                        <circle cx="90" cy="140" r="14" fill="#147a38"/>
                        <path fill="#ffffff" d="M90 131.5 L87.2 134.2 L78.2 129.6 L80.4 127.2 L87.6 133.2 L90 131.8 L92.4 133.2 L99.6 127.2 L101.8 129.6 L92.8 134.2 Z"/>
                        <rect x="70" y="176" width="14" height="18" rx="4" fill="#173028"/>
                        <rect x="96" y="176" width="14" height="18" rx="4" fill="#173028"/>
                    </svg>
                </div>
                <div>
                    <p class="etiqueta">Herramienta 1</p>
                    <h2>Bot SENA SOFIA</h2>
                    <p>Consulta fácilmente la plataforma Sofia Plus, accede a tu información y realiza búsquedas de forma rápida.</p>
                    <p>Pulsa esta tarjeta para ver la descarga, los recursos del computador y cómo abrirla.</p>
                    <ul class="sellos">
                        <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Acceso rápido</li>
                        <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Fácil de usar</li>
                        <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> 100% seguro</li>
                    </ul>
                </div>
            </article>

            <article class="tarjeta" data-herramienta="sharepoint">
                <div class="ilustracion ilustracion-sharepoint" aria-hidden="true">
                    <span class="burbuja burbuja-a"></span>
                    <span class="burbuja burbuja-b"></span>
                    <span class="burbuja burbuja-c"></span>
                    <span class="cuadro-s">S</span>
                    <svg class="lupa" viewBox="0 0 80 80">
                        <circle cx="34" cy="34" r="18" fill="none" stroke="#24312c" stroke-width="6"/>
                        <circle cx="34" cy="34" r="10" fill="none" stroke="#8fd0cb" stroke-width="4"/>
                        <path d="M48 48 L66 66" stroke="#24312c" stroke-width="8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <p class="etiqueta">Herramienta 2</p>
                    <h2>Consulta de SharePoint</h2>
                    <p>Busca y consulta información en SharePoint de manera práctica y sin complicaciones.</p>
                    <p>Pulsa esta tarjeta para ver la descarga, los recursos del computador y cómo abrirla.</p>
                    <ul class="sellos">
                        <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Búsqueda eficiente</li>
                        <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Interfaz simple</li>
                        <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Optimizado</li>
                    </ul>
                </div>
            </article>
        </section>

        <section class="descarga contenedor" id="descarga-paquete" data-panel-descarga hidden aria-labelledby="titulo-descarga">
            <svg class="caja-zip" viewBox="0 0 160 140" role="img" aria-label="Caja con archivo ZIP">
                <path d="M18 48 H78 L92 62 H142 L150 78 V124 H10 V78 Z" fill="#c9864a"/>
                <path d="M18 48 L40 28 H108 L92 48 Z" fill="#e2b07a"/>
                <path d="M92 48 L118 28 H132 L108 48 Z" fill="#d7a06a"/>
                <path d="M10 78 H150 L142 124 H18 Z" fill="#b8743b"/>
                <path d="M70 28 H90 V70 H70 Z" fill="#f7f7f7" stroke="#d9d9d9"/>
                <rect x="74" y="40" width="12" height="8" fill="#1a9a45"/>
                <rect x="74" y="52" width="12" height="8" fill="#1a9a45" opacity="0.7"/>
                <text x="80" y="66" text-anchor="middle" font-family="Montserrat, sans-serif" font-size="9" font-weight="800" fill="#147a38">ZIP</text>
            </svg>
            <div>
                <h2 id="titulo-descarga">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v7m0 0 3-3m-3 3-3-3M8 17h8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Descarga el Paquete Completo
                </h2>
                <p>Obtén las dos herramientas (Bot SENA SOFIA y Consulta de SharePoint) en un solo archivo ZIP, compatible con Windows y Linux.</p>
                <div class="botones-zip">
                    <a class="boton-zip boton-windows" href="descargas/paquete-windows.zip" download data-paquete>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.2 11 4.1V11H3V5.2Zm0 13.2L11 19.5V12.6H3v5.8ZM12.2 4 21 2.8v8.2h-8.8V4ZM12.2 12.6H21v8.2l-8.8-1.2v-7Z"/></svg>
                        <span>
                            <strong>Versión Windows</strong>
                            <small>Descargar ZIP</small>
                        </span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v8.2l2.8-2.8 1.4 1.4L12 15.9 6.8 9.8l1.4-1.4 2.8 2.8V3zM5 18h14v2H5z"/></svg>
                    </a>
                    <a class="boton-zip boton-linux" href="descargas/paquete-linux.zip" download data-paquete>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.2 2.2c1.3 1.5 1.5 2.8.8 4.2 1 .4 1.7 1.2 1.7 2.2 0-.2.4-.5.8-.5.6 1.5-.2 2.6-1.2 3.2 1 .7 1.7 1.8 1.7 3.2 0 2.6-2.2 4.5-5.2 4.5-2.4 0-4.3-1.2-5-3-.2.8-1 1.4-2 1.4v-1.6c.5 0 .8-.3.8-.8 0-1.2.7-2 1.6-2.4-.8-.5-1.4-1.4-1.2-2.6.5 0 .9.3 1.1.8.5-.9 1.4-1.5 2.4-1.7-.4-1.2-.2-2.6 1.3-4.5.3 1.1 1 1.8 2.4 1.6Z"/><circle cx="10.2" cy="8.2" r=".7" fill="#0c4e34"/><circle cx="13.1" cy="8.2" r=".7" fill="#0c4e34"/></svg>
                        <span>
                            <strong>Versión Linux</strong>
                            <small>Descargar ZIP</small>
                        </span>
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v8.2l2.8-2.8 1.4 1.4L12 15.9 6.8 9.8l1.4-1.4 2.8 2.8V3zM5 18h14v2H5z"/></svg>
                    </a>
                </div>
                <p class="aviso-descarga" role="status" hidden>El archivo ZIP todavía no está publicado. Cuando lo dejes en la carpeta de descargas, el botón lo entregará.</p>
            </div>
            <ul class="lista-ok">
                <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Compatible con Windows y Linux</li>
                <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Instalación sencilla</li>
                <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Herramientas 100% seguras</li>
                <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Desarrollado por el SENA</li>
            </ul>
        </section>

        <div id="descarga-sofia" data-panel-descarga hidden>
            <section class="descarga contenedor" aria-labelledby="titulo-sofia">
                <svg class="caja-zip" viewBox="0 0 160 140" role="img" aria-label="Caja con archivo ZIP">
                    <path d="M18 48 H78 L92 62 H142 L150 78 V124 H10 V78 Z" fill="#c9864a"/>
                    <path d="M18 48 L40 28 H108 L92 48 Z" fill="#e2b07a"/>
                    <path d="M92 48 L118 28 H132 L108 48 Z" fill="#d7a06a"/>
                    <path d="M10 78 H150 L142 124 H18 Z" fill="#b8743b"/>
                    <path d="M70 28 H90 V70 H70 Z" fill="#f7f7f7" stroke="#d9d9d9"/>
                    <rect x="74" y="40" width="12" height="8" fill="#1a9a45"/>
                    <rect x="74" y="52" width="12" height="8" fill="#1a9a45" opacity="0.7"/>
                    <text x="80" y="66" text-anchor="middle" font-family="Montserrat, sans-serif" font-size="9" font-weight="800" fill="#147a38">ZIP</text>
                </svg>
                <div>
                    <h2 id="titulo-sofia">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v7m0 0 3-3m-3 3-3-3M8 17h8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Bot SENA SOFIA
                    </h2>
                    <p>Elige la versión del computador donde se va a guardar y abrir la herramienta. No se instala: se descomprime y se abre el archivo.</p>
                    <div class="botones-zip">
                        <a class="boton-zip boton-windows" href="descargas/bot-sofia-windows.zip" download data-paquete>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.2 11 4.1V11H3V5.2Zm0 13.2L11 19.5V12.6H3v5.8ZM12.2 4 21 2.8v8.2h-8.8V4ZM12.2 12.6H21v8.2l-8.8-1.2v-7Z"/></svg>
                            <span>
                                <strong>Versión Windows</strong>
                                <small>ZIP · 434 MB</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v8.2l2.8-2.8 1.4 1.4L12 15.9 6.8 9.8l1.4-1.4 2.8 2.8V3zM5 18h14v2H5z"/></svg>
                        </a>
                        <a class="boton-zip boton-linux" href="descargas/bot-sofia-linux.tar.gz" download data-paquete>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.2 2.2c1.3 1.5 1.5 2.8.8 4.2 1 .4 1.7 1.2 1.7 2.2 0-.2.4-.5.8-.5.6 1.5-.2 2.6-1.2 3.2 1 .7 1.7 1.8 1.7 3.2 0 2.6-2.2 4.5-5.2 4.5-2.4 0-4.3-1.2-5-3-.2.8-1 1.4-2 1.4v-1.6c.5 0 .8-.3.8-.8 0-1.2.7-2 1.6-2.4-.8-.5-1.4-1.4-1.2-2.6.5 0 .9.3 1.1.8.5-.9 1.4-1.5 2.4-1.7-.4-1.2-.2-2.6 1.3-4.5.3 1.1 1 1.8 2.4 1.6Z"/><circle cx="10.2" cy="8.2" r=".7" fill="#0c4e34"/><circle cx="13.1" cy="8.2" r=".7" fill="#0c4e34"/></svg>
                            <span>
                                <strong>Versión Linux</strong>
                                <small>Ubuntu · tar.gz</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v8.2l2.8-2.8 1.4 1.4L12 15.9 6.8 9.8l1.4-1.4 2.8 2.8V3zM5 18h14v2H5z"/></svg>
                        </a>
                    </div>
                    <p class="aviso-descarga" role="status" hidden>El archivo todavía no está publicado. Cuando lo dejes en la carpeta de descargas, el botón lo entregará.</p>
                </div>
                <ul class="lista-ok">
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Windows 10 u 11, 64 bits</li>
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Ubuntu 24.04, 64 bits</li>
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> 8 GB de RAM para una persona</li>
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Internet para consultar SofíaPlus</li>
                </ul>
            </section>
            <section class="pagina-interna contenedor" aria-label="Recursos e instalación de Bot SENA SOFIA">
                <div class="rejilla-ayuda">
                    <article class="bloque-ayuda">
                        <h2>Versión Windows</h2>
                        <p>Para un computador de escritorio o portátil con Windows 10 o Windows 11, de 64 bits. Un celular o una tablet no la soportan.</p>
                        <p>RAM: 8 GB para una persona. 16 GB si varias personas entran al mismo tiempo por el enlace, porque cada consulta abre un navegador en ese computador.</p>
                        <p>Disco: 3 GB libres. El ZIP pesa 434 MB y, ya descomprimido, la carpeta ocupa cerca de 1 GB. La primera vez el navegador se copia al disco del equipo.</p>
                        <p>Programas: Windows 11 ya trae el visor de la ventana. Hace falta internet para consultar SofíaPlus.</p>
                        <ol>
                            <li>Pulsa Versión Windows y guarda el ZIP.</li>
                            <li>Clic derecho en el archivo y elige Extraer todo.</li>
                            <li>Entra a la carpeta que se creó.</li>
                            <li>Doble clic en SofiaConsulta.exe.</li>
                            <li>Si Windows muestra un aviso, elige Más información y luego Ejecutar de todas formas.</li>
                            <li>La primera vez espera el aviso de que prepara el navegador. No cierres la ventana.</li>
                            <li>Cuando se abre el panel, la herramienta ya está lista.</li>
                        </ol>
                    </article>
                    <article class="bloque-ayuda">
                        <h2>Versión Linux</h2>
                        <p>Para un computador de escritorio o portátil con Ubuntu 24.04, de 64 bits. Un celular o una tablet no la soportan. El archivo es tar.gz, no ZIP: Ubuntu necesita los permisos de ejecución.</p>
                        <p>RAM: 8 GB para una persona. 16 GB si varias personas entran al mismo tiempo por el enlace, porque cada consulta abre un navegador en ese computador.</p>
                        <p>Disco: 3 GB libres. Descomprime el archivo en el disco del equipo, no en una memoria con formato Windows.</p>
                        <p>Programas: el navegador del sistema, por ejemplo Firefox, e internet. El navegador de las consultas ya viene dentro.</p>
                        <ol>
                            <li>Pulsa Versión Linux y guarda el archivo en la carpeta personal.</li>
                            <li>Abre una terminal en esa carpeta y ejecuta: tar -xzf bot-sofia-linux.tar.gz</li>
                            <li>Entra a la carpeta SofiaConsulta.</li>
                            <li>Doble clic en SofiaConsulta.desktop. Si Ubuntu pregunta, elige Permitir ejecutar.</li>
                            <li>También puedes abrir la terminal en esa carpeta y ejecutar: ./lanzar-linux.sh</li>
                            <li>El panel se abre en el navegador. Ahí ya está la herramienta.</li>
                            <li>Para cerrarla usa Salir de la app, en el panel.</li>
                        </ol>
                    </article>
                </div>
            </section>
        </div>

        <div id="descarga-sharepoint" data-panel-descarga hidden>
            <section class="descarga contenedor" aria-labelledby="titulo-sharepoint">
                <svg class="caja-zip" viewBox="0 0 160 140" role="img" aria-label="Caja con archivo ZIP">
                    <path d="M18 48 H78 L92 62 H142 L150 78 V124 H10 V78 Z" fill="#c9864a"/>
                    <path d="M18 48 L40 28 H108 L92 48 Z" fill="#e2b07a"/>
                    <path d="M92 48 L118 28 H132 L108 48 Z" fill="#d7a06a"/>
                    <path d="M10 78 H150 L142 124 H18 Z" fill="#b8743b"/>
                    <path d="M70 28 H90 V70 H70 Z" fill="#f7f7f7" stroke="#d9d9d9"/>
                    <rect x="74" y="40" width="12" height="8" fill="#1a9a45"/>
                    <rect x="74" y="52" width="12" height="8" fill="#1a9a45" opacity="0.7"/>
                    <text x="80" y="66" text-anchor="middle" font-family="Montserrat, sans-serif" font-size="9" font-weight="800" fill="#147a38">ZIP</text>
                </svg>
                <div>
                    <h2 id="titulo-sharepoint">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v7m0 0 3-3m-3 3-3-3M8 17h8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Consulta de SharePoint
                    </h2>
                    <p>Elige la versión del computador donde se va a guardar y abrir la herramienta. Quien solo recibe el enlace entra por el navegador y no instala nada.</p>
                    <div class="botones-zip">
                        <a class="boton-zip boton-windows" href="descargas/consulta-sharepoint-windows.zip" download data-paquete>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5.2 11 4.1V11H3V5.2Zm0 13.2L11 19.5V12.6H3v5.8ZM12.2 4 21 2.8v8.2h-8.8V4ZM12.2 12.6H21v8.2l-8.8-1.2v-7Z"/></svg>
                            <span>
                                <strong>Versión Windows</strong>
                                <small>ZIP · 95 MB</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v8.2l2.8-2.8 1.4 1.4L12 15.9 6.8 9.8l1.4-1.4 2.8 2.8V3zM5 18h14v2H5z"/></svg>
                        </a>
                        <a class="boton-zip boton-linux" href="descargas/consulta-sharepoint-ubuntu.tar.gz" download data-paquete>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.2 2.2c1.3 1.5 1.5 2.8.8 4.2 1 .4 1.7 1.2 1.7 2.2 0-.2.4-.5.8-.5.6 1.5-.2 2.6-1.2 3.2 1 .7 1.7 1.8 1.7 3.2 0 2.6-2.2 4.5-5.2 4.5-2.4 0-4.3-1.2-5-3-.2.8-1 1.4-2 1.4v-1.6c.5 0 .8-.3.8-.8 0-1.2.7-2 1.6-2.4-.8-.5-1.4-1.4-1.2-2.6.5 0 .9.3 1.1.8.5-.9 1.4-1.5 2.4-1.7-.4-1.2-.2-2.6 1.3-4.5.3 1.1 1 1.8 2.4 1.6Z"/><circle cx="10.2" cy="8.2" r=".7" fill="#0c4e34"/><circle cx="13.1" cy="8.2" r=".7" fill="#0c4e34"/></svg>
                            <span>
                                <strong>Versión Linux</strong>
                                <small>Ubuntu · 351 MB</small>
                            </span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 3h2v8.2l2.8-2.8 1.4 1.4L12 15.9 6.8 9.8l1.4-1.4 2.8 2.8V3zM5 18h14v2H5z"/></svg>
                        </a>
                    </div>
                    <p class="aviso-descarga" role="status" hidden>El archivo todavía no está publicado. Cuando lo dejes en la carpeta de descargas, el botón lo entregará.</p>
                </div>
                <ul class="lista-ok">
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Windows 10 u 11, 64 bits</li>
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Ubuntu 24.04, 64 bits</li>
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> 4 GB de RAM para una persona</li>
                    <li><span class="ok" aria-hidden="true"><svg viewBox="0 0 12 12"><path d="M2 6.2 4.6 8.8 10 3.2"/></svg></span> Internet para abrir SharePoint</li>
                </ul>
            </section>
            <section class="pagina-interna contenedor" aria-label="Recursos e instalación de Consulta de SharePoint">
                <div class="rejilla-ayuda">
                    <article class="bloque-ayuda">
                        <h2>Versión Windows</h2>
                        <p>Para un computador de escritorio o portátil con Windows 10 o Windows 11, de 64 bits. Un celular no la soporta.</p>
                        <p>RAM: 4 GB para una persona. 8 GB si entran varias al mismo tiempo, porque cada una abre un navegador en ese computador.</p>
                        <p>Disco: 1 GB libre. El ZIP pesa 95 MB y, ya descomprimido, ocupa 680 MB.</p>
                        <p>Programas: Edge o Chrome, e internet.</p>
                        <ol>
                            <li>Pulsa Versión Windows y guarda el ZIP.</li>
                            <li>Clic derecho en el archivo y elige Extraer todo.</li>
                            <li>Entra a la carpeta REVISION DE EVIDENCIAS.</li>
                            <li>Doble clic en INICIAR BOT ACA.</li>
                            <li>Espera a que se abra el panel. Ahí ya está la herramienta.</li>
                        </ol>
                    </article>
                    <article class="bloque-ayuda">
                        <h2>Versión Linux</h2>
                        <p>Para un computador de escritorio o portátil con Ubuntu 24.04, de 64 bits. Un celular no la soporta.</p>
                        <p>RAM: 4 GB para una persona. 8 GB si entran varias al mismo tiempo, porque cada una abre un navegador en ese computador.</p>
                        <p>Disco: 2 GB libres. El archivo pesa 351 MB y, ya extraído, ocupa 1,1 GB.</p>
                        <p>Programas: Firefox e internet. El navegador de las consultas ya viene dentro.</p>
                        <ol>
                            <li>Pulsa Versión Linux y guarda el archivo.</li>
                            <li>Clic derecho en el archivo y elige Extraer aquí.</li>
                            <li>Entra a la carpeta RevisionEvidencias.</li>
                            <li>Doble clic en RevisionEvidencias.</li>
                            <li>El panel se abre en Firefox. Ahí ya está la herramienta.</li>
                        </ol>
                    </article>
                </div>
            </section>
        </div>
<?php require __DIR__ . '/parciales/pie.php'; ?>
