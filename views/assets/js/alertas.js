const formularios_ajax = document.querySelectorAll(".FormularioAjax");
const rutas_protegidas_password = /router\/request(Motor|Programa|Curso|Lapso)\.php/i;

function limpiarHtmlError(texto) {
return String(texto || '')
.replace(/<[^>]+>/g, ' ')
.replace(/\s+/g, ' ')
.trim()
.slice(0, 400);
}

function enviar_formulario_ajax(e){
const form = this;
const action = form.getAttribute("action") || "";

if (rutas_protegidas_password.test(action)) {
return;
}

e.preventDefault();

let data = new FormData(form);
let method = form.getAttribute("method") || "POST";
let tipo = form.getAttribute("data-form");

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
Swal.fire({
title: 'Error de respuesta',
text: err && err.message ? err.message : 'No se pudo procesar la solicitud.',
icon: 'error',
confirmButtonText: 'Aceptar'
});
});
};

if(tipo === "load"){
ejecutarFetch();
} else {
let texto_alerta;

if(tipo === "save"){
texto_alerta = "Los datos quedarán guardados en el sistema";
} else if(tipo === "delete"){
texto_alerta = "Los datos serán eliminados completamente del sistema";
} else if(tipo === "update"){
texto_alerta = "Los datos del sistema serán actualizados";
} else if(tipo === "search"){
texto_alerta = "Se eliminará el término de búsqueda y tendrás que escribir uno nuevo";
} else {
texto_alerta = "Quieres realizar la operación solicitada";
}

Swal.fire({
title: '¿Estás seguro?',
text: texto_alerta,
icon: 'question',
showCancelButton: true,
confirmButtonText: 'Aceptar',
cancelButtonText: 'Cancelar'
}).then((result) => {
if(result.isConfirmed || result.value){
ejecutarFetch();
}
});
}
}

formularios_ajax.forEach(formulario => {
formulario.addEventListener("submit", enviar_formulario_ajax);
});

function alertas_ajax(alerta, form){
if(!alerta || typeof alerta !== 'object') return;

if(alerta.Alerta === "simple"){
Swal.fire({
title: alerta.Titulo,
text: alerta.Texto,
icon: alerta.Tipo,
confirmButtonText: 'Aceptar'
});
} else if(alerta.Alerta === "recargar"){
Swal.fire({
title: alerta.Titulo,
text: alerta.Texto,
icon: alerta.Tipo,
confirmButtonText: 'Aceptar'
}).then((result) => {
if(result.isConfirmed || result.value){
location.reload();
}
});
} else if(alerta.Alerta === "limpiar"){
Swal.fire({
title: alerta.Titulo,
text: alerta.Texto,
icon: alerta.Tipo,
confirmButtonText: 'Aceptar'
}).then((result) => {
if(result.isConfirmed || result.value){
if (form && typeof form.reset === 'function') {
form.reset();
} else {
const primerForm = document.querySelector(".FormularioAjax");
if (primerForm) primerForm.reset();
}
if (typeof window.syncSearchableSelects === 'function') {
window.syncSearchableSelects();
}
}
});
} else if(alerta.Alerta === "redireccionar"){
window.location.href = alerta.URL;
}
}