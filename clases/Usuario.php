<?php
defined('APP_ACCESO') or exit('Acceso denegado');

// Usuario del sistema. La contraseña solo existe como hash (password_hash).
class Usuario
{
    private $usuario;
    private $nombre;
    private $correo;
    private $hash;
    private $rol;
    private $miembroId;

    public function __construct($usuario, $nombre, $correo, $hash, $rol, $miembroId)
    {
        $this->usuario = $usuario;
        $this->nombre = $nombre;
        $this->correo = $correo;
        $this->hash = $hash;
        $this->rol = $rol;
        $this->miembroId = $miembroId;
    }

    // Crea el objeto desde un arreglo de config/datos_demo.php o de la sesión.
    public static function desdeArreglo($usuario, $d)
    {
        return new Usuario($usuario, $d['nombre'], $d['correo'], $d['hash'], $d['rol'], $d['miembro_id']);
    }

    public function getUsuario() { return $this->usuario; }
    public function getNombre() { return $this->nombre; }
    public function getCorreo() { return $this->correo; }
    public function getRol() { return $this->rol; }
    public function getMiembroId() { return $this->miembroId; }

    public function setCorreo($correo)
    {
        if (filter_var($correo, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }
        $this->correo = $correo;
        return true;
    }

    public function setMiembroId($id)
    {
        if (!is_int($id) || $id < 1) {
            return false;
        }
        $this->miembroId = $id;
        return true;
    }

    // Guarda el hash de una contraseña nueva. Devuelve false si no cumple el mínimo.
    public function setContrasena($contrasena)
    {
        if (strlen($contrasena) < 8 || strlen($contrasena) > 72) {
            return false;
        }
        $this->hash = password_hash($contrasena, PASSWORD_DEFAULT);
        return true;
    }

    public function verificarContrasena($contrasena)
    {
        return password_verify($contrasena, $this->hash);
    }

    // Datos para guardar en la sesión (incluye el hash, nunca la contraseña).
    public function comoArreglo()
    {
        return ['nombre' => $this->nombre, 'correo' => $this->correo, 'hash' => $this->hash,
                'rol' => $this->rol, 'miembro_id' => $this->miembroId];
    }
}
