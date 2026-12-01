# CoSpace · Evidencia para el mapa de seguridad

Referencias de la copia local del Hito 3. Las rutas parten de la carpeta app.

| Riesgo | Control observado | Ubicación |
|---|---|---|
| Inyección SQL en la identificación de la cuenta | La consulta declara dos parámetros. PDO recibe el identificador como valor para ambos. La conexión usa preparaciones nativas. | includes/funciones.php, líneas 315 y 323–324 |
| Inyección SQL en búsqueda y paginación | Los predicados se eligen en el servidor. El texto de búsqueda, las fechas y el tipo de espacio se enlazan como valores. El límite y el desplazamiento se enlazan como enteros. | principal_listado.php, líneas 38–61 |
| Contraseña incorrecta y fijación de sesión | Se comprueba el hash de la cuenta y se regenera el identificador de sesión tras el acceso válido. | clases/Usuario.php, línea 66; procesar_login.php, líneas 29–31 y 47 |
| Acceso a reservas ajenas | Para el rol miembro, la consulta restringe el titular a la identidad de la sesión. El listado y el detalle comparten este filtro. | includes/consulta_reservas.php, líneas 6–10 |
| Interpretación de HTML almacenado | La función de salida convierte caracteres especiales en entidades HTML con UTF-8. En el detalle de CS-8803 las etiquetas del nombre del miembro llegan codificadas. | includes/funciones.php, línea 35; principal_detalle.php |
| Exposición de detalles de conexión | El manejador registra la excepción y responde al navegador con un mensaje genérico y estado 500. | includes/funciones.php, líneas 24–28 |

La revisión del código cubre los dos flujos de consulta indicados. El caso funcional con el apellido O'Connor verifica el tratamiento de texto ordinario. La demostración específica solicitada en clase y las capturas individuales siguen pendientes.
