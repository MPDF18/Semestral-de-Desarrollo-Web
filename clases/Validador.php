<?php
defined('APP_ACCESO') or exit('Acceso denegado');

// Clase de servicio: valida datos recibidos en el servidor.
// Guarda un solo mensaje de error por campo (el primero que falle).
class Validador
{
    private $errores = [];

    public function __construct($errores = [])
    {
        $this->errores = $errores;
    }

    public function agregarError($campo, $mensaje)
    {
        if (!isset($this->errores[$campo])) {
            $this->errores[$campo] = $mensaje;
        }
        return false;
    }

    public function hayErrores()
    {
        return count($this->errores) > 0;
    }

    public function getErrores()
    {
        return $this->errores;
    }

    public function getError($campo)
    {
        return isset($this->errores[$campo]) ? $this->errores[$campo] : '';
    }

    private function libre($campo)
    {
        return !isset($this->errores[$campo]);
    }

    public function requerido($campo, $valor, $etiqueta)
    {
        if ($valor === '' || $valor === null) {
            return $this->agregarError($campo, "El campo «{$etiqueta}» es obligatorio.");
        }
        return true;
    }

    public function longitud($campo, $valor, $min, $max, $etiqueta)
    {
        if (!$this->libre($campo)) {
            return false;
        }
        $largo = mb_strlen($valor, 'UTF-8');
        if ($largo < $min || $largo > $max) {
            return $this->agregarError($campo, "«{$etiqueta}» debe tener entre $min y $max caracteres.");
        }
        return true;
    }

    // Solo letras (con tildes), espacios, punto, apóstrofo y guion.
    public function nombre($campo, $valor, $etiqueta)
    {
        if ($this->libre($campo) && !preg_match("/^[\\p{L}][\\p{L} .'\\-]*$/u", $valor)) {
            return $this->agregarError($campo, "«{$etiqueta}» solo puede tener letras, espacios, punto, apóstrofo y guion.");
        }
        return $this->libre($campo);
    }

    public function correo($campo, $valor)
    {
        if ($this->libre($campo) && filter_var($valor, FILTER_VALIDATE_EMAIL) === false) {
            return $this->agregarError($campo, 'Escribe un correo válido, por ejemplo nombre@dominio.com.');
        }
        return $this->libre($campo);
    }

    public function usuario($campo, $valor)
    {
        if ($this->libre($campo) && !preg_match('/^[a-zA-Z0-9_]{4,20}$/', $valor)) {
            return $this->agregarError($campo, 'El usuario debe tener de 4 a 20 caracteres: letras, números o guion bajo.');
        }
        return $this->libre($campo);
    }

    // Entero dentro de un rango. Rechaza decimales y texto.
    public function enteroEnRango($campo, $valor, $min, $max, $etiqueta)
    {
        if (!$this->libre($campo)) {
            return false;
        }
        $n = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
        if ($n === false) {
            return $this->agregarError($campo, "«{$etiqueta}» debe ser un número entero entre $min y $max.");
        }
        return true;
    }

    // Fecha real con formato AAAA-MM-DD.
    public function fecha($campo, $valor, $etiqueta)
    {
        if (!$this->libre($campo)) {
            return false;
        }
        $ok = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $valor, $p) && checkdate((int) $p[2], (int) $p[3], (int) $p[1]);
        if (!$ok) {
            return $this->agregarError($campo, "«{$etiqueta}» no es una fecha válida.");
        }
        return true;
    }

    // Fecha entre dos límites (formato AAAA-MM-DD, se comparan como texto).
    public function fechaEntre($campo, $valor, $desde, $hasta, $etiqueta)
    {
        if ($this->libre($campo) && ($valor < $desde || $valor > $hasta)) {
            return $this->agregarError($campo, "«{$etiqueta}» debe estar entre el $desde y el $hasta.");
        }
        return $this->libre($campo);
    }

    // Lista blanca: el valor debe ser exactamente una de las opciones permitidas.
    public function enLista($campo, $valor, $permitidos, $etiqueta)
    {
        if ($this->libre($campo) && !in_array($valor, $permitidos, true)) {
            return $this->agregarError($campo, "La opción elegida en «{$etiqueta}» no es válida.");
        }
        return $this->libre($campo);
    }

    public function patron($campo, $valor, $expresion, $mensaje)
    {
        if ($this->libre($campo) && !preg_match($expresion, $valor)) {
            return $this->agregarError($campo, $mensaje);
        }
        return $this->libre($campo);
    }

    public function contrasena($campo, $valor)
    {
        if (!$this->libre($campo)) {
            return false;
        }
        if (strlen($valor) < 8 || strlen($valor) > 72 || !preg_match('/[A-Za-z]/', $valor) || !preg_match('/[0-9]/', $valor)) {
            return $this->agregarError($campo, 'La contraseña debe tener de 8 a 72 caracteres e incluir letras y números.');
        }
        return true;
    }

    public function coincide($campo, $a, $b, $mensaje)
    {
        if ($this->libre($campo) && $a !== $b) {
            return $this->agregarError($campo, $mensaje);
        }
        return $this->libre($campo);
    }
}
