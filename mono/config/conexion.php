<?php
class ClaseConectar
{
    public $conexion;
    protected $db;
    private $host = "localhost";
    private $usu = "root";
    private $clave = "";
    private $base = "Mecanica";

    public function ProcedimientoConectar()
    {
        // Conectar
        $this->conexion = mysqli_connect($this->host, $this->usu, $this->clave, $this->base);

        // Codificación
        mysqli_query($this->conexion, "SET NAMES utf8");

        // Verificar conexión
        if (!$this->conexion) {
            die("error al conectarse con mysql " . mysqli_connect_error());
        }

        // Seleccionar BD (realmente ya la pasas en mysqli_connect, pero lo dejamos como en clase)
        $this->db = mysqli_select_db($this->conexion, $this->base);

        if (!$this->db) {
            die("error conexión con la base de datos " . mysqli_error($this->conexion));
        }

        return $this->conexion;
    }
}
?>
