# Práctica Guiada de PHP: Los Santos Online (GTA VI)

Aplicación web desarrollada en PHP para la gestión de misiones y operaciones ambientada en Grand Theft Auto

## Repositorio de GitHub

- Enlace al repositorio: https://github.com/IvanRub3/Laboratorio-GTA6
- Perfil de GitHub: https://github.com/IvanRub3

## Resumen de la práctica

En esta práctica se ha desarrollado una aplicación web en PHP ejecutada sobre un contenedor Docker. Su objetivo es permitir registrar un personaje, elegir un nivel de dificultad, filtrar las misiones disponibles y calcular tanto las recompensas individuales como el total obtenido.

Para mantener el código ordenado, el proyecto se divide en tres páginas principales en la raíz (`index.php`, `procesar.php` y `resultados.php`) y una carpeta `includes/` con los ficheros auxiliares (`config.php`, `datos.php`, `funciones.php`, `header.php` y `footer.php`). De esta forma se separan las plantillas HTML, los arrays de datos, las constantes de configuración y las funciones de lógica.

## Elementos no realizados

Ninguno. Se han completado todos los pasos de la práctica guiada junto con las cinco mejoras pedidas al final del documento.

## Problemas encontrados y su solución

- **Errores de sintaxis en los fragmentos del enunciado:** En varios ejemplos del guion faltaban signos de asignación (`=`), operadores de comparación (`===`) o puntos de concatenación, además de alguna constante con caracteres mal codificados. Se revisaron todos los archivos línea por línea y se probaron en el servidor local hasta dejarlos funcionando sin fallos.
- **Campos rellenados solo con espacios:** La función `empty()` considera válido un texto compuesto únicamente por espacios en blanco. Para evitar que se enviaran campos vacíos de esta forma, se aplicó `trim()` a todos los datos recibidos por `POST` en `procesar.php` antes de validarlos.
- **Posibles fallos en las redirecciones (`headers already sent`):** Si queda algún espacio o salto de línea detrás de la etiqueta de cierre `?>` en los archivos incluidos, la redirección con `header('Location: ...')` falla. Se solucionó eliminando la etiqueta de cierre `?>` en los ficheros PHP puros de la carpeta `includes/`.
- **Seguridad al mostrar datos introducidos por el usuario:** Para evitar problemas de inyección de código HTML o JavaScript (XSS) al imprimir el nombre o el comentario en pantalla, se aplicó `htmlspecialchars()` en todas las salidas dinámicas.

## Mejoras realizadas

1. **Función para generar estrellas (`generarEstrellas`):** Se trasladó el bucle `for` que mostraba las estrellas de dificultad a una función propia dentro de `includes/funciones.php` y se llamó desde `resultados.php` en cada tarjeta de misión.
2. **Nuevo personaje añadido:** Se incorporó a Lucia Caminos (`'Lucia' => 'Lucia Caminos'`) dentro del array asociativo `$personajes` en `includes/datos.php`, comprobando que aparece automáticamente en el desplegable del formulario.
3. **Función para obtener la misión más cara (`obtenerMisionMasCara`):** Se creó esta función en `includes/funciones.php` para recorrer las misiones filtradas, devolver la que tiene mayor recompensa y mostrarla en el apartado de resumen económico de `resultados.php`.
4. **Campo de comentario en el formulario:** Se añadió un campo de texto `comentario` en `index.php`, se validó como obligatorio en `procesar.php` y se mostró escapado en `resultados.php`.
5. **Ordenación de misiones por recompensa:** Se utilizó `usort()` en `resultados.php` para ordenar las misiones filtradas de mayor a menor recompensa antes de mostrarlas en pantalla.

## Elementos destacables del desarrollo

- Separación clara entre la interfaz visual (`header.php` y `footer.php`), los datos (`datos.php`), la configuración (`config.php`) y la lógica (`funciones.php`).
- Uso adecuado de `require_once` para archivos esenciales de configuración y de `include` para las plantillas HTML reutilizables.
- Codificación segura de parámetros en la URL mediante `http_build_query()` al redirigir desde `procesar.php` hacia `resultados.php`.
- Tipado de parámetros y valores de retorno en las funciones de `includes/funciones.php` para evitar errores de tipos.

## Conclusiones personales

Esta práctica me ha servido para afianzar cómo funciona PHP en el lado del servidor dentro de un entorno Docker y cómo se comunican varias páginas entre sí mediante formularios `POST` y redirecciones `GET`. También me ha ayudado a ver la importancia de dividir el proyecto en plantillas y funciones reutilizables para no repetir código, además de acostumbrarme a validar siempre lo que llega del usuario y escapar lo que se muestra por pantalla.