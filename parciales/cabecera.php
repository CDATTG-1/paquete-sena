<?php
/**
 * Qué: documento, marca y navegación compartidos.
 * Propósito: que Inicio, Información y Ayuda se vean como el mismo sitio.
 * Contexto: paquete de herramientas para Windows y Linux.
 *
 * @author Cristian Deysdayr Jimenez
 */

$paginaActual = $paginaActual ?? 'inicio';
$titulo = $titulo ?? 'Herramientas SENA';

$enlaces = [
    'inicio' => ['href' => 'index.php', 'texto' => 'Inicio'],
    'informacion' => ['href' => 'informacion.php', 'texto' => 'Información'],
    'ayuda' => ['href' => 'ayuda.php', 'texto' => 'Ayuda'],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="description" content="Paquete de herramientas SENA: Bot SENA SOFIA y Consulta de SharePoint para Windows y Linux.">
    <link rel="icon" href="favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <header class="cabecera">
        <div class="contenedor barra">
            <div class="marca-bloque">
                <a class="marca" href="index.php" aria-label="SENA">
                    <?php $claseMarca = 'marca-icono'; require __DIR__ . '/marca.php'; ?>
                </a>
                <span class="marca-sep" aria-hidden="true"></span>
                <p class="marca-sitio">Herramientas SENA</p>
            </div>
            <button class="menu-boton" type="button" aria-expanded="false" aria-controls="navegacion">
                Menú
            </button>
            <nav class="nav-principal" id="navegacion" aria-label="Principal">
                <?php foreach ($enlaces as $clave => $enlace) : ?>
                    <a
                        class="nav-enlace<?php echo $paginaActual === $clave ? ' activo' : ''; ?>"
                        href="<?php echo $enlace['href']; ?>"
                        <?php echo $paginaActual === $clave ? 'aria-current="page"' : ''; ?>
                    >
                        <?php if ($clave === 'inicio') : ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M4 10.5 12 4l8 6.5V20a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1v-9.5Z"/></svg>
                        <?php elseif ($clave === 'informacion') : ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" stroke-width="2"/><path d="M12 11v6M12 7.5h.01" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                        <?php else : ?>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8" fill="none" stroke="currentColor" stroke-width="2"/><path d="M9.5 9.2a2.5 2.5 0 1 1 3.4 2.3c-.7.3-1.4.9-1.4 1.8V14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M12 17h.01" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
                        <?php endif; ?>
                        <?php echo $enlace['texto']; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>
    <main id="contenido">
