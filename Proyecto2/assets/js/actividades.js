
let actividadEditando = null;
let viajeActual = null;

async function configurarActividades(idViaje) {

    actividadEditando = null;
    viajeActual = null;

    const panel = document.getElementById("formularioActividad");
    const formulario = document.getElementById("actividadForm");

    document.getElementById("crearActividad")
        .addEventListener("click", function() {

            actividadEditando = null;
            formulario.reset();
            limpiarMensaje();

            panel.querySelector("h3").textContent =
                "Añadir actividad";

            formulario.querySelector('button[type="submit"]')
                .textContent = "Guardar actividad";

            document.getElementById("actividadFecha").value =
                viajeActual.inicio;

            panel.hidden = false;

            document.getElementById("actividadNombre").focus();
        });

    document.getElementById("cancelarActividad")
        .addEventListener("click", function() {

            actividadEditando = null;
            formulario.reset();
            panel.hidden = true;
            limpiarMensaje();
        });

    formulario.addEventListener("submit", async function(evento) {

        evento.preventDefault();

        const datos = new FormData(formulario);

        datos.append("id_viaje", idViaje);

        if (actividadEditando !== null) {

            datos.append("accion", "editar");
            datos.append("id_actividad", actividadEditando);

        } else {

            datos.append("accion", "crear");
        }

        const boton = formulario.querySelector(
            'button[type="submit"]'
        );

        boton.disabled = true;

        try {

            const respuesta = await fetch("api/actividades.php", {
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

                actividadEditando = null;
                formulario.reset();
                panel.hidden = true;

                await listarActividades(idViaje);
            }

        } catch (error) {

            mostrarMensaje(
                "No se ha podido guardar la actividad.", false
            );

        } finally {

            boton.disabled = false;
        }
    });

    await listarActividades(idViaje);
}

async function listarActividades(idViaje) {

    const lista = document.getElementById("listaActividades");

    if (!lista) return;

    try {

        const respuesta = await fetch(
            "api/actividades.php?id_viaje=" +
            encodeURIComponent(idViaje),
            { cache: "no-store" }
        );

        if (respuesta.status === 401) {
            window.location.hash = "#login";
            return;
        }

        const resultado = await respuesta.json();

        if (!lista.isConnected) return;

        if (!respuesta.ok || !resultado.success) {

            lista.textContent = resultado.mensaje;
            return;
        }

        viajeActual = resultado.viaje;

        document.getElementById("detalleTitulo").textContent =
            viajeActual.titulo;

        document.getElementById("detalleDestino").textContent =
            viajeActual.ciudad + ", " + viajeActual.pais;

        document.getElementById("detalleFechas").textContent =
            formatearFecha(viajeActual.inicio) + " - " +
            formatearFecha(viajeActual.fin);

        document.getElementById("actividadFecha").min =
            viajeActual.inicio;

        document.getElementById("actividadFecha").max =
            viajeActual.fin;

        document.getElementById("crearActividad").disabled = false;

        lista.innerHTML = "";

        if (resultado.actividades.length === 0) {

            lista.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">☷</div>
                    <h3>Todavía no tienes actividades</h3>
                    <p>Empieza a organizar tu itinerario.</p>
                </div>
            `;

            return;
        }

        resultado.actividades.forEach(function(actividad) {

            const tarjeta = document.createElement("div");
            tarjeta.className = "trip-card";

            const fecha = document.createElement("div");
            fecha.className = "activity-date";

            const partes = actividad.fecha.split("-");

            const meses = [
                "ENE", "FEB", "MAR", "ABR",
                "MAY", "JUN", "JUL", "AGO",
                "SEP", "OCT", "NOV", "DIC"
            ];

            const dia = document.createElement("strong");
            dia.textContent = partes[2];

            const mes = document.createElement("small");
            mes.textContent = meses[Number(partes[1]) - 1];

            fecha.append(dia, mes);

            const info = document.createElement("div");
            info.className = "trip-card-info";

            const nombre = document.createElement("h3");
            nombre.textContent = actividad.nombre;

            const lugar = document.createElement("p");

            lugar.textContent = [
                actividad.hora
                    ? actividad.hora.substring(0, 5)
                    : "Sin hora",
                actividad.lugar
            ].filter(Boolean).join(" · ");

            const notas = document.createElement("small");
            notas.className = "activity-notes";
            notas.textContent = actividad.notas || "";

            info.append(nombre, lugar, notas);

            const acciones = document.createElement("div");
            acciones.className = "trip-actions";

            const editar = document.createElement("button");
            editar.className = "btn btn-outline-primary";
            editar.textContent = "Editar";

            editar.addEventListener("click", function() {
                editarActividad(actividad);
            });

            const eliminar = document.createElement("button");
            eliminar.className = "btn btn-outline-danger";
            eliminar.textContent = "Eliminar";

            eliminar.addEventListener("click", function() {
                eliminarActividad(actividad, idViaje);
            });

            acciones.append(editar, eliminar);
            tarjeta.append(fecha, info, acciones);
            lista.appendChild(tarjeta);
        });

    } catch (error) {

        lista.textContent =
            "No se han podido cargar las actividades.";
    }
}

function editarActividad(actividad) {

    actividadEditando = actividad.id_actividad;

    const panel = document.getElementById("formularioActividad");
    const formulario = document.getElementById("actividadForm");

    limpiarMensaje();

    panel.querySelector("h3").textContent = "Editar actividad";

    formulario.querySelector('button[type="submit"]')
        .textContent = "Guardar cambios";

    document.getElementById("actividadNombre").value =
        actividad.nombre;

    document.getElementById("actividadFecha").value =
        actividad.fecha;

    document.getElementById("actividadHora").value =
        actividad.hora ? actividad.hora.substring(0, 5) : "";

    document.getElementById("actividadLugar").value =
        actividad.lugar || "";

    document.getElementById("actividadNotas").value =
        actividad.notas || "";

    panel.hidden = false;

    panel.scrollIntoView({ behavior: "smooth" });

    document.getElementById("actividadNombre").focus();
}

async function eliminarActividad(actividad, idViaje) {

    if (!confirm(
        "¿Seguro que quieres eliminar " + actividad.nombre + "?"
    )) return;

    const formulario = document.getElementById("actividadForm");
    const datos = new FormData();

    datos.append("accion", "eliminar");
    datos.append("id_viaje", idViaje);
    datos.append("id_actividad", actividad.id_actividad);

    datos.append(
        "csrf",
        formulario.querySelector('[name="csrf"]').value
    );

    try {

        const respuesta = await fetch("api/actividades.php", {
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

            if (actividadEditando === actividad.id_actividad) {

                actividadEditando = null;
                formulario.reset();

                document.getElementById("formularioActividad")
                    .hidden = true;
            }

            await listarActividades(idViaje);
        }

    } catch (error) {

        mostrarMensaje(
            "No se ha podido eliminar la actividad.", false
        );
    }
}
