let contador = 1;

function agregarPiloto(){

    let nombre = document.getElementById("nombre").value;
    let telefono = document.getElementById("telefono").value;
    let direccion = document.getElementById("direccion").value;
    let educacion = document.getElementById("educacion").value;

    if(nombre === "" || telefono === "" || direccion === ""){
        alert("Complete todos los campos");
        return;
    }

    let tabla = document.getElementById("tablaPilotos");

    let fila = `
        <tr>
            <td>${contador}</td>
            <td>${nombre}</td>
            <td>${telefono}</td>
            <td>${direccion}</td>
            <td>${educacion}</td>
        </tr>
    `;

    tabla.innerHTML += fila;

    contador++;

    document.getElementById("nombre").value = "";
    document.getElementById("telefono").value = "";
    document.getElementById("direccion").value = "";

}