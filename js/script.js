document.getElementById('searchInput').addEventListener('input', function() {
    const searchValue = this.value;

    // Realizar la búsqueda solo si hay texto
    if (searchValue.length > 0) {
        fetch(`buscar_alumnos.php?search=${encodeURIComponent(searchValue)}`)
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector('table tbody');
                tbody.innerHTML = ''; // Limpiar resultados anteriores

                if (data.length > 0) {
                    data.forEach(alumno => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${alumno.matricula}</td>
                            <td>${alumno.nombre}</td>
                            <td>${alumno.apellidos}</td>
                            <td>${alumno.numero_incidencias}</td>
                            <td>
                                <div class="button-group">
                                    <form action="ver_incidencia.php" method="GET">
                                        <input type="hidden" name="matricula" value="${alumno.matricula}">
                                        <button type="submit" class="btn">Ver</button>
                                    </form>
                                    <form action="editar_incidencia.php" method="GET">
                                        <input type="hidden" name="matricula" value="${alumno.matricula}">
                                        <button type="submit" class="btn">Editar</button>
                                    </form>
                                </div>
                            </td>
                        `;
                        tbody.appendChild(row);
                    });
                } else {
                    const row = document.createElement('tr');
                    row.innerHTML = '<td colspan="5">No se encontraron alumnos.</td>';
                    tbody.appendChild(row);
                }
            })
            .catch(error => console.error('Error:', error));
    } else {
        // Si no hay texto, puedes limpiar la tabla o mostrar todos los resultados
        // Aquí podrías hacer una llamada para obtener todos los alumnos si lo deseas
    }
});
