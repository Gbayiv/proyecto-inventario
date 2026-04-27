document.addEventListener('DOMContentLoaded', () => {
    listarProductos();
    setInterval(listarProductos, 3000); // Actualiza cada 3 seg
});

async function guardarProducto() {
    const datos = {
        nombre: document.getElementById('nombreProd').value,
        lote: document.getElementById('loteProd').value,
        clasificacion: document.getElementById('clasiProd').value
    };

    if (!datos.nombre || !datos.lote || !datos.clasificacion) {
        alert("⚠️ Por favor rellena todos los campos");
        return;
    }

    const res = await fetch('backend/save.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(datos)
    });

    const result = await res.json();
    if (result.success) {
        document.getElementById('nombreProd').value = '';
        document.getElementById('loteProd').value = '';
        listarProductos();
    }
}

async function listarProductos() {
    const res = await fetch('backend/list.php');
    const productos = await res.json();
    const tabla = document.getElementById('tablaProductos');
    
    tabla.innerHTML = productos.map(p => `
        <tr>
            <td>${p.nombre}</td>
            <td>${p.lote}</td>
            <td><strong>${p.clasificacion}</strong></td>
            <td>${p.fecha}</td>
        </tr>
    `).join('');
}

function exportarCSV() {
    window.location.href = 'backend/export.php';
}