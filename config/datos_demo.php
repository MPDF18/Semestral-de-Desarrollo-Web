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
    // Espacios de los registros semilla del docente (Hito #2)
    'sala_cobre'     => ['nombre' => 'Sala Cobre',     'tipo' => 'sala',    'capacidad' => 10],
    'terraza_aurora' => ['nombre' => 'Terraza Aurora', 'tipo' => 'terraza', 'capacidad' => 20],
];
for ($i = 1; $i <= 20; $i++) {
    $espacios['puesto' . $i] = ['nombre' => 'Puesto Flex ' . sprintf('%02d', $i), 'tipo' => 'puesto', 'capacidad' => 1];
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
        // Miembros de los registros semilla del docente (Hito #2)
        6 => ['nombre' => 'Valeria', 'apellido' => 'Ortega-Quiñones', 'correo' => 'valeria.ortega@cospace.test', 'telefono' => '6000-6666', 'plan' => 'flexible', 'horas_mes' => 0],
        7 => ['nombre' => 'Ramón', 'apellido' => 'O’Brien & Asociados', 'correo' => 'ramon.obrien@cospace.test', 'telefono' => '6000-7777', 'plan' => 'oficina', 'horas_mes' => 0],
        8 => ['nombre' => 'Ximena', 'apellido' => 'Zúñiga', 'correo' => 'ximena.zuniga@cospace.test', 'telefono' => '6000-8888', 'plan' => 'dedicado', 'horas_mes' => 0],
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

        // TRES REGISTROS SEMILLA dictados por el docente para el Hito #2 (fechas y horarios fijos).
        // 'fin' indica la hora de término cuando la reserva dura más de un bloque.
        ['codigo' => 'CS-7301', 'miembro_id' => 6, 'espacio' => 'sala_cobre',     'fecha' => '2026-11-12', 'bloque' => '09:00', 'fin' => '11:00', 'personas' => 4,  'estado' => 'confirmada'],
        ['codigo' => 'CS-7302', 'miembro_id' => 7, 'espacio' => 'terraza_aurora', 'fecha' => '2026-11-14', 'bloque' => '16:00', 'fin' => '20:00', 'personas' => 15, 'estado' => 'pendiente'],
        ['codigo' => 'CS-7303', 'miembro_id' => 8, 'espacio' => 'puesto14',       'fecha' => '2026-11-12', 'bloque' => '08:00', 'fin' => '17:00', 'personas' => 1,  'estado' => 'check-in'],
    ],
];
