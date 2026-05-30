let contador = 1;

function agregarBus(){

    let placa = document.getElementById("placa").value;
    let capacidad = document.getElementById("capacidad").value;
    let estado = document.getElementById("estado").value;

    if(placa === "" || capacidad === ""){
        alert("Complete todos los campos");
        return;
    }

    let tabla = document.getElementById("tablaBuses");

    let fila = `
        <tr>
            <td>${contador}</td>
            <td>${placa}</td>
            <td>${capacidad}</td>
            <td>${estado}</td>
        </tr>
    `;

    tabla.innerHTML += fila;

    contador++;

    document.getElementById("placa").value = "";
    document.getElementById("capacidad").value = "";

}