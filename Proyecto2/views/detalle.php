
<?php

session_start();

header('Cache-Control: no-store');

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(401);
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

?>

<nav class="trip-navbar">

    <a class="trip-brand" href="#viajes">
        TripNest ✈
    </a>

    <div class="trip-nav-links">

        <a href="#viajes">Mis viajes</a>

        <button id="cerrarSesion"
                class="btn btn-outline-primary">
            Cerrar sesión
        </button>

    </div>

</nav>

<div class="container trip-content">

    <a href="#viajes" class="volver-viajes">
        ← Volver a mis viajes
    </a>

    <div class="trip-welcome">

        <h1 id="detalleTitulo">Mi viaje</h1>
        <p id="detalleDestino"></p>
        <p id="detalleFechas"></p>

    </div>

    <div class="trip-heading">

        <div>
            <h2>Mi itinerario</h2>
            <p>Organiza las actividades de tu viaje.</p>
        </div>

        <button id="crearActividad"
                class="btn btn-primary" disabled>
            + Añadir actividad
        </button>

    </div>

    <div id="formularioActividad"
         class="trip-form" hidden>

        <h3>Añadir actividad</h3>

        <form id="actividadForm">

            <input type="hidden" name="csrf"
                   value="<?php echo $_SESSION['csrf']; ?>">

            <div class="mb-3">

                <label for="actividadNombre" class="form-label">
                    Nombre de la actividad
                </label>

                <input type="text"
                       id="actividadNombre"
                       name="nombre"
                       class="form-control"
                       placeholder="Paseo por Central Park"
                       maxlength="150"
                       required>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label for="actividadFecha" class="form-label">
                        Fecha
                    </label>

                    <input type="date"
                           id="actividadFecha"
                           name="fecha"
                           class="form-control"
                           required>

                </div>

                <div class="col-md-6 mb-3">

                    <label for="actividadHora" class="form-label">
                        Hora
                    </label>

                    <input type="time"
                           id="actividadHora"
                           name="hora"
                           class="form-control">

                </div>

            </div>

            <div class="mb-3">

                <label for="actividadLugar" class="form-label">
                    Lugar
                </label>

                <input type="text"
                       id="actividadLugar"
                       name="lugar"
                       class="form-control"
                       maxlength="150"
                       placeholder="Manhattan">

            </div>

            <div class="mb-3">

                <label for="actividadNotas" class="form-label">
                    Notas o descripción
                </label>

                <textarea id="actividadNotas"
                          name="notas"
                          class="form-control"
                          rows="3"
                          maxlength="2000"
                          placeholder="Información importante..."></textarea>

            </div>

            <div class="d-flex justify-content-end gap-2">

                <button type="button"
                        id="cancelarActividad"
                        class="btn btn-outline-secondary">
                    Cancelar
                </button>

                <button type="submit"
                        class="btn btn-primary">
                    Guardar actividad
                </button>

            </div>

        </form>

    </div>

    <div id="mensaje" role="status"></div>

    <div id="listaActividades"></div>

</div>
