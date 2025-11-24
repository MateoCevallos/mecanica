function init() {
  // submit del formulario de vehículos
  $("#form_vehiculos").on("submit", (e) => {
    GuardarEditar(e);
  });

  // click en NUEVO VEHÍCULO
  $("#btnNuevoVehiculo").on("click", async () => {
    // limpiamos el formulario
    LimpiarCajas();

    // cargamos clientes en el select antes de abrir
    await cargarClientesSelect();

    // abrimos el modal
    $("#ModalVehiculos").modal("show");
  });

  // cargar lista de vehículos
  CargaLista();
}

// Ruta hacia el controlador de vehículos
const ruta = "../../controllers/vehiculo.controller.php?op=";

// Cargar lista de vehículos en la tabla
var CargaLista = () => {
  var html = "";
  $.get(ruta + "todos", (ListVehiculos) => {
    ListVehiculos = JSON.parse(ListVehiculos);
    console.log(ListVehiculos);
    $.each(ListVehiculos, (index, vehiculo) => {
      // vehiculo.nombres y vehiculo.apellidos vienen del JOIN con clientes
      const nombreCliente = (vehiculo.nombres ? vehiculo.nombres : "") + " " +
                            (vehiculo.apellidos ? vehiculo.apellidos : "");

      html += `<tr>
        <td>${index + 1}</td>
        <td>${nombreCliente.trim()}</td>
        <td>${vehiculo.marca}</td>
        <td>${vehiculo.modelo}</td>
        <td>${vehiculo.anio}</td>
        <td>${vehiculo.tipo_motor}</td>
        <td>
          <button class='btn btn-primary' data-bs-toggle="modal" data-bs-target="#ModalVehiculos" onclick='uno(${vehiculo.id})'>Editar</button>
          <button class='btn btn-danger' onclick='eliminar(${vehiculo.id})'>Eliminar</button>
        </td>
      </tr>`;
    });
    $("#ListaVehiculos").html(html);
  });
};

// Guardar o editar vehículo
var GuardarEditar = (e) => {
  e.preventDefault();

  console.log("Enviando formulario de vehículos...");

  var DatosFormularioVehiculo = new FormData($("#form_vehiculos")[0]);
  var accion = "";
  var vehiculoId = document.getElementById("idvehiculos").value;

  if (vehiculoId > 0) {
    accion = ruta + "actualizar";
    DatosFormularioVehiculo.append("id", vehiculoId); // el controlador espera "id"
  } else {
    accion = ruta + "insertar";
  }

  console.log("URL a la que voy a enviar:", accion);
  for (var pair of DatosFormularioVehiculo.entries()) {
    console.log(pair[0] + " = " + pair[1]);
  }

  $.ajax({
    url: accion,
    type: "post",
    data: DatosFormularioVehiculo,
    processData: false,
    contentType: false,
    cache: false,
    success: (respuesta) => {
      console.log("Respuesta cruda del servidor:", respuesta);

      let parsed;
      try {
        parsed = JSON.parse(respuesta);
      } catch (e) {
        console.error("Error al parsear JSON:", e);
        alert("Respuesta inesperada del servidor:\n" + respuesta);
        return;
      }

      console.log("Respuesta parseada:", parsed);

      if (parsed === "ok") {
        alert("Se guardó con éxito");
        CargaLista();
        LimpiarCajas();
      } else {
        alert("Error al guardar: " + parsed);
      }
    },
    error: (xhr, status, error) => {
      console.error("Error AJAX:", status, error);
      console.error("Respuesta del servidor:", xhr.responseText);
      alert("Error en la petición AJAX: " + status);
    }
  });
};

// Traer un vehículo por id y llenarlo en el formulario
var uno = async (idvehiculos) => {
  console.log(idvehiculos);

  // Asegurarnos de que el combo de clientes esté cargado
  await cargarClientesSelect();

  $.post(ruta + "uno", { idvehiculos: idvehiculos }, (vehiculo) => {
    vehiculo = JSON.parse(vehiculo);
    console.log(vehiculo);

    document.getElementById("idvehiculos").value = vehiculo.id;
    document.getElementById("id_cliente").value = vehiculo.id_cliente;
    document.getElementById("marca").value = vehiculo.marca;
    document.getElementById("modelo").value = vehiculo.modelo;
    document.getElementById("anio").value = vehiculo.anio;
    document.getElementById("tipo_motor").value = vehiculo.tipo_motor;
  });
};

// Eliminar vehículo (borrado definitivo)
var eliminar = (idvehiculos) => {
  $.post(ruta + "eliminar", { idvehiculos: idvehiculos }, (respuesta) => {
    respuesta = JSON.parse(respuesta);
    if (respuesta == "ok") {
      alert("Se eliminó con éxito");
      CargaLista();
    } else {
      alert("Error al eliminar");
    }
  });
};

// Cargar clientes en el <select id="id_cliente">
var cargarClientesSelect = () => {
  return new Promise((resolve, reject) => {
    var html = `<option value="0">Seleccione un cliente</option>`;

    $.get("../../controllers/cliente.controller.php?op=todos", (ListaClientes) => {
      ListaClientes = JSON.parse(ListaClientes);
      $.each(ListaClientes, (index, cliente) => {
        const nombreCompleto = cliente.nombres + " " + cliente.apellidos;
        html += `<option value="${cliente.id}">${nombreCompleto}</option>`;
      });
      $("#id_cliente").html(html);
      resolve();
    }).fail((error) => {
      console.error("Error al cargar clientes:", error);
      reject(error);
    });
  });
};

// Limpiar formulario y cerrar modal
var LimpiarCajas = () => {
  document.getElementById("idvehiculos").value = "";
  document.getElementById("id_cliente").value = "0";
  document.getElementById("marca").value = "";
  document.getElementById("modelo").value = "";
  document.getElementById("anio").value = "";
  document.getElementById("tipo_motor").value = "";
  $("#ModalVehiculos").modal("hide");
};

init();













