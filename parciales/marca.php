<?php
/**
 * Qué: logo del SENA usado en la cabecera, el lema y el pie.
 * Propósito: mostrar la misma marca, en blanco o en verde, sin repetir el dibujo.
 * Contexto: sitio del paquete Bot SENA SOFIA y Consulta de SharePoint.
 *
 * @author Cristian Deysdayr Jimenez
 */

$claseMarca = $claseMarca ?? 'marca-icono';
$claseSegura = htmlspecialchars($claseMarca, ENT_QUOTES, 'UTF-8');
$logo = file_get_contents(__DIR__ . '/logo-sena.svg');
$apertura = '<svg class="' . $claseSegura . '" viewBox="0 0 537 528" fill="currentColor" aria-hidden="true">';

echo preg_replace('/<svg\b[^>]*>/', $apertura, $logo, 1);
