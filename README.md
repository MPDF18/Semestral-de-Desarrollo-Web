# CoSpace

Equipo 01 · Desarrollo Web · Hito #2 (Integración Frontend HTML/CSS con Backend PHP)

## Integrantes y roles del hito

> **Pendiente del equipo (Hito #2):** el Hito #2 exige 4 integrantes y roles rotados. Completar aquí el cuarto integrante y el rol de cada persona en este hito.

| Integrante | Usuario GitHub | Rol |
|------------|----------------|-----|
| Moisés Perez | MPDF18 | Líder de proyecto y repositorio; Desarrollo (formularios) |
| Boris Guerra | borisguerra507martinez | Diseño y experiencia de usuario (wireframes, guía de estilo y CSS) |
| Walter Aparicio | Waparicio24 | Calidad, seguridad y documentación (README, usabilidad y validación) |

## Descripción

CoSpace es un sistema web para un coworking pequeño que permite reservar puestos flexibles, oficinas privadas, salas de reuniones y la terraza, evitando reservas duplicadas y controlando las horas usadas por cada miembro.

## Cómo ejecutar el proyecto

**Versión de PHP:** 8.x (probado con PHP 8.3). No se usa base de datos, frameworks ni Composer.

**Opción A: servidor embebido de PHP (recomendada)**

1. Abrir una terminal en la carpeta del proyecto (`Semestral-de-Desarrollo-Web`).
2. Ejecutar `php -S localhost:8000`.
3. Abrir `http://localhost:8000/index.php` en el navegador.

**Opción B: XAMPP**

1. Copiar la carpeta en `C:\xampp\htdocs`.
2. Encender Apache en el panel de XAMPP.
3. Abrir `http://localhost/Semestral-de-Desarrollo-Web/index.php`.

**Usuarios de demostración** (las contraseñas solo existen como hash en `config/datos_demo.php`):

| Rol | Usuario | Contraseña |
|-----|---------|------------|
| Administrador | `admin` | `Admin2026!` |
| Miembro | `jperez` | `Miembro2026!` |

Sin base de datos, lo que se registra (usuarios, miembros, reservas, cancelaciones y reglas) vive en la sesión del navegador y se pierde al cerrarla. Los datos fijos están en `config/datos_demo.php`.

## Estructura del proyecto

| Carpeta o archivo | Responsabilidad |
|-------------------|-----------------|
| `*.php` (raíz) | Las 10 páginas de la maqueta, más `cancelacion.php`. |
| `procesar_*.php` | Reciben cada formulario POST: verifican el método, validan, sanean y responden. |
| `includes/` | `encabezado.php`, `menu.php` (menú por rol), `pie.php` y `funciones.php` (funciones propias). |
| `clases/` | `Reserva`, `Miembro`, `Usuario` y `Validador`. |
| `config/datos_demo.php` | Datos de ejemplo, reglas de negocio y listas de valores permitidos. |
| `css/`, `img/`, `docs/` | Estilos, imágenes y documentación. |

`includes/`, `clases/` y `config/` están protegidos de dos formas: cada archivo termina con `defined('APP_ACCESO') or exit('Acceso denegado')` y cada carpeta tiene un `.htaccess` que niega el acceso directo en Apache.

## Formularios

- **POST (7):** registro, inicio de sesión, recuperar contraseña, nueva reserva, cancelación, miembros y configuración del panel. Todos llevan token CSRF.
- **GET (2):** búsqueda por miembro o código y filtro combinado por tipo de espacio y fechas, ambos en `principal_listado.php`, con paginación de 5 filas (`?pagina=`).

**Cuándo GET y cuándo POST:** GET para consultar sin cambiar nada (buscar, filtrar, paginar, ver un detalle), porque la URL se puede guardar y compartir. POST para todo lo que envía datos personales, contraseñas o cambia el estado (registrar, reservar, cancelar, guardar la configuración, cerrar sesión).

## Personalización asignada

- **Prefijo:** `eq01-`
- **Color de acento:** `#6A1B9A`
- **Campo especial:** código de reserva (2 letras, guion y 4 números, ej. `CS-0123`)
- **Regla de negocio:** las salas de reuniones se reservan en bloques de 1 hora, de 8:00 a.m. a 8:00 p.m., con un máximo de 4 horas por miembro por día. El bloque, el horario y el máximo son parámetros configurables.

## Documentación del hito

- [Bitácora](docs/bitacora.md)
- [Matriz de responsabilidades](docs/matriz_responsabilidades.md)
- [Plan de pruebas](docs/plan_pruebas.md)
- [Matriz de trazabilidad](docs/trazabilidad.md)
- [Informe técnico](docs/informe_hito2.md)

**Bonus de sobrecarga:** `clases/Miembro.php` usa `__get` y `__set`. **Bonus CSRF:** todos los formularios POST llevan token.

## Validación W3C

### CSS

![Validación CSS](docs/validacion/css.jpg)

### HTML

![index.php](docs/validacion/index.png)
![login.php](docs/validacion/login.png)
> **Pendiente del equipo:** falta la captura de validación de `registro.php` (`docs/validacion/registro.png`).
![recuperar.php](docs/validacion/recuperar.png)
![panel.php](docs/validacion/panel.png)
![perfil.php](docs/validacion/perfil.png)
![principal-listado.php](docs/validacion/principal-listado.png)
![principal-detalle.php](docs/validacion/principal-detalle.png)

## Declaración de herramientas

| Herramienta | Uso |
|-------------|-----|
| Visual Studio Code | Editor de código |
| Git y GitHub | Control de versiones, ramas y Pull Requests |
| Validadores del W3C | Validación de HTML y CSS |
| Claude (Anthropic) | Asistente de inteligencia artificial, con los usos que se detallan abajo |

### Uso de inteligencia artificial (Claude)

- **Fase inicial:** guio con preguntas la definición del alcance del kickoff (contexto, roles, módulos, entidades y exclusiones), a partir de las decisiones del equipo.
- **Explicaciones:** uso de Git y GitHub (clonar, ramas, commits y Pull Requests), estructura de HTML5, semántica, tablas, formularios y CSS (selectores, Flexbox y media queries).
- **Revisión:** revisó las páginas HTML y la hoja de estilo, y señaló errores que corregimos (etiquetas sin cerrar, `for` e `id` que no coincidían, falta del prefijo, títulos repetidos).
- **Código de ejemplo:** propuso el encabezado y el menú (`index.html`), el contenido de `perfil.html`, las reglas de reserva de `panel.html`, la tabla y el buscador de `principal-listado.html`, el contenido de `principal-detalle.html` y los estilos de `css/estilos.css`. Los integrantes los escribieron, los probaron y los adaptaron.
- **Hito #2 (PHP):** Claude (Anthropic) generó el código PHP de este hito (`includes/`, `clases/`, `config/datos_demo.php`, las páginas y los `procesar_*.php`), las pruebas con `curl` y los borradores de los documentos de `docs/`. **El equipo debe revisarlo, probarlo y poder explicarlo línea por línea antes de la entrega, y ajustar esta declaración a lo que realmente hizo.**
- **Documentos e imágenes:** propuso la paleta, las tipografías y los estilos de la guía de estilo, calculó los contrastes y generó `docs/guia_estilo.pdf`; unió en `docs/wireframes.pdf` los bocetos dibujados a mano por el equipo; y generó `img/logo.png` e `img/plano.png`.
- **No usamos IA para:** la entrevista, la prueba de usabilidad ni sus resultados, que se hicieron con personas reales.