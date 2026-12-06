
let dashboardViajes = [];
let dashboardSeleccion = null;
let dashboardFiltro = "todos";
let dashboardPeticion = 0;

const cacheFotos = new Map();

/* Normalizar textos */

function dashNormalizar(s) {

    return String(s || "")
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .toLowerCase();
}

/* Buscar fotografías automáticamente */

async function buscarFotoDestino(ciudad, pais) {

    const clave = dashNormalizar(ciudad + "|" + pais);

    if (cacheFotos.has(clave)) {
        return cacheFotos.get(clave);
    }

    const peticion = (async function() {

        for (const idioma of ["es", "en"]) {

            try {

                const parametros = new URLSearchParams({
                    action: "query",
                    generator: "search",
                    gsrsearch: ciudad + " " + pais,
                    gsrlimit: "5",
                    gsrnamespace: "0",
                    prop: "pageimages|info",
                    piprop: "thumbnail|name",
                    pilicense: "free",
                    pithumbsize: "800",
                    inprop: "url",
                    format: "json",
                    origin: "*"
                });

                const respuesta = await fetch(
                    "https://" + idioma +
                    ".wikipedia.org/w/api.php?" +
                    parametros
                );

                if (!respuesta.ok) continue;

                const datos = await respuesta.json();

                const paginas = Object.values(
                    datos.query?.pages || {}
                ).sort((a, b) => a.index - b.index);

                const pagina = paginas.find(p =>
                    p.thumbnail &&
                    dashNormalizar(p.title).includes(
                        dashNormalizar(ciudad)
                    )
                );

                if (pagina) {

                    return {
                        imagen: pagina.thumbnail.source,
                        archivo: pagina.pageimage
                    };
                }

            } catch (error) {

                console.log("Error al buscar fotografia.");
            }
        }

        return null;

    })();

    cacheFotos.set(clave, peticion);

    const resultado = await peticion;

    if (!resultado) {
        cacheFotos.delete(clave);
    }

    return resultado;
}

/* Mostrar fotografías */

function dashFoto(viaje, clase) {

    const caja = document.createElement("div");
    caja.className = clase;

    const texto = document.createElement("span");

    texto.className = "foto-placeholder";
    texto.textContent = "Buscando fotografía...";

    caja.append(texto);

    buscarFotoDestino(viaje.ciudad, viaje.pais)
        .then(resultado => {

            if (!resultado) {

                texto.textContent = viaje.ciudad;
                return;
            }

            const img = document.createElement("img");

            img.alt = "Vista de " + viaje.ciudad;
            img.loading = "lazy";

            img.onload = function() {
                texto.remove();
            };

            img.onerror = function() {
                img.remove();
                texto.textContent = viaje.ciudad;
            };

            img.src = resultado.imagen;

            caja.prepend(img);

            if (resultado.archivo) {

                const credito = document.createElement("span");

                credito.className = "foto-credito";
                credito.textContent = "Wikimedia Commons";

                credito.title =
                    "Archivo: " + resultado.archivo;

                caja.append(credito);
            }
        });

    return caja;
}

/* Crear elementos de texto */

function dashTexto(tag, texto, clase) {

    const el = document.createElement(tag);

    el.textContent = texto;

    if (clase) {
        el.className = clase;
    }

    return el;
}

/* Crear botones */

function dashBoton(texto, clase, accion) {

    const b = dashTexto("button", texto, clase);

    b.type = "button";
    b.addEventListener("click", accion);

    return b;
}

/* Estado del viaje */

function dashEstado(v) {

    const d = new Date();

    const hoy =
        d.getFullYear() + "-" +
        String(d.getMonth() + 1).padStart(2, "0") + "-" +
        String(d.getDate()).padStart(2, "0");

    return v.inicio > hoy
        ? "proximos"
        : v.fin < hoy
            ? "pasados"
            : "curso";
}

/* Mostrar las tarjetas de viajes */

function dashRender() {

    const lista = document.getElementById("listaViajes");

    if (!lista) return;

    const buscar = dashNormalizar(
        document.getElementById("buscarViaje").value
    );

    const visibles = dashboardViajes.filter(v =>

        (dashboardFiltro === "todos" ||
         dashEstado(v) === dashboardFiltro)

        && dashNormalizar(
            v.titulo + " " + v.ciudad + " " + v.pais
        ).includes(buscar)
    );

    lista.replaceChildren();

    if (!visibles.length) {

        lista.append(
            dashTexto(
                "p",
                dashboardViajes.length
                    ? "No hay viajes que coincidan."
                    : "Todavía no tienes viajes. Crea tu primera escapada.",
                "dash-empty"
            )
        );
    }

    visibles.forEach(v => {

        const card = document.createElement("article");
        card.className = "destination-card";

        if (
            String(v.id_viaje) ===
            String(dashboardSeleccion)
        ) {
            card.classList.add("selected");
        }

        const abrir = document.createElement("button");

        abrir.type = "button";
        abrir.className = "destination-open";

        abrir.setAttribute(
            "aria-label",
            "Ver detalles de " + v.titulo
        );

        const foto = dashFoto(v, "destination-photo");

        foto.append(

            dashTexto(
                "span",
                dashEstado(v) === "proximos"
                    ? "Próximo viaje"
                    : dashEstado(v) === "curso"
                        ? "En curso"
                        : "Finalizado",
                "destination-badge"
            )
        );

        abrir.append(

            foto,

            dashTexto("h3", v.titulo),

            dashTexto("p", v.ciudad + ", " + v.pais),

            dashTexto(
                "small",
                formatearFecha(v.inicio) + " – " +
                formatearFecha(v.fin)
            )
        );

        abrir.onclick = () => verDetalles(v);

        const acciones = document.createElement("div");

        acciones.className = "destination-actions";

        acciones.append(

            dashBoton(
                "Editar",
                "dash-link",
                () => editarViaje(v)
            ),

            dashBoton(
                "Eliminar",
                "dash-link danger",
                () => eliminarViaje(v)
            ),

            dashBoton(
                "Ver detalles →",
                "dash-link detail-link",
                () => verDetalles(v)
            )
        );

        card.append(abrir, acciones);

        lista.append(card);
    });
}

/* Consultar los viajes guardados */

listarViajes = async function() {

    const lista = document.getElementById("listaViajes");

    if (!lista) return;

    try {

        const r = await fetch("api/viajes.php", {
            cache: "no-store"
        });

        if (!lista.isConnected) return;

        if (r.status === 401) {
            location.hash = "#login";
            return;
        }

        const data = await r.json();

        if (!r.ok || !data.success) {
            throw Error();
        }

        dashboardViajes = data.viajes;

        dashRender();

        const v = dashboardViajes.find(v =>
            String(v.id_viaje) ===
            String(dashboardSeleccion)
        ) || dashboardViajes[0];

        if (v) {

            await verDetalles(v, false);

        } else {

            dashboardSeleccion = null;
            dashboardPeticion++;

            document.getElementById("panelDestino")
                .textContent =
                    "Crea un viaje para empezar a planificar.";
        }

    } catch (e) {

        if (lista.isConnected) {

            lista.textContent =
                "No se han podido cargar los viajes.";
        }
    }
};

/* Mostrar el itinerario en el panel derecho */

verDetalles = async function(v, desplazar = true) {

    const panel = document.getElementById("panelDestino");

    if (!panel) {

        location.hash = "#detalle/" + v.id_viaje;
        return;
    }

    dashboardSeleccion = v.id_viaje;

    dashRender();

    const peticion = ++dashboardPeticion;

    panel.textContent = "Cargando itinerario…";

    try {

        const r = await fetch("views/detalle.php", {
            cache: "no-store"
        });

        if (!panel.isConnected ||
            peticion !== dashboardPeticion) return;

        if (r.status === 401) {
            location.hash = "#login";
            return;
        }

        if (!r.ok) throw Error();

        const html = await r.text();

        if (!panel.isConnected ||
            peticion !== dashboardPeticion) return;

        const doc = new DOMParser()
            .parseFromString(html, "text/html");

        const contenido = doc.querySelector(".trip-content");

        if (!contenido) throw Error();

        contenido.querySelector(".volver-viajes")?.remove();

        contenido.querySelector("#mensaje")?.remove();

        const cabecera = contenido.querySelector(".trip-welcome");

        cabecera.prepend(
            dashFoto(v, "detail-photo")
        );

        panel.replaceChildren(contenido);

        await configurarActividades(v.id_viaje);

        if (
            desplazar &&
            panel.isConnected &&
            peticion === dashboardPeticion &&
            window.innerWidth < 900
        ) {

            panel.scrollIntoView({
                behavior: "smooth",
                block: "start"
            });
        }

    } catch (e) {

        if (
            panel.isConnected &&
            peticion === dashboardPeticion
        ) {

            panel.textContent =
                "No se ha podido cargar el itinerario.";
        }
    }
};

/* Configuración del buscador y filtros */

const configurarViajesOriginal = configurarViajes;

configurarViajes = function() {

    if (!document.getElementById("buscarViaje")) return;

    dashboardViajes = [];
    dashboardSeleccion = null;
    dashboardFiltro = "todos";
    dashboardPeticion++;

    document.getElementById("buscarViaje")
        .addEventListener("input", dashRender);

    document.querySelectorAll("[data-filter]")
        .forEach(b => b.addEventListener("click", () => {

            dashboardFiltro = b.dataset.filter;

            document.querySelectorAll("[data-filter]")
                .forEach(x => {

                    x.classList.toggle("active", x === b);

                    x.setAttribute(
                        "aria-pressed",
                        String(x === b)
                    );
                });

            dashRender();
        }));

    configurarViajesOriginal();
};


/* Mejora de fotografías de destinos */

const fotosPreferidas = {

    "new york": "NYC Manhattan Skyline.JPG",
    "nueva york": "NYC Manhattan Skyline.JPG",
    "munich": "Neues Rathaus und Marienplatz München.jpg",
    "munchen": "Neues Rathaus und Marienplatz München.jpg",
    "andorra la vella": "Andorra la Vella view2.jpg",
    "andorra la vieja": "Andorra la Vella view2.jpg"

};

const buscarFotoOriginal = buscarFotoDestino;

buscarFotoDestino = async function(ciudad, pais) {

    const nombre = dashNormalizar(ciudad).trim();
    const archivo = fotosPreferidas[nombre];

    if (archivo) {

        try {

            const parametros = new URLSearchParams({
                action: "query",
                titles: "File:" + archivo,
                prop: "imageinfo",
                iiprop: "url",
                iiurlwidth: "960",
                format: "json",
                origin: "*"
            });

            const respuesta = await fetch(
                "https://commons.wikimedia.org/w/api.php?" +
                parametros
            );

            const datos = await respuesta.json();

            const paginas = Object.values(
                datos.query?.pages || {}
            );

            const imagen = paginas[0]?.imageinfo?.[0];

            if (imagen) {

                return {
                    imagen: imagen.thumburl || imagen.url,
                    archivo: archivo
                };
            }

        } catch (error) {

            console.log("Buscando fotografia alternativa.");
        }
    }

    const equivalencias = {
        "new york": "Nueva York",
        "london": "Londres",
        "rome": "Roma",
        "lisbon": "Lisboa",
        "munich": "Múnich"
    };

    return buscarFotoOriginal(
        equivalencias[nombre] || ciudad,
        pais
    );
};
