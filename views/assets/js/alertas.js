(function aplicarTemaAlertasSistema() {
if (document.getElementById('swal-sistema-theme')) return;
const style = document.createElement('style');
style.id = 'swal-sistema-theme';
style.textContent = `
.swal2-popup {
background: #FCF8EE !important;
color: #2c3e50 !important;
border: 1px solid #E6DEC8 !important;
border-top: 4px solid #f6c23e !important;
border-radius: 12px !important;
box-shadow: 0 12px 30px rgba(44, 62, 80, 0.16) !important;
padding: 1.5rem 1.4rem 1.4rem !important;
}
.swal2-title {
color: #2c3e50 !important;
font-weight: 700 !important;
font-size: 1.3rem !important;
}
.swal2-html-container {
color: #5c6570 !important;
font-size: 0.94rem !important;
line-height: 1.45 !important;
}
.swal2-actions {
gap: 10px !important;
}
.swal2-styled.swal2-confirm {
background-color: #f6c23e !important;
color: #1f2d3d !important;
font-weight: 700 !important;
border: 1px solid #e0ad2b !important;
border-radius: 8px !important;
padding: 9px 22px !important;
box-shadow: 0 2px 6px rgba(209, 154, 34, 0.28) !important;
}
.swal2-styled.swal2-confirm:hover {
background-color: #e6b12e !important;
}
.swal2-styled.swal2-confirm:focus {
box-shadow: 0 0 0 3px rgba(246, 194, 62, 0.35) !important;
}
.swal2-styled.swal2-cancel {
background-color: #F3EAD3 !important;
color: #2c3e50 !important;
font-weight: 600 !important;
border: 1px solid #DFD6BE !important;
border-radius: 8px !important;
padding: 9px 22px !important;
}
.swal2-styled.swal2-cancel:hover {
background-color: #EAE0C5 !important;
}
.swal2-icon.swal2-question {
border-color: #d19a22 !important;
color: #d19a22 !important;
}
.swal2-icon.swal2-warning {
border-color: #e0a800 !important;
color: #d19a22 !important;
}
.swal2-input {
background-color: #F9F3E3 !important;
border: 1.5px solid #DFD6BE !important;
border-radius: 8px !important;
color: #2c3e50 !important;
}
.swal2-input:focus {
background-color: #FFFFFF !important;
border-color: #f6c23e !important;
box-shadow: 0 0 0 3px rgba(246, 194, 62, 0.22) !important;
}
.swal2-validation-message {
background: #F9EED2 !important;
color: #8a5a00 !important;
border-radius: 6px !important;
}
.swal2-popup select.swal2-select[style*="display: none"] + *,
.swal2-popup .searchable-select,
.swal2-popup .searchable-select-wrapper,
.swal2-popup .custom-select-search,
.swal2-popup .select2-container {
display: none !important;
}
`;
document.head.appendChild(style);
})();

const formularios_ajax = document.querySelectorAll(".FormularioAjax");
const rutas_protegidas_password = /router\/request(Motor|Programa|Curso|Lapso)\.php/i;

function limpiarHtmlError(texto) {
return String(texto || '')
.replace(/<[^>]+>/g, ' ')
.replace(/\s+/g, ' ')
.trim()
.slice(0, 400);
}

function crearConfigSwalSistema(opciones) {
return Object.assign({
background: '#FCF8EE',
color: '#2c3e50',
confirmButtonColor: '#f6c23e',
cancelButtonColor: '#F3EAD3',
confirmButtonText: 'Aceptar',
cancelButtonText: 'Cancelar',
buttonsStyling: true
}, opciones);
}

function enviar_formulario_ajax(e) {
const form = this;
const action = form.getAttribute("action") || "";

if (rutas_protegidas_password.test(action)) {
return;
}

e.preventDefault();

let data = new FormData(form);
let method = form.getAttribute("method") || "POST";
let tipo = form.getAttribute("data-form");
const btnSubmit = form.querySelector('button[type="submit"]');

let config = {
method: method,
mode: 'same-origin',
cache: 'no-cache',
credentials: 'same-origin',
headers: {
'X-Requested-With': 'XMLHttpRequest'
},
body: data
};

const ejecutarFetch = () => {
if (btnSubmit) btnSubmit.disabled = true;

fetch(action, config)
.then(respuesta => respuesta.text().then(texto => {
try {
return JSON.parse(texto);
} catch (err) {
console.error("Respuesta no JSON desde " + action + " (HTTP " + respuesta.status + "):", texto);
const detalle = limpiarHtmlError(texto) || ("Respuesta vacía del servidor (HTTP " + respuesta.status + ")");
throw new Error("[" + action + "] " + detalle);
}
}))
.then(respuesta => alertas_ajax(respuesta, form))
.catch(err => {
Swal.fire(crearConfigSwalSistema({
title: 'Error de respuesta',
text: err && err.message ? err.message : 'No se pudo procesar la solicitud.',
icon: 'error',
confirmButtonText: 'Aceptar'
}));
})
.finally(() => {
if (btnSubmit) btnSubmit.disabled = false;
});
};

if (tipo === "load") {
ejecutarFetch();
} else {
let titulo_alerta = '¿Confirmar acción?';
let texto_alerta;
let texto_boton = 'Aceptar';
let icono_alerta = 'question';

if (tipo === "save") {
titulo_alerta = '¿Guardar registro?';
texto_alerta = "Los datos quedarán guardados en el sistema.";
texto_boton = 'Guardar';
} else if (tipo === "delete") {
titulo_alerta = '¿Eliminar registro?';
texto_alerta = "Los datos serán eliminados completamente del sistema.";
texto_boton = 'Eliminar';
icono_alerta = 'warning';
} else if (tipo === "update") {
titulo_alerta = '¿Actualizar registro?';
texto_alerta = "Los datos del sistema serán actualizados.";
texto_boton = 'Actualizar';
} else if (tipo === "search") {
titulo_alerta = '¿Limpiar búsqueda?';
texto_alerta = "Se eliminará el término de búsqueda y tendrás que escribir uno nuevo.";
texto_boton = 'Limpiar';
} else {
titulo_alerta = '¿Estás seguro?';
texto_alerta = "¿Deseas realizar la operación solicitada?";
texto_boton = 'Continuar';
}

Swal.fire(crearConfigSwalSistema({
title: titulo_alerta,
text: texto_alerta,
icon: icono_alerta,
showCancelButton: true,
confirmButtonText: texto_boton,
cancelButtonText: 'Cancelar',
reverseButtons: false
})).then((result) => {
if (result.isConfirmed || result.value) {
ejecutarFetch();
}
});
}
}

formularios_ajax.forEach(formulario => {
formulario.addEventListener("submit", enviar_formulario_ajax);
});

function alertas_ajax(alerta, form) {
if (!alerta || typeof alerta !== 'object') return;

if (alerta.Alerta === "simple") {
Swal.fire(crearConfigSwalSistema({
title: alerta.Titulo,
text: alerta.Texto,
icon: alerta.Tipo,
confirmButtonText: 'Aceptar'
}));
} else if (alerta.Alerta === "recargar") {
Swal.fire(crearConfigSwalSistema({
title: alerta.Titulo,
text: alerta.Texto,
icon: alerta.Tipo,
confirmButtonText: 'Aceptar'
})).then((result) => {
if (result.isConfirmed || result.value) {
location.reload();
}
});
} else if (alerta.Alerta === "limpiar") {
Swal.fire(crearConfigSwalSistema({
title: alerta.Titulo,
text: alerta.Texto,
icon: alerta.Tipo,
confirmButtonText: 'Aceptar'
})).then((result) => {
if (result.isConfirmed || result.value) {
if (form && typeof form.reset === 'function') {
form.reset();
const modal = form.closest('.modal');
if (modal && window.jQuery) {
window.jQuery(modal).modal('hide');
}
} else {
const primerForm = document.querySelector(".FormularioAjax");
if (primerForm) primerForm.reset();
}
if (typeof window.syncSearchableSelects === 'function') {
window.syncSearchableSelects();
}
}
});
} else if (alerta.Alerta === "redireccionar") {
if (alerta.Titulo || alerta.Texto) {
Swal.fire(crearConfigSwalSistema({
title: alerta.Titulo || 'Aviso',
text: alerta.Texto || '',
icon: alerta.Tipo || 'info',
confirmButtonText: 'Aceptar'
})).then(() => {
window.location.href = alerta.URL;
});
} else {
window.location.href = alerta.URL;
}
}
}