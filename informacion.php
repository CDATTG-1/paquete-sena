<?php
/**
 * Qué: explicación de las dos herramientas del paquete.
 * Propósito: ampliar lo que resume cada tarjeta de la portada.
 * Contexto: Bot SENA SOFIA y Consulta de SharePoint.
 *
 * @author Cristian Deysdayr Jimenez
 */

$paginaActual = 'informacion';
$titulo = 'Información | Herramientas SENA';
require __DIR__ . '/parciales/cabecera.php';
?>
        <section class="pagina-interna contenedor">
            <header class="encabezado-pagina">
                <p class="etiqueta">Paquete de herramientas</p>
                <h1>Información</h1>
                <p>El paquete reúne dos herramientas en un solo ZIP. Hay una versión para Windows y otra para Linux.</p>
            </header>
            <div class="rejilla-ayuda">
                <article class="bloque-ayuda">
                    <p class="etiqueta">Herramienta 1</p>
                    <h2>Bot SENA SOFIA</h2>
                    <p>Consulta fácilmente la plataforma Sofia Plus, accede a tu información y realiza búsquedas de forma rápida.</p>
                </article>
                <article class="bloque-ayuda">
                    <p class="etiqueta">Herramienta 2</p>
                    <h2>Consulta de SharePoint</h2>
                    <p>Busca y consulta información en SharePoint de manera práctica y sin complicaciones.</p>
                </article>
            </div>
        </section>
<?php require __DIR__ . '/parciales/pie.php'; ?>
