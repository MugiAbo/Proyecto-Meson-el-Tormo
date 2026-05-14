document.addEventListener('DOMContentLoaded', iniciarAplicacion);

function iniciarAplicacion() {
    activarLogin();
    activarRegistro();
    activarFormularioReserva();
    activarPanelAdmin();
}

function activarLogin() {
    var formulario = document.getElementById('form-login');
    if (formulario == null) {
        return;
    }

    var email = document.getElementById('usuario-login');
    var clave = document.getElementById('clave-login');
    var ayuda = document.getElementById('ayuda-login');

    formulario.addEventListener('submit', function (evento) {
        var correcto = true;

        if (!esEmailValido(email.value)) {
            escribirAyuda(ayuda, 'Debes escribir un correo válido.', 'error');
            correcto = false;
        } else {
            escribirAyuda(ayuda, 'Correo correcto.', 'ok');
        }

        if (clave.value.trim() == '') {
            correcto = false;
        }

        if (!correcto) {
            evento.preventDefault();
        }
    });
}

function activarRegistro() {
    var formulario = document.getElementById('form-registro');
    if (formulario == null) {
        return;
    }

    var email = document.getElementById('email-registro');
    var clave = document.getElementById('clave-registro');
    var repetir = document.getElementById('repetir-clave-registro');
    var estadoEmail = document.getElementById('estado-email');
    var estadoClave = document.getElementById('estado-clave');
    var estadoRepetir = document.getElementById('estado-repetir-clave');

    email.addEventListener('blur', function () {
        if (!esEmailValido(email.value)) {
            escribirAyuda(estadoEmail, 'Debes escribir un correo válido.', 'error');
            return;
        }
        comprobarEmailAjax(email.value, estadoEmail);
    });

    clave.addEventListener('keyup', function () {
        if (clave.value.length < 6) {
            escribirAyuda(estadoClave, 'La contraseña debe tener al menos 6 caracteres.', 'error');
        } else {
            escribirAyuda(estadoClave, 'Contraseña correcta.', 'ok');
        }
    });

    repetir.addEventListener('keyup', function () {
        if (repetir.value == '') {
            escribirAyuda(estadoRepetir, '', '');
        } else if (clave.value != repetir.value) {
            escribirAyuda(estadoRepetir, 'Las contraseñas no coinciden.', 'error');
        } else {
            escribirAyuda(estadoRepetir, 'Las contraseñas coinciden.', 'ok');
        }
    });

    formulario.addEventListener('submit', function (evento) {
        var correcto = true;

        if (!esEmailValido(email.value)) {
            escribirAyuda(estadoEmail, 'Debes escribir un correo válido.', 'error');
            correcto = false;
        }

        if (clave.value.length < 6) {
            escribirAyuda(estadoClave, 'La contraseña debe tener al menos 6 caracteres.', 'error');
            correcto = false;
        }

        if (clave.value != repetir.value) {
            escribirAyuda(estadoRepetir, 'Las contraseñas no coinciden.', 'error');
            correcto = false;
        }

        if (!correcto) {
            evento.preventDefault();
        }
    });
}

function activarFormularioReserva() {
    var formulario = document.getElementById('form-reserva');
    if (formulario == null) {
        return;
    }

    var fecha = document.getElementById('fecha-reserva');
    var hora = document.getElementById('hora-reserva');
    var personas = document.getElementById('personas-reserva');
    var telefono = document.getElementById('telefono-reserva');
    var comentarios = document.getElementById('comentarios-reserva');
    var estadoTelefono = document.getElementById('estado-telefono-reserva');
    var estadoReserva = document.getElementById('estado-reserva-ajax');
    var contador = document.getElementById('contador-comentarios');

    if (comentarios != null && contador != null) {
        contador.textContent = 'Has escrito ' + comentarios.value.length + ' caracteres.';
        comentarios.addEventListener('keyup', function () {
            contador.textContent = 'Has escrito ' + comentarios.value.length + ' caracteres.';
        });
    }

    if (telefono != null && estadoTelefono != null) {
        telefono.addEventListener('keyup', function () {
            if (telefono.value.trim().length < 9) {
                escribirAyuda(estadoTelefono, 'Escribe un teléfono válido.', 'error');
            } else {
                escribirAyuda(estadoTelefono, 'Teléfono correcto.', 'ok');
            }
        });
    }

    function comprobarReserva() {
        if (fecha.value == '' || hora.value == '' || personas.value == '') {
            return;
        }

        var datos = new FormData();
        datos.append('fecha', fecha.value);
        datos.append('hora', hora.value);
        datos.append('personas', personas.value);

        fetch('ajax_comprobar_reserva.php', {
            method: 'POST',
            body: datos
        })
        .then(function (respuesta) {
            return respuesta.json();
        })
        .then(function (datos) {
            if (estadoReserva == null) {
                return;
            }

            estadoReserva.textContent = datos.mensaje;

            if (datos.disponible) {
                estadoReserva.className = 'estado-ajax ok';
            } else {
                estadoReserva.className = 'estado-ajax error';
            }
        })
        .catch(function () {
            if (estadoReserva != null) {
                estadoReserva.textContent = 'No se ha podido comprobar la reserva en este momento.';
                estadoReserva.className = 'estado-ajax error';
            }
        });
    }

    fecha.addEventListener('change', comprobarReserva);
    hora.addEventListener('change', comprobarReserva);
    personas.addEventListener('change', comprobarReserva);

    formulario.addEventListener('submit', function (evento) {
        var correcto = true;

        if (fecha.value == '' || hora.value == '' || personas.value == '' || telefono.value.trim() == '') {
            correcto = false;
        }

        if (telefono.value.trim().length < 9) {
            escribirAyuda(estadoTelefono, 'Escribe un teléfono válido.', 'error');
            correcto = false;
        }

        if (!correcto) {
            evento.preventDefault();
        }
    });
}

function activarPanelAdmin() {
    var textoHistoria = document.getElementById('texto_historia');
    var contadorHistoria = document.getElementById('contador-historia');

    if (textoHistoria != null && contadorHistoria != null) {
        contadorHistoria.textContent = 'Has escrito ' + textoHistoria.value.length + ' caracteres.';
        textoHistoria.addEventListener('keyup', function () {
            contadorHistoria.textContent = 'Has escrito ' + textoHistoria.value.length + ' caracteres.';
        });
    }
}

function comprobarEmailAjax(email, salida) {
    var datos = new FormData();
    datos.append('email', email);

    fetch('ajax_comprobar_email.php', {
        method: 'POST',
        body: datos
    })
    .then(function (respuesta) {
        return respuesta.json();
    })
    .then(function (datos) {
        if (datos.disponible) {
            escribirAyuda(salida, datos.mensaje, 'ok');
        } else {
            escribirAyuda(salida, datos.mensaje, 'error');
        }
    })
    .catch(function () {
        escribirAyuda(salida, 'No se ha podido comprobar el correo.', 'error');
    });
}

function esEmailValido(email) {
    var expresion = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return expresion.test(email);
}

function escribirAyuda(elemento, mensaje, tipo) {
    if (elemento == null) {
        return;
    }

    elemento.textContent = mensaje;

    if (tipo == 'ok') {
        elemento.className = 'ayuda-campo ok';
    } else if (tipo == 'error') {
        elemento.className = 'ayuda-campo error';
    } else {
        elemento.className = 'ayuda-campo';
    }
}
