<?php
defined('APP_ACCESO') or exit('Acceso denegado');

// Entidad principal: reserva de un espacio de CoSpace.
class Reserva
{
    private $codigo;
    private $miembroId;
    private $espacio;
    private $fecha;
    private $bloque;
    private $personas;
    private $notas;
    private $estado;

    public function __construct($codigo, $miembroId, $espacio, $fecha, $bloque, $personas, $notas = '', $estado = 'confirmada')
    {
        $this->codigo = $codigo;
        $this->miembroId = $miembroId;
        $this->espacio = $espacio;
        $this->fecha = $fecha;
        $this->bloque = $bloque;
        $this->personas = $personas;
        $this->notas = $notas;
        $this->estado = $estado;
    }

    public static function desdeArreglo($d)
    {
        return new Reserva($d['codigo'], $d['miembro_id'], $d['espacio'], $d['fecha'], $d['bloque'],
            $d['personas'], isset($d['notas']) ? $d['notas'] : '', $d['estado']);
    }

    public function getCodigo() { return $this->codigo; }
    public function getMiembroId() { return $this->miembroId; }
    public function getEspacio() { return $this->espacio; }
    public function getFecha() { return $this->fecha; }
    public function getBloque() { return $this->bloque; }
    public function getPersonas() { return $this->personas; }
    public function getNotas() { return $this->notas; }
    public function getEstado() { return $this->estado; }

    // El código tiene el formato del campo especial: 2 letras, guion y 4 números.
    public function setCodigo($codigo)
    {
        if (!preg_match('/^[A-Z]{2}-[0-9]{4}$/', $codigo)) {
            return false;
        }
        $this->codigo = $codigo;
        return true;
    }

    public function setPersonas($personas, $capacidad)
    {
        if (!is_int($personas) || $personas < 1 || $personas > $capacidad) {
            return false;
        }
        $this->personas = $personas;
        return true;
    }

    public function setNotas($notas)
    {
        if (mb_strlen($notas, 'UTF-8') > 200) {
            return false;
        }
        $this->notas = $notas;
        return true;
    }

    public function setEstado($estado)
    {
        if (!in_array($estado, ['pendiente', 'confirmada', 'check-in', 'cancelada'], true)) {
            return false;
        }
        $this->estado = $estado;
        return true;
    }

    // Hora en que termina la reserva, según la duración del bloque en horas.
    public function horaFin($horasBloque)
    {
        list($h, $m) = explode(':', $this->bloque);
        return sprintf('%02d:%02d', ((int) $h + $horasBloque) % 24, (int) $m);
    }

    public function comoArreglo()
    {
        return ['codigo' => $this->codigo, 'miembro_id' => $this->miembroId, 'espacio' => $this->espacio,
                'fecha' => $this->fecha, 'bloque' => $this->bloque, 'personas' => $this->personas,
                'notas' => $this->notas, 'estado' => $this->estado];
    }
}
