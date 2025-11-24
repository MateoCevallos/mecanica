<?php
//TODO: Requerimientos
require_once('../config/conexion.php');

class Vehiculos
{
    /* Listar todos los vehículos (con datos del cliente) */
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $cadena = "SELECT v.*, c.nombres, c.apellidos
                   FROM vehiculos v
                   INNER JOIN clientes c ON v.id_cliente = c.id";

        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    /* Obtener un vehículo por id (con datos del cliente) */
    public function uno($idvehiculos)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $cadena = "SELECT v.*, c.nombres, c.apellidos
                   FROM vehiculos v
                   INNER JOIN clientes c ON v.id_cliente = c.id
                   WHERE v.id = $idvehiculos
                   LIMIT 1";

        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    /* Insertar vehículo */
    public function Insertar($id_cliente, $marca, $modelo, $anio, $tipo_motor)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $cadena = "INSERT INTO vehiculos (id_cliente, marca, modelo, anio, tipo_motor)
                   VALUES ($id_cliente, '$marca', '$modelo', $anio, '$tipo_motor')";

        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return 'Error al insertar en la base de datos: ' . mysqli_error($con);
        }
        $con->close();
    }

    /* Actualizar vehículo */
    public function Actualizar($idvehiculos, $id_cliente, $marca, $modelo, $anio, $tipo_motor)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $cadena = "UPDATE vehiculos
                   SET id_cliente = $id_cliente,
                       marca      = '$marca',
                       modelo     = '$modelo',
                       anio       = $anio,
                       tipo_motor = '$tipo_motor'
                   WHERE id = $idvehiculos";

        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return 'error al actualizar el registro: ' . mysqli_error($con);
        }
        $con->close();
    }

    /* Eliminar vehículo */
    public function Eliminar($idvehiculos)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $cadena = "DELETE FROM vehiculos WHERE id = $idvehiculos";

        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return false;
        }
        $con->close();
    }
}
