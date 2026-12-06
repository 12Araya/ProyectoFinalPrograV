document.addEventListener('DOMContentLoaded', function () {
    const contenedor = document.getElementById('lineas-venta');
    const botonAgregar = document.getElementById('agregar-linea');
    const plantilla = document.getElementById('plantilla-linea');
    const total = document.getElementById('total-estimado');

    function recalcularTotal() {
        if (!contenedor || !total) {
            return;
        }

        let suma = 0;
        const filas = contenedor.querySelectorAll('.linea-venta');

        filas.forEach(function (fila) {
            const selector = fila.querySelector('select');
            const cantidad = fila.querySelector('.cantidad-input');
            const opcion = selector.options[selector.selectedIndex];
            const precio = Number(opcion.dataset.precio || 0);
            const unidades = Math.max(0, Number(cantidad.value || 0));
            const existencia = Number(opcion.dataset.stock || 0);

            suma += precio * unidades;
            cantidad.max = existencia || '';
        });

        total.textContent = new Intl.NumberFormat('es-CR', {
            style: 'currency',
            currency: 'CRC'
        }).format(suma);
    }

    if (!contenedor) {
        return;
    }

    contenedor.addEventListener('change', recalcularTotal);
    contenedor.addEventListener('input', recalcularTotal);

    contenedor.addEventListener('click', function (evento) {
        if (!evento.target.classList.contains('quitar-linea')) {
            return;
        }

        const filas = contenedor.querySelectorAll('.linea-venta');

        if (filas.length > 1) {
            evento.target.closest('.linea-venta').remove();
        } else {
            filas[0].querySelector('select').value = '';
            filas[0].querySelector('.cantidad-input').value = 1;
        }

        recalcularTotal();
    });

    if (botonAgregar) {
        botonAgregar.addEventListener('click', function () {
            contenedor.appendChild(plantilla.content.cloneNode(true));
            recalcularTotal();
        });
    }

    const formulario = document.getElementById('form-venta');

    if (formulario) {
        formulario.addEventListener('submit', function (evento) {
            let valido = true;
            const filas = contenedor.querySelectorAll('.linea-venta');

            filas.forEach(function (fila) {
                const selector = fila.querySelector('select');
                const cantidad = fila.querySelector('.cantidad-input');
                const opcion = selector.options[selector.selectedIndex];
                const existencia = Number(opcion.dataset.stock || 0);

                if (!selector.value || Number(cantidad.value) < 1 || Number(cantidad.value) > existencia) {
                    valido = false;
                }
            });

            if (!valido) {
                evento.preventDefault();
                alert('Seleccione productos y verifique las cantidades disponibles.');
            }
        });
    }

    recalcularTotal();
});
