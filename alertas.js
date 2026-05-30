let contador = 1;

function crearAlerta(){

    let estacion =
    document.getElementById("estacion").value;

    let descripcion =
    document.getElementById("descripcion").value;

    let nivel =
    document.getElementById("nivel").value;

    if(estacion === "" || descripcion === ""){
        alert("Complete todos los campos");
        return;
    }

    let tabla =
    document.getElementById("tablaAlertas");

    let fila = `
        <tr>
            <td>${contador}</td>
            <td>${estacion}</td>
            <td>${descripcion}</td>
            <td>${nivel}</td>
            <td>Activa</td>
        </tr>
    `;

    tabla.innerHTML += fila;

    contador++;

    document.getElementById("descripcion").value = "";

}