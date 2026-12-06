# TripNest
Planificador de viajes y actividades. Proyecto 2 – Programación de Aplicaciones en Tecnología Web – UAB.


# ✈️ TripNest

TripNest es una aplicación web que permite organizar viajes y planificar actividades de forma sencilla, visual y personalizada.

## 👩‍💻 Autoras

- Yaëlle Kern
- Daniela García Illana

## 🎓 Información académica

- Universidad Autónoma de Barcelona (UAB)
- Grado en Comunicación Interactiva
- Asignatura: Programación de Aplicaciones en Tecnología Web
- Proyecto 2 – Fase II
- Curso 2026-2027

## 🌍 Aplicación web

https://cala.infinityfree.io/Proyecto2/

## Funcionalidades

- Registro de usuarios.
- Inicio y cierre de sesión.
- Creación, edición y eliminación de viajes.
- Gestión de destinos.
- Creación, edición y eliminación de actividades.
- Consulta de itinerarios personalizados.
- Buscador de viajes.
- Filtros según el estado del viaje.
- Obtención automática de fotografías de destinos.
- Diseño responsive para ordenador, tablet y móvil.

## Tecnologías utilizadas

- HTML5
- CSS3
- Bootstrap
- JavaScript
- PHP
- MySQL
- PDO
- API HTTP con respuestas JSON
- API de Wikipedia y Wikimedia Commons
- InfinityFree
- GitHub

## Arquitectura

La aplicación utiliza una arquitectura de tres capas:

1. Presentación: HTML, CSS, Bootstrap y JavaScript.
2. Lógica de negocio: PHP y API.
3. Persistencia: MySQL mediante PDO y el patrón DAO.

El modelo de navegación es SPA, ya que permite cambiar
entre pantallas sin recargar completamente la página.

La información de los viajes y actividades se renderiza
dinámicamente mediante JavaScript (CSR), combinada con
vistas HTML generadas desde PHP.

## Base de datos

La base de datos está formada por cuatro tablas relacionadas:

- usuarios
- destinos
- viajes
- actividades

El archivo database.sql contiene la estructura necesaria
para reproducir la base de datos.

## Seguridad

- Almacenamiento de contraseñas mediante hash.
- Verificación de contraseñas.
- Autenticación mediante sesiones PHP.
- Autorización según el propietario de cada viaje.
- Consultas SQL parametrizadas.
- Protección contra XSS y CSRF en las operaciones de gestión.
- Validación de formularios.
- Validación de las fechas de viajes y actividades.

## Estructura del proyecto

    Proyecto2/
    ├── api/
    ├── assets/
    │   ├── css/
    │   ├── js/
    │   └── img/
    ├── config/
    ├── models/
    ├── views/
    ├── database.sql
    └── index.php

## Instalación

1. Descargar el código del repositorio.
2. Crear una base de datos MySQL.
3. Importar el archivo database.sql.
4. Configurar las credenciales en config/database.php.
5. Alojar los archivos en un servidor compatible con PHP.
6. Acceder a index.php desde el navegador.

Por motivos de seguridad, el repositorio no incluye
las credenciales reales de conexión a MySQL en su
versión actual.

## Fotografías

Las fotografías de los destinos se obtienen mediante
Wikipedia y Wikimedia Commons.

Cada fotografía está sujeta a la licencia de su archivo
original.

## Objetivo del proyecto

Desarrollar una aplicación web funcional que permita
aplicar los conocimientos adquiridos durante la asignatura,
integrando programación web, bases de datos, seguridad,
usabilidad y despliegue de aplicaciones.
