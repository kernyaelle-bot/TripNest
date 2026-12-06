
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

<header class="dash-nav">

    <a class="dash-logo" href="#viajes">
        ✈ TRIPNEST
    </a>

    <label class="dash-search">
        <span aria-hidden="true">⌕</span>
        <input id="buscarViaje"
               type="search"
               placeholder="Busca tu próximo destino"
               aria-label="Buscar viajes">
    </label>

    <div class="dash-account">

        <span>
            <?php echo htmlspecialchars(
                $_SESSION['nombre'],
                ENT_QUOTES,
                'UTF-8'
            ); ?>
        </span>

        <button id="cerrarSesion"
                class="btn btn-outline-primary">
            Salir
        </button>

    </div>

</header>

<div class="dash-layout">

    <section class="dash-left" aria-label="Mis viajes">

        <div class="dash-heading">

            <div>
                <h1>Mis destinos</h1>
                <p>Todos tus viajes, en un solo lugar.</p>
            </div>

            <button id="crearViaje" class="btn btn-primary">
                + Crear viaje
            </button>

        </div>

        <div class="dash-filters" aria-label="Filtrar viajes">

            <button type="button"
                    class="active"
                    data-filter="todos"
                    aria-pressed="true">
                Todos
            </button>

            <button type="button"
                    data-filter="proximos"
                    aria-pressed="false">
                Próximos
            </button>

            <button type="button"
                    data-filter="curso"
                    aria-pressed="false">
                En curso
            </button>

            <button type="button"
                    data-filter="pasados"
                    aria-pressed="false">
                Pasados
            </button>

        </div>

        <div id="formularioViaje" class="trip-form" hidden>

            <h3>Crear un nuevo viaje</h3>

            <form id="viajeForm" method="post">

                <input type="hidden"
                       name="csrf"
                       value="<?php echo $_SESSION['csrf']; ?>">

                <div class="mb-3">

                    <label class="form-label" for="titulo">
                        Nombre del viaje
                    </label>

                    <input class="form-control"
                           id="titulo"
                           name="titulo"
                           maxlength="150"
                           required>

                </div>

                <div class="row">

                    <div class="col-sm-6 mb-3">

                        <label class="form-label" for="ciudad">
                            Ciudad
                        </label>

                        <input class="form-control"
                               id="ciudad"
                               name="ciudad"
                               maxlength="100"
                               required>

                    </div>

                    <div class="col-sm-6 mb-3">

                        <label class="form-label" for="pais">
                            País
                        </label>

                        <input class="form-control"
                               id="pais"
                               name="pais"
                               maxlength="100"
                               required>

                    </div>

                    <div class="col-sm-6 mb-3">

                        <label class="form-label" for="inicio">
                            Fecha de inicio
                        </label>

                        <input class="form-control"
                               type="date"
                               id="inicio"
                               name="inicio"
                               required>

                    </div>

                    <div class="col-sm-6 mb-3">

                        <label class="form-label" for="fin">
                            Fecha de fin
                        </label>

                        <input class="form-control"
                               type="date"
                               id="fin"
                               name="fin"
                               required>

                    </div>

                </div>

                <div class="d-flex justify-content-end gap-2 flex-wrap">

                    <button type="button"
                            id="cancelarViaje"
                            class="btn btn-outline-secondary">
                        Cancelar
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        Guardar viaje
                    </button>

                </div>

            </form>

        </div>

        <div id="mensaje"
             role="status"
             aria-live="polite">
        </div>

        <div id="listaViajes" class="destination-grid"></div>

    </section>

    <section id="panelDestino"
             class="dash-right"
             aria-label="Detalle del destino">

        <div class="dash-placeholder">
            Selecciona un viaje para ver su itinerario.
        </div>

    </section>

</div>
