// Función para agregar una fila de detalles
function agregarFila() {
    const tabla = document.getElementById('tabla-detalles').getElementsByTagName('tbody')[0];
    const nuevaFila = tabla.insertRow();

    nuevaFila.innerHTML = `
        <td><input type="number" name="detalles[numero][]" required></td>
        <td><input type="number" step="0.01" name="detalles[ancho][]" required></td>
        <td><input type="number" step="0.01" name="detalles[largo][]" required></td>
        <td><input type="number" step="0.01" name="detalles[total][]" required></td>
        <td><button type="button" onclick="eliminarFila(this)">Eliminar</button></td>
    `;
}

// Función para eliminar una fila
function eliminarFila(boton) {
    const fila = boton.parentNode.parentNode;
    fila.remove();
}

// Autocompletar concepto y unidad
document.addEventListener("DOMContentLoaded", () => {
    const claveSelect = document.getElementById("clave");
    if (claveSelect) {
        claveSelect.addEventListener("change", function() {
            const selectedOption = this.options[this.selectedIndex];
            const concepto = selectedOption.getAttribute("data-concepto");
            const unidad = selectedOption.getAttribute("data-unidad");

            document.getElementById("concepto").value = concepto || "";
            document.getElementById("unidad").value = unidad || "";
        });
    }
});
