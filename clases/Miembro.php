<?php
defined('APP_ACCESO') or exit('Acceso denegado');

// Segunda entidad: miembro del coworking.
class Miembro
{
    private $id;
    private $nombre;
    private $apellido;
    private $correo;
    private $telefono;
    private $plan;
    private $horasMes;

    public function __construct($id, $nombre, $apellido, $correo, $telefono, $plan, $horasMes = 0)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->correo = $correo;
        $this->telefono = $telefono;
        $this->plan = $plan;
        $this->horasMes = $horasMes;
    }

    public static function desdeArreglo($id, $d)
    {
        return new Miembro($id, $d['nombre'], $d['apellido'], $d['correo'], $d['telefono'], $d['plan'], $d['horas_mes']);
    }

    public function getId() { return $this->id; }
    public function getNombre() { return $this->nombre; }
    public function getApellido() { return $this->apellido; }
    public function getCorreo() { return $this->correo; }
    public function getTelefono() { return $this->telefono; }
    public function getPlan() { return $this->plan; }
    public function getHorasMes() { return $this->horasMes; }

    public function nombreCompleto()
    {
        return $this->nombre . ' ' . $this->apellido;
    }

    public function setCorreo($correo)
    {
        if (filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }
        $this->correo = $correo;
        return true;
    }

    // El teléfono es opcional; si se escribe, solo admite dígitos, espacios, + y guion.
    public function setTelefono($telefono)
    {
        if ($telefono !== '' && !preg_match('/^[0-9+\- ]{7,15}$/', $telefono)) {
            return false;
        }
        $this->telefono = $telefono;
        return true;
    }

    public function setPlan($plan, $planesPermitidos)
    {
        if (!in_array($plan, $planesPermitidos, true)) {
            return false;
        }
        $this->plan = $plan;
        return true;
    }

    public function sumarHoras($horas)
    {
        if (!is_int($horas) || $horas < 0) {
            return false;
        }
        $this->horasMes += $horas;
        return true;
    }

    // Sobrecarga con métodos mágicos (tema 3.14.8).
    // __get permite leer $miembro->nombre o $miembro->nombreCompleto sin escribir un getter por campo.
    // Solo se exponen los campos de la lista; cualquier otro nombre devuelve null.
    public function __get($nombre)
    {
        if ($nombre === 'nombreCompleto') {
            return $this->nombreCompleto();
        }
        if (in_array($nombre, ['nombre', 'apellido', 'correo', 'telefono', 'plan', 'horasMes'], true)) {
            return $this->$nombre;
        }
        return null;
    }

    // __set solo deja escribir correo y teléfono, y pasa por los setters con validación.
    public function __set($nombre, $valor)
    {
        if ($nombre === 'correo') {
            $this->setCorreo($valor);
        } elseif ($nombre === 'telefono') {
            $this->setTelefono($valor);
        }
        // Cualquier otra propiedad se ignora: no se crean propiedades nuevas ni se salta la validación.
    }

    public function comoArreglo()
    {
        return ['nombre' => $this->nombre, 'apellido' => $this->apellido, 'correo' => $this->correo,
                'telefono' => $this->telefono, 'plan' => $this->plan, 'horas_mes' => $this->horasMes];
    }
}
