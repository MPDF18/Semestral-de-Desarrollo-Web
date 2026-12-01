# Respaldo y restauración de CoSpace

Ejecutar en PowerShell con MySQL 8.0. El ejemplo usa una cuenta de mantenimiento local. La opción `-p` solicita su contraseña en la consola. El respaldo contiene datos de miembros y hashes de cuentas. Guardarlo fuera del repositorio y del directorio web.

## Crear el respaldo

```powershell
$bin = (Get-ChildItem 'C:\Program Files\MySQL' -Filter mysqldump.exe -Recurse | Select-Object -First 1).Directory.FullName
$archivo = Join-Path $env:USERPROFILE ('Documents\cospace-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.sql')
& "$bin\mysqldump.exe" -u root -p --single-transaction --routines --triggers --no-tablespaces --set-gtid-purged=OFF --default-character-set=utf8mb4 "--result-file=$archivo" cospace
if ($LASTEXITCODE -ne 0) { throw 'Falló el respaldo' }
```

## Restaurar en una base nueva

Ejecutar en la misma sesión. La base original sigue atendiendo a la aplicación. Para restaurar en otro servidor, comprobar que las cuentas definidoras de las rutinas existen allí y configurar por separado el usuario y los permisos de la aplicación.

```powershell
$destino = 'cospace_restore_' + [guid]::NewGuid().ToString('N')
& "$bin\mysql.exe" -u root -p -e "CREATE DATABASE $destino CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci"
if ($LASTEXITCODE -ne 0) { throw 'Falló la creación del destino' }
$ruta = $archivo.Replace('\','/')
& "$bin\mysql.exe" -u root -p --default-character-set=utf8mb4 $destino -e "source $ruta"
if ($LASTEXITCODE -ne 0) { throw 'Falló la restauración' }
& "$bin\mysql.exe" -u root -p $destino -e "SHOW TABLES; SHOW PROCEDURE STATUS WHERE Db=DATABASE(); CALL sp_horas_por_uso('2026-12-01','2026-12-03');"
```

## Evidencia de la prueba local

Se restauró un volcado de la base de trabajo en otra base del mismo servidor. Se ejecutó `CHECKSUM TABLE ... EXTENDED` sobre cada tabla en ambos esquemas. Coincidieron las ocho tablas: auditoria, espacios, miembros, reglas_reserva, reservas, roles, tipos_espacio y usuarios.

| Comprobación en la copia | Resultado observado |
|---|---|
| Filas | 6 reservas, 5 miembros y 8 eventos de auditoría |
| Procedimientos disponibles | sp_crear_reserva, sp_editar_reserva, sp_cerrar_reserva y sp_horas_por_uso |
| Reporte del 1 al 3 de diciembre de 2026 | Reunión: 180 minutos. Trabajo individual: 540 minutos. Evento: 240 minutos. Total: 16 horas. |

Los conteos corresponden al momento de la prueba. La sexta reserva es la de demostración, con fecha posterior al período del reporte.
