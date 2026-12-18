<?php
/**
 * Qué: ayuda para descargar el paquete.
 * Propósito: indicar cómo elegir la versión y qué trae el ZIP.
 * Contexto: archivos Windows y Linux todavía por publicar.
 *
 * @author Cristian Deysdayr Jimenez
 */

$paginaActual = 'ayuda';
$titulo = 'Ayuda | Herramientas SENA';
require __DIR__ . '/parciales/cabecera.php';
?>
        <section class="pagina-interna contenedor">
            <header class="encabezado-pagina">
                <p class="etiqueta">Paquete de herramientas</p>
                <h1>Ayuda</h1>
                <p>En Inicio pulsa la herramienta que necesitas. Abajo aparece su descarga para Windows o Linux.</p>
            </header>
            <div class="rejilla-ayuda">
                <article class="bloque-ayuda">
                    <h2>Versión Windows</h2>
                    <ol>
                        <li>En <a href="index.php">Inicio</a>, pulsa la herramienta y luego Versión Windows.</li>
                        <li>Guarda el archivo ZIP.</li>
                        <li>Descomprímelo y abre la herramienta que necesites.</li>
                    </ol>
                </article>
                <article class="bloque-ayuda">
                    <h2>Versión Linux</h2>
                    <ol>
                        <li>En <a href="index.php">Inicio</a>, pulsa la herramienta y luego Versión Linux.</li>
                        <li>Guarda el archivo ZIP.</li>
                        <li>Descomprímelo y abre la herramienta que necesites.</li>
                    </ol>
                </article>
            </div>
        </section>
<?php require __DIR__ . '/parciales/pie.php'; ?>
