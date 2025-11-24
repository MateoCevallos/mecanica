<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('../config/sesiones.php');
require_once("../models/vehiculo.model.php");

$Vehiculos = new Vehiculos;

switch ($_GET["op"]) {

    // Listar todos los vehículos
    case 'todos':
        $datos = $Vehiculos->todos();
        $todos = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;

    // Obtener un vehículo por id
    case 'uno':
        $idvehiculos = $_POST["idvehiculos"];
        $datos = $Vehiculos->uno($idvehiculos);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;

    // Insertar vehículo
    case 'insertar':
        $id_cliente  = $_POST["id_cliente"];   // FK a clientes.id
        $marca       = $_POST["marca"];
        $modelo      = $_POST["modelo"];
        $anio        = $_POST["anio"];
        $tipo_motor  = $_POST["tipo_motor"];   // 'dos_tiempos' o 'cuatro_tiempos'

        $respuesta = $Vehiculos->Insertar($id_cliente, $marca, $modelo, $anio, $tipo_motor);
        echo json_encode($respuesta);
        break;

    // Actualizar vehículo
    case 'actualizar':
        $idvehiculos = $_POST["id"];          // id del vehículo
        $id_cliente  = $_POST["id_cliente"];
        $marca       = $_POST["marca"];
        $modelo      = $_POST["modelo"];
        $anio        = $_POST["anio"];
        $tipo_motor  = $_POST["tipo_motor"];

        $respuesta = $Vehiculos->Actualizar($idvehiculos, $id_cliente, $marca, $modelo, $anio, $tipo_motor);
        echo json_encode($respuesta);
        break;

    // Eliminar vehículo
    case 'eliminar':
        $idvehiculos = $_POST["idvehiculos"];
        $respuesta = $Vehiculos->Eliminar($idvehiculos);
        echo json_encode($respuesta);
        break;
}
