# CoSpace

Equipo 01 · Desarrollo Web · Hito #1

## Integrantes y roles del hito

| Integrante | Usuario GitHub | Rol |
|------------|----------------|-----|
| Moisés Perez | MPDF18 | Líder de proyecto y repositorio; Desarrollo (formularios) |
| Boris Guerra | borisguerra507martinez | Diseño y experiencia de usuario (wireframes, guía de estilo y CSS) |
| Walter Aparicio | Waparicio24 | Calidad, seguridad y documentación (README, usabilidad y validación) |

## Descripción

CoSpace es un sistema web para un coworking pequeño que permite reservar puestos flexibles, oficinas privadas, salas de reuniones y la terraza, evitando reservas duplicadas y controlando las horas usadas por cada miembro.

## Cómo abrir el sitio

Copiar la carpeta en `C:\xampp\htdocs`, encender Apache en XAMPP y abrir `http://localhost/Semestral-de-Desarrollo-Web/index.php`.

## Personalización asignada

- **Prefijo:** `eq01-`
- **Color de acento:** `#6A1B9A`
- **Campo especial:** código de reserva (2 letras, guion y 4 números, ej. `CS-0123`)
- **Regla de negocio:** las salas de reuniones se reservan en bloques de 1 hora, de 8:00 a.m. a 8:00 p.m., con un máximo de 4 horas por miembro por día. El bloque, el horario y el máximo son parámetros configurables.

## Validación W3C

### CSS

![Validación CSS](docs/validacion/css.png)

### HTML

![index.php](docs/validacion/index.png)
![login.php](docs/validacion/login.png)
![registro.php](docs/validacion/registro.png)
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
- **Documentos e imágenes:** propuso la paleta, las tipografías y los estilos de la guía de estilo, calculó los contrastes y generó `docs/guia_estilo.pdf`; unió en `docs/wireframes.pdf` los bocetos dibujados a mano por el equipo; y generó `img/logo.png` e `img/plano.png`.
- **No usamos IA para:** la entrevista, la prueba de usabilidad ni sus resultados, que se hicieron con personas reales.

## Hito 3 · Persistencia en MySQL

Con PHP 8 con pdo_mysql y mbstring y MySQL 8, crear una base vacía llamada cospace con utf8mb4. Importar sql/schema.sql, sql/seed.sql y sql/procedimientos.sql en ese orden con una cuenta de mantenimiento. Cambiar la contraseña ficticia en una copia local de sql/usuario.sql y ejecutar esa copia para crear la cuenta de la aplicación. Copiar config/config.example.php a config/config.php y configurar la misma contraseña. Desde la raíz del proyecto ejecutar php -S 127.0.0.1:8000 y abrir /login.php.

Versión para revisión del equipo. Las pruebas locales cubren los CRUD de reservas y miembros, los permisos de los tres roles, el reporte entre fechas y la restauración. El registro público crea la cuenta y la ficha de miembro en una transacción. Los accesos correctos quedan registrados en auditoría.

### Declaración de IA del Hito 3

ChatGPT (Codex) generó y modificó código PHP y SQL, ejecutó pruebas locales y redactó documentación de respaldo y seguridad. El equipo debe revisar los cambios, confirmar con el docente su admisibilidad según la política del hito y documentar sus propios aportes.


### Demostración del cambio de tipo de uso

En una base de práctica vacía con utf8mb4, ejecutar sql/migraciones/demo_antes.sql para reproducir los cinco horarios anteriores al cambio. Aplicar sql/migraciones/001_tipo_uso.sql. El SELECT intermedio muestra cinco reservas con el valor predeterminado reunión. El UPDATE reclasifica CS-8803 y CS-8804. Para comprobar el reporte, cargar sql/procedimientos.sql en esa base y ejecutar `CALL sp_horas_por_uso('2026-12-01','2026-12-03');`. Los resultados esperados en minutos son 180 de reunión, 540 de trabajo individual y 240 de evento. La instalación ordinaria usa el esquema final y omite los dos scripts de demostración.
