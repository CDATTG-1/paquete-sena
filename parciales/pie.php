<?php
/**
 * Qué: cierre de página con el pie institucional.
 * Propósito: repetir la franja inferior en todas las vistas.
 * Contexto: sitio del paquete de herramientas SENA.
 *
 * @author Cristian Deysdayr Jimenez
 */
?>
    </main>
    <footer class="pie">
        <div class="contenedor pie-barra">
            <div class="marca-bloque">
                <?php $claseMarca = 'marca-icono marca-icono-pie'; require __DIR__ . '/marca.php'; ?>
                <span class="marca-sep" aria-hidden="true"></span>
                <p class="pie-lema">SENA, más formación, más oportunidades</p>
            </div>
            <div class="pie-simbolos" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M2 9.2 12 3l10 6.2-10 4.6L2 9.2Zm5 3.2V16.2c0 .2 2.1 2.3 5 2.3s5-2.1 5-2.3V12.4l-5 2.3-5-2.3Zm14-1.4V16h-1.6v-4.2L21 11Z"/></svg>
                <span class="pie-linea"></span>
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21s7-4.4 7-11a4 4 0 0 0-7-2 4 4 0 0 0-7 2c0 6.6 7 11 7 11Z"/></svg>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.4/dist/sweetalert2.all.min.js"></script>
    <script src="js/pagina.js"></script>
</body>
</html>
