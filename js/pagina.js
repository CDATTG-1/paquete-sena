/**
 * Qué: menú, elección de herramienta y avisos de descarga.
 * Propósito: mostrar la descarga solo de la herramienta pulsada y confirmar con SweetAlert2 11.22.4.
 * Contexto: Bot SENA SOFIA y Consulta de SharePoint, cada una con Windows y Linux.
 *
 * @author Cristian Deysdayr Jimenez
 */

const COLOR_BOTON = "#1a9a45";

/**
 * Muestra u oculta la navegación cuando no cabe en la barra.
 */
function prepararMenu() {
    const boton = document.querySelector(".menu-boton");
    const nav = document.querySelector(".nav-principal");

    if (!boton || !nav) {
        return;
    }

    boton.addEventListener("click", function () {
        const abierto = nav.classList.toggle("abierto");
        boton.setAttribute("aria-expanded", abierto ? "true" : "false");
    });
}

/**
 * La franja de descarga permanece oculta hasta pulsar una tarjeta.
 */
function prepararHerramientas() {
    const tarjetas = document.querySelectorAll("[data-herramienta]");
    const paneles = document.querySelectorAll("[data-panel-descarga]");

    if (!tarjetas.length || !paneles.length) {
        return;
    }

    tarjetas.forEach(function (tarjeta) {
        tarjeta.tabIndex = 0;
        tarjeta.setAttribute("role", "button");
        tarjeta.setAttribute("aria-pressed", "false");

        tarjeta.addEventListener("click", function () {
            elegirHerramienta(tarjeta, tarjetas, paneles);
        });

        tarjeta.addEventListener("keydown", function (evento) {
            if (evento.key === "Enter" || evento.key === " ") {
                evento.preventDefault();
                elegirHerramienta(tarjeta, tarjetas, paneles);
            }
        });
    });
}

/**
 * Deja visible solo el panel de la herramienta elegida.
 *
 * @param {HTMLElement} tarjeta
 * @param {NodeListOf<HTMLElement>} tarjetas
 * @param {NodeListOf<HTMLElement>} paneles
 */
function elegirHerramienta(tarjeta, tarjetas, paneles) {
    const nombre = tarjeta.getAttribute("data-herramienta");
    const panel = document.querySelector("#descarga-" + nombre);

    if (!panel) {
        return;
    }

    paneles.forEach(function (otro) {
        otro.hidden = otro !== panel;
    });

    tarjetas.forEach(function (otra) {
        otra.setAttribute("aria-pressed", otra === tarjeta ? "true" : "false");
    });

    const reducido = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    panel.scrollIntoView({ behavior: reducido ? "auto" : "smooth", block: "nearest" });
}

/**
 * Pide confirmación antes de guardar el archivo.
 */
function prepararDescargas() {
    const enlaces = document.querySelectorAll("a[data-paquete]");

    enlaces.forEach(function (enlace) {
        enlace.addEventListener("click", function (evento) {
            evento.preventDefault();

            if (enlace.hasAttribute("data-pendiente")) {
                avisarDescarga(
                    "Archivo no publicado",
                    "La versión Linux del Bot SENA SOFIA todavía no está cargada. Las otras tres descargas sí están disponibles.",
                    "info"
                );
                return;
            }

            confirmarDescarga(enlace);
        });
    });
}

/**
 * Avisa si la persona confirma la descarga o la cancela.
 *
 * @param {HTMLAnchorElement} enlace
 */
function confirmarDescarga(enlace) {
    const seccion = enlace.closest("section");
    const titulo = seccion ? seccion.querySelector("h2") : null;
    const version = enlace.querySelector("strong");
    const herramienta = titulo ? titulo.textContent.replace(/\s+/g, " ").trim() : "la herramienta";
    const nombreVersion = version ? version.textContent.trim() : "el archivo";

    if (typeof Swal === "undefined") {
        window.location.href = enlace.href;
        return;
    }

    Swal.fire({
        title: nombreVersion,
        text: "Vas a descargar " + herramienta + ".",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Descargar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: COLOR_BOTON,
        cancelButtonColor: "#64748b",
        reverseButtons: true,
    }).then(function (resultado) {
        if (!resultado.isConfirmed) {
            avisarDescarga("Descarga cancelada", "No se guardó el archivo.", "info");
            return;
        }

        iniciarDescarga(enlace, nombreVersion);
    });
}

/**
 * Guarda el archivo si está publicado y muestra el resultado.
 *
 * @param {HTMLAnchorElement} enlace
 * @param {string} nombreVersion
 */
function iniciarDescarga(enlace, nombreVersion) {
    if (/^https?:/i.test(enlace.href)) {
        const temporal = document.createElement("a");
        temporal.href = enlace.href;
        temporal.target = "_blank";
        temporal.rel = "noopener";
        document.body.appendChild(temporal);
        temporal.click();
        temporal.remove();
        avisarDescarga(
            "Descarga exitosa",
            nombreVersion + " se está guardando en tu equipo.",
            "success"
        );
        return;
    }

    fetch(enlace.href, { method: "HEAD" })
        .then(function (respuesta) {
            if (!respuesta.ok && respuesta.status !== 405) {
                avisarDescarga(
                    "No se pudo descargar",
                    "El archivo todavía no está publicado.",
                    "error"
                );
                return;
            }

            const temporal = document.createElement("a");
            temporal.href = enlace.href;
            temporal.setAttribute("download", "");
            document.body.appendChild(temporal);
            temporal.click();
            temporal.remove();
            avisarDescarga(
                "Descarga exitosa",
                nombreVersion + " se está guardando en tu equipo.",
                "success"
            );
        })
        .catch(function () {
            window.location.href = enlace.href;
        });
}

/**
 * Muestra el aviso de SweetAlert2.
 *
 * @param {string} titulo
 * @param {string} texto
 * @param {string} icono
 */
function avisarDescarga(titulo, texto, icono) {
    Swal.fire({
        title: titulo,
        text: texto,
        icon: icono,
        confirmButtonText: "Entendido",
        confirmButtonColor: COLOR_BOTON,
    });
}

prepararMenu();
prepararHerramientas();
prepararDescargas();
