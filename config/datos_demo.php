<?php
defined('APP_ACCESO') or exit('Acceso denegado');

// Datos de demostración de CoSpace (Hito #2: todavía no hay base de datos).
// Las fechas son relativas a hoy para que el sistema siempre tenga reservas vigentes.

function fecha_demo($dias)
{
    return date('Y-m-d', strtotime($dias . ' days'));
}

// Espacios reservables: id => nombre, tipo y capacidad
$espacios = [
    'sala1'    => ['nombre' => 'Sala de reuniones 1', 'tipo' => 'sala',    'capacidad' => 10],
    'sala2'    => ['nombre' => 'Sala de reuniones 2', 'tipo' => 'sala',    'capacidad' => 8],
    'oficina1' => ['nombre' => 'Oficina privada 1',   'tipo' => 'oficina', 'capacidad' => 4],
    'oficina2' => ['nombre' => 'Oficina privada 2',   'tipo' => 'oficina', 'capacidad' => 4],
    'oficina3' => ['nombre' => 'Oficina privada 3',   'tipo' => 'oficina', 'capacidad' => 6],
    'terraza'  => ['nombre' => 'Terraza',             'tipo' => 'terraza', 'capacidad' => 20],
];
for ($i = 1; $i <= 20; $i++) {
    $espacios['puesto' . $i] = ['nombre' => 'Puesto flexible ' . $i, 'tipo' => 'puesto', 'capacidad' => 1];
}

return [
    'tipos' => [
        'puesto'  => 'Puesto flexible',
        'oficina' => 'Oficina privada',
        'sala'    => 'Sala de reuniones',
        'terraza' => 'Terraza',
    ],

    'espacios' => $espacios,

    'planes' => [
        'flexible' => 'Flexible (40 h al mes)',
        'dedicado' => 'Puesto dedicado (160 h al mes)',
        'oficina'  => 'Oficina privada (ilimitado)',
    ],

    'motivos_cancelacion' => [
        'cambio-planes' => 'Cambio de planes',
        'otro-horario'  => 'Reservaré en otro horario',
        'error'         => 'Me equivoqué al reservar',
        'otro'          => 'Otro',
    ],

    // Reglas de negocio configurables (el panel de administración las puede cambiar)
    'reglas' => [
        'bloque_horas'  => 1,
        'apertura'      => '08:00',
        'cierre'        => '20:00',
        'max_horas_dia' => 4,
        'zona'          => 'local',
        'idioma'        => 'es',
    ],

    // Usuarios de demostración. Las contraseñas están guardadas solo como hash (bcrypt).
    // Admin: admin / Admin2026!   Miembros: jperez / Miembro2026!   mlopez / Maria2026!
    'usuarios' => [
        'admin'  => ['nombre' => 'Administrador CoSpace', 'correo' => 'admin@cospace.test',
                     'hash' => '$2y$10$.Hs6IT8tYMmdNH29b166HOVgm5fhsxq82/Z0N8JLhvZuZEsYOVBrG',
                     'rol' => 'admin', 'miembro_id' => null],
        'jperez' => ['nombre' => 'Juan Pérez', 'correo' => 'juan.perez@cospace.test',
                     'hash' => '$2y$10$ipp0Iozp6MkwSteNN9iSjuvOSthQXW6s2QEX1b5H0lXlPaXb3gTqi',
                     'rol' => 'miembro', 'miembro_id' => 1],
        'mlopez' => ['nombre' => 'María López', 'correo' => 'maria.lopez@cospace.test',
                     'hash' => '$2y$10$sWZXiWkdAjpjsSlaXW4JbuXcbgdR2AzZBilZchshdQ.kDiOcB5KA.',
                     'rol' => 'miembro', 'miembro_id' => 2],
    ],

    'miembros' => [
        1 => ['nombre' => 'Juan',  'apellido' => 'Pérez',  'correo' => 'juan.perez@cospace.test',  'telefono' => '6000-1111', 'plan' => 'flexible', 'horas_mes' => 12],
        2 => ['nombre' => 'María', 'apellido' => 'López',  'correo' => 'maria.lopez@cospace.test', 'telefono' => '6000-2222', 'plan' => 'dedicado', 'horas_mes' => 64],
        3 => ['nombre' => 'Luis',  'apellido' => 'Gómez',  'correo' => 'luis.gomez@cospace.test',  'telefono' => '6000-3333', 'plan' => 'flexible', 'horas_mes' => 8],
        4 => ['nombre' => 'Ana',   'apellido' => 'Pérez',  'correo' => 'ana.perez@cospace.test',   'telefono' => '6000-4444', 'plan' => 'oficina',  'horas_mes' => 120],
        5 => ['nombre' => 'Carlos', 'apellido' => 'Díaz',  'correo' => 'carlos.diaz@cospace.test', 'telefono' => '6000-5555', 'plan' => 'flexible', 'horas_mes' => 20],
    ],

    // Reservas de demostración. Cada una dura un bloque (ver reglas['bloque_horas']).
    'reservas' => [
        ['codigo' => 'CS-0101', 'miembro_id' => 1, 'espacio' => 'sala1',    'fecha' => fecha_demo(0), 'bloque' => '09:00', 'personas' => 6, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0102', 'miembro_id' => 2, 'espacio' => 'puesto5',  'fecha' => fecha_demo(0), 'bloque' => '10:00', 'personas' => 1, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0103', 'miembro_id' => 3, 'espacio' => 'terraza',  'fecha' => fecha_demo(1), 'bloque' => '15:00', 'personas' => 8, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0104', 'miembro_id' => 4, 'espacio' => 'oficina2', 'fecha' => fecha_demo(1), 'bloque' => '08:00', 'personas' => 3, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0105', 'miembro_id' => 5, 'espacio' => 'puesto12', 'fecha' => fecha_demo(2), 'bloque' => '11:00', 'personas' => 1, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0106', 'miembro_id' => 1, 'espacio' => 'sala2',    'fecha' => fecha_demo(2), 'bloque' => '14:00', 'personas' => 4, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0107', 'miembro_id' => 2, 'espacio' => 'sala1',    'fecha' => fecha_demo(3), 'bloque' => '09:00', 'personas' => 7, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0108', 'miembro_id' => 3, 'espacio' => 'puesto3',  'fecha' => fecha_demo(3), 'bloque' => '13:00', 'personas' => 1, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0109', 'miembro_id' => 4, 'espacio' => 'oficina3', 'fecha' => fecha_demo(4), 'bloque' => '10:00', 'personas' => 5, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0110', 'miembro_id' => 5, 'espacio' => 'sala2',    'fecha' => fecha_demo(5), 'bloque' => '16:00', 'personas' => 6, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0111', 'miembro_id' => 1, 'espacio' => 'puesto8',  'fecha' => fecha_demo(6), 'bloque' => '09:00', 'personas' => 1, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0112', 'miembro_id' => 2, 'espacio' => 'terraza',  'fecha' => fecha_demo(7), 'bloque' => '17:00', 'personas' => 12, 'estado' => 'confirmada'],

        // TODO (equipo): reemplazar estos tres registros por los TRES REGISTROS SEMILLA
        // que el docente dicta en clase en la semana 9. Ahora son valores de relleno.
        ['codigo' => 'CS-0201', 'miembro_id' => 1, 'espacio' => 'sala1',    'fecha' => fecha_demo(8),  'bloque' => '08:00', 'personas' => 2, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0202', 'miembro_id' => 2, 'espacio' => 'puesto7',  'fecha' => fecha_demo(9),  'bloque' => '12:00', 'personas' => 1, 'estado' => 'confirmada'],
        ['codigo' => 'CS-0203', 'miembro_id' => 3, 'espacio' => 'oficina1', 'fecha' => fecha_demo(10), 'bloque' => '14:00', 'personas' => 2, 'estado' => 'confirmada'],
    ],
];
