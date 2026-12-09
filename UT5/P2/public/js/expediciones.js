'use strict';

const tripulacion = document.querySelector('[data-tripulacion]');

if (tripulacion) {
    const filas = tripulacion.querySelector('[data-filas]');
    const plantilla = tripulacion.querySelector('[data-fila]');
    const botonAnadir = tripulacion.querySelector('[data-anadir]');
    let indice = 0;

    function actualizarBotones() {
        const unicaFila = filas.children.length === 1;
        filas.querySelectorAll('[data-quitar]').forEach((boton) => {
            boton.disabled = unicaFila;
        });
    }

    function anadirFila(enfocar = false) {
        const copia = plantilla.content.cloneNode(true);
        const selector = copia.querySelector('select');
        const botonQuitar = copia.querySelector('[data-quitar]');

        copia.querySelectorAll('[data-campo]').forEach((campo) => {
            campo.name = 'tripulacion[' + indice + '][' + campo.dataset.campo + ']';
        });
        indice++;

        botonQuitar.addEventListener('click', () => {
            botonQuitar.parentElement.remove();
            actualizarBotones();
            botonAnadir.focus();
        });

        filas.append(copia);
        actualizarBotones();
        if (enfocar) {
            selector.focus();
        }
    }

    botonAnadir.addEventListener('click', () => anadirFila(true));
    anadirFila();
}
