
let viajeEditando = null;


async function cargarPagina() {

    const ruta = window.location.hash;

    let pagina = "views/login.php";

    if (ruta === "#registro") {
        pagina = "views/registro.php";
    }

    if (ruta === "#viajes") {
        pagina = "views/viajes.php";
    }

    const detalle = ruta.match(/^#detalle\/([1-9][0-9]*)$/);

    if (detalle) {
        pagina = "views/detalle.php";
    }

    try {

        const respuesta = await fetch(pagina, {
            cache: "no-store"
        });

        if (respuesta.status === 401) {
            window.location.hash = "#login";
            return;
        }

        if (!respuesta.ok) {
            throw new Error("Error de carga");
        }

        const contenido = await respuesta.text();

        if (window.location.hash !== ruta) return;

        document.getElementById("app").innerHTML = contenido;

        configurarFormulario("registroForm", "api/registro.php");
        configurarFormulario("loginForm", "api/login.php");

        configurarCerrarSesion();
        configurarViajes();

        if (detalle) {
            await configurarActividades(detalle[1]);
        }

    } catch (error) {

        document.getElementById("app").textContent =
            "No se ha podido cargar la página.";
    }
}


function mostrarMensaje(texto, correcto) {

    const mensaje = document.getElementById("mensaje");

    if (!mensaje) return;

    mensaje.textContent = texto;

    mensaje.className = correcto
        ? "alert alert-success mt-3"
        : "alert alert-danger mt-3";
}

function limpiarMensaje() {

    const mensaje = document.getElementById("mensaje");

    if (mensaje) {
        mensaje.textContent = "";
        mensaje.className = "";
    }
}

function configurarFormulario(id, url) {

    const formulario = document.getElementById(id);

    if (!formulario) return;

    formulario.addEventListener("submit", async function(evento) {

        evento.preventDefault();

        const datos = new FormData(formulario);
        const boton = formulario.querySelector("button");

        boton.disabled = true;

        try {

            const respuesta = await fetch(url, {
                method: "POST",
                body: datos
            });

            const resultado = await respuesta.json();

            mostrarMensaje(resultado.mensaje, resultado.success);

            if (resultado.success) {

                formulario.reset();

                if (id === "registroForm") {

                    setTimeout(function() {
                        window.location.hash = "#login";
                    }, 1500);
                }

                if (id === "loginForm") {
                    window.location.hash = "#viajes";
                }
            }

        } catch (error) {

            mostrarMensaje("Error de conexión.", false);

        } finally {

            boton.disabled = false;
        }
    });
}

function configurarCerrarSesion() {

    const boton = document.getElementById("cerrarSesion");

    if (!boton) return;

    boton.addEventListener("click", async function() {

        try {

            const respuesta = await fetch("api/logout.php", {
                method: "POST"
            });

            const resultado = await respuesta.json();

            if (respuesta.ok && resultado.success) {
                window.location.hash = "#login";
            } else {
                mostrarMensaje("No se ha podido cerrar la sesión.", false);
            }

        } catch (error) {

            mostrarMensaje("Error de conexión.", false);
        }
    });
}

function configurarViajes() {

    const boton = document.getElementById("crearViaje");

    if (!boton) return;

    viajeEditando = null;

    const panel = document.getElementById("formularioViaje");
    const formulario = document.getElementById("viajeForm");

    boton.addEventListener("click", function() {

        viajeEditando = null;
        formulario.reset();
        limpiarMensaje();

        panel.querySelector("h3").textContent =
            "Crear un nuevo viaje";

        formulario.querySelector('button[type="submit"]')
            .textContent = "Guardar viaje";

        panel.hidden = false;

        document.getElementById("titulo").focus();
    });

    document.getElementById("cancelarViaje")
        .addEventListener("click", function() {

            viajeEditando = null;
            panel.hidden = true;
            formulario.reset();
            limpiarMensaje();
        });

    formulario.addEventListener("submit", async function(evento) {

        evento.preventDefault();

        const datos = new FormData(formulario);

        if (datos.get("fin") < datos.get("inicio")) {

            mostrarMensaje("Revisa las fechas del viaje.", false);
            return;
        }

        if (viajeEditando !== null) {

            datos.append("accion", "editar");
            datos.append("id_viaje", viajeEditando);

        } else {

            datos.append("accion", "crear");
        }

        const guardar = formulario.querySelector(
            'button[type="submit"]'
        );

        guardar.disabled = true;

        try {

            const respuesta = await fetch("api/viajes.php", {
                method: "POST",
                body: datos
            });

            if (respuesta.status === 401) {
                window.location.hash = "#login";
                return;
            }

            const resultado = await respuesta.json();

            mostrarMensaje(resultado.mensaje, resultado.success);

            if (resultado.success) {

                viajeEditando = null;
                formulario.reset();
                panel.hidden = true;

                await listarViajes();
            }

        } catch (error) {

            mostrarMensaje("Error al guardar el viaje.", false);

        } finally {

            guardar.disabled = false;
        }
    });

    listarViajes();
}

async function listarViajes() {

    const lista = document.getElementById("listaViajes");

    if (!lista) return;

    try {

        const respuesta = await fetch("api/viajes.php", {
            cache: "no-store"
        });

        if (respuesta.status === 401) {
            window.location.hash = "#login";
            return;
        }

        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success) {
            throw new Error("Error al consultar viajes");
        }

        lista.innerHTML = "";

        if (resultado.viajes.length === 0) {

            lista.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">✈</div>
                    <h3>Todavía no tienes viajes</h3>
                    <p>Empieza a planificar tu próxima aventura.</p>
                </div>
            `;

            return;
        }

        resultado.viajes.forEach(function(viaje) {

            const tarjeta = document.createElement("div");
            tarjeta.className = "trip-card";

            const icono = document.createElement("div");
            icono.className = "trip-card-icon";
            icono.textContent = "✈";

            const info = document.createElement("div");
            info.className = "trip-card-info";

            const titulo = document.createElement("h3");
            titulo.textContent = viaje.titulo;

            const destino = document.createElement("p");
            destino.textContent = viaje.ciudad + ", " + viaje.pais;

            const fechas = document.createElement("small");

            fechas.textContent =
                formatearFecha(viaje.inicio) + " - " +
                formatearFecha(viaje.fin);

            info.append(titulo, destino, fechas);

            const acciones = document.createElement("div");
            acciones.className = "trip-actions";

            const detalles = document.createElement("button");
            detalles.className = "btn btn-primary";
            detalles.textContent = "Ver detalles";

            detalles.addEventListener("click", function() {
                verDetalles(viaje);
            });

            const editar = document.createElement("button");
            editar.className = "btn btn-outline-primary";
            editar.textContent = "Editar";

            editar.addEventListener("click", function() {
                editarViaje(viaje);
            });

            const eliminar = document.createElement("button");
            eliminar.className = "btn btn-outline-danger";
            eliminar.textContent = "Eliminar";

            eliminar.addEventListener("click", function() {
                eliminarViaje(viaje);
            });

            acciones.append(detalles, editar, eliminar);

            tarjeta.append(icono, info, acciones);

            lista.appendChild(tarjeta);
        });

    } catch (error) {

        lista.textContent = "No se han podido cargar los viajes.";
    }
}

function editarViaje(viaje) {

    viajeEditando = viaje.id_viaje;

    const panel = document.getElementById("formularioViaje");
    const formulario = document.getElementById("viajeForm");

    limpiarMensaje();

    panel.querySelector("h3").textContent = "Editar viaje";

    formulario.querySelector('button[type="submit"]')
        .textContent = "Guardar cambios";

    document.getElementById("titulo").value = viaje.titulo;
    document.getElementById("ciudad").value = viaje.ciudad;
    document.getElementById("pais").value = viaje.pais;
    document.getElementById("inicio").value = viaje.inicio;
    document.getElementById("fin").value = viaje.fin;

    panel.hidden = false;

    panel.scrollIntoView({ behavior: "smooth" });

    document.getElementById("titulo").focus();
}

async function eliminarViaje(viaje) {

    const confirmar = confirm(
        "¿Seguro que quieres eliminar " + viaje.titulo +
        "? También se eliminarán sus actividades."
    );

    if (!confirmar) return;

    const formulario = document.getElementById("viajeForm");

    const datos = new FormData();

    datos.append("accion", "eliminar");
    datos.append("id_viaje", viaje.id_viaje);

    datos.append(
        "csrf",
        formulario.querySelector('[name="csrf"]').value
    );

    try {

        const respuesta = await fetch("api/viajes.php", {
            method: "POST",
            body: datos
        });

        if (respuesta.status === 401) {
            window.location.hash = "#login";
            return;
        }

        const resultado = await respuesta.json();

        mostrarMensaje(resultado.mensaje, resultado.success);

        if (resultado.success) {

            if (viajeEditando === viaje.id_viaje) {

                viajeEditando = null;
                formulario.reset();

                document.getElementById("formularioViaje")
                    .hidden = true;
            }

            await listarViajes();
        }

    } catch (error) {

        mostrarMensaje("No se ha podido eliminar el viaje.", false);
    }
}


function verDetalles(viaje) {

    window.location.hash = "#detalle/" + viaje.id_viaje;
}


function formatearFecha(fecha) {

    return fecha.split("-").reverse().join("/");
}

window.addEventListener("hashchange", cargarPagina);
window.addEventListener("DOMContentLoaded", cargarPagina);
