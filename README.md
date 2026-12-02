# MENTE SANA

## ESTA PÁGINA ES UN SISTEMA WEB PARA EL BIENESTAR EMOCIONAL Y REGISTRO DE EMOCIONES

### HECHA POR: MELISSA YARETZI CRUZ ESPINOZA

*BIENESTAR EMOCIONAL Y REGISTRO ANÓNIMO DE EMOCIONES* [link de la pagina](http://localhost/phpmyadmin/index.php?route=/import)

![Mente Sana](https://media.istockphoto.com/id/1257969545/vector/mental-health-concept-man-with-healthy-mind.jpg?s=612x612&w=0&k=20&c=dKNfWYoy4ONydwx-LGQTJX-VrDhv3l6t3wg7dOA0Rio=)

### Funcionalidades principales:

- Información clara sobre salud mental (bienestar emocional, autoestima y manejo del estrés)
- Registro anónimo de emociones e intensidad (del 1 al 5) con protección por token
- Visualización dinámica de consejos de autocuidado y recursos de ayuda desde la base de datos

### Flujo de uso del sistema:

1. Seleccionar una emoción y su nivel de intensidad (del 1 al 5) en **Mi registro de emociones**.
2. Enviar el formulario para validar el token de sesión y guardar el registro en la base de datos.
3. Consultar los consejos y recursos de apoyo cargados dinámicamente en la página.

> Esta aplicación web fue diseñada para promover el bienestar emocional y registrar estados de ánimo de forma sencilla y anónima utilizando PHP (PDO), MySQL, HTML5 y CSS3.

## Estructura del proyecto y comandos Git

- `index.php` — Vista principal que genera el token de sesión, muestra el formulario y carga consejos y recursos desde MySQL.
- `guardar.php` — Valida el token CSRF, la emoción y la intensidad, e inserta el registro en la tabla `emociones`.
- `conexion.php` — Establece la conexión segura a la base de datos `mente_sana` mediante PDO.
- `estilo.css` — Hoja de estilos principal con diseño adaptable para escritorio y dispositivos móviles.
- `base_datos.sql` — Script SQL para crear la base de datos `mente_sana`, sus tablas y los datos iniciales.

## Consulta dentro de index.php

```bash
SELECT titulo, descripcion, categoria FROM consejos ORDER BY id_consejo;
SELECT nombre, descripcion, contacto FROM recursos ORDER BY id_recurso;
```
