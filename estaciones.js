let contador = 1;

function agregarEstacion(){

    let nombre = document.getElementById("nombre").value;
    let ubicacion = document.getElementById("ubicacion").value;
    let capacidad = document.getElementById("capacidad").value;

    if(nombre === "" || ubicacion === "" || capacidad === ""){
        alert("Complete todos los campos");
        return;
    }

    let tabla = document.getElementById("tablaEstaciones");

    let fila = `
        <tr>
            <td>${contador}</td>
            <td>${nombre}</td>
            <td>${ubicacion}</td>
            <td>${capacidad}</td>
        </tr>
    `;

    tabla.innerHTML += fila;

    contador++;

    document.getElementById("nombre").value = "";
    document.getElementById("ubicacion").value = "";
    document.getElementById("capacidad").value = "";

}