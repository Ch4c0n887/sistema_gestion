(function () {
  'use strict';

  var PROTECTED_ROUTES = /router\/request(Motor|Programa|Curso|Lapso)\.php/i;

  function limpiarHtmlError(texto) {
    return String(texto || '')
      .replace(/<[^>]+>/g, ' ')
      .replace(/\s+/g, ' ')
      .trim()
      .slice(0, 400);
  }

  function mostrarAlertaRespuesta(alerta, form) {
    var tipoAlerta = String(alerta.Alerta || 'simple').toLowerCase();
    var titulo = alerta.Titulo || 'Aviso';
    var texto = alerta.Texto || '';
    var icono = alerta.Tipo || 'info';

    if (typeof Swal === 'undefined') {
      alert(titulo + (texto ? '\n\n' + texto : ''));
      if (tipoAlerta === 'recargar') window.location.reload();
      return;
    }

    Swal.fire({
      title: titulo,
      text: texto,
      icon: icono,
      confirmButtonText: 'Aceptar'
    }).then(function () {
      if (tipoAlerta === 'recargar') {
        window.location.reload();
      } else if (tipoAlerta === 'limpiar') {
        form.reset();
        var modal = form.closest('.modal');
        if (modal && window.jQuery) window.jQuery(modal).modal('hide');
        if (typeof window.syncSearchableSelects === 'function') window.syncSearchableSelects();
      } else if (tipoAlerta === 'redireccionar' && alerta.URL) {
        window.location.href = alerta.URL;
      }
    });
  }

  function enviarFormularioProtegido(form, passwordValue) {
    var action = form.getAttribute('action');
    var method = (form.getAttribute('method') || 'POST').toUpperCase();
    var btnSubmit = form.querySelector('button[type="submit"]');

    var reactivados = [];
    form.querySelectorAll('select:disabled').forEach(function (sel) {
      if (sel.value !== '') {
        sel.disabled = false;
        reactivados.push(sel);
      }
    });

    var formData = new FormData(form);
    formData.set('password_confirmacion', passwordValue);

    reactivados.forEach(function (sel) { sel.disabled = true; });
    if (btnSubmit) btnSubmit.disabled = true;

    fetch(action, {
      method: method,
      body: formData,
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    })
      .then(function (response) {
        return response.text().then(function (rawText) {
          try {
            return JSON.parse(rawText);
          } catch (e) {
            console.error('Respuesta no JSON desde ' + action + ' (HTTP ' + response.status + '):', rawText);
            var detalle = limpiarHtmlError(rawText) || ('Respuesta vacía (HTTP ' + response.status + ')');
            throw new Error('[' + action + '] ' + detalle);
          }
        });
      })
      .then(function (data) {
        if (data && data.Tipo === 'success') {
          var modal = form.closest('.modal');
          if (modal && window.jQuery) window.jQuery(modal).modal('hide');
        }
        mostrarAlertaRespuesta(data || {}, form);
      })
      .catch(function (err) {
        mostrarAlertaRespuesta({
          Alerta: 'simple',
          Titulo: 'Error del servidor',
          Texto: err && err.message ? err.message : 'No se pudo procesar la respuesta del servidor.',
          Tipo: 'error'
        }, form);
      })
      .finally(function () {
        if (btnSubmit) btnSubmit.disabled = false;
      });
  }

  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form || form.tagName !== 'FORM') return;

    var action = form.getAttribute('action') || '';
    if (!PROTECTED_ROUTES.test(action)) return;

    event.preventDefault();
    event.stopImmediatePropagation();

    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
      if (typeof form.reportValidity === 'function') form.reportValidity();
      return;
    }

    if (typeof Swal === 'undefined') {
      var pwdPrompt = window.prompt('Por seguridad, ingresa tu contraseña actual para confirmar esta operación:');
      if (!pwdPrompt || !pwdPrompt.trim()) return;
      enviarFormularioProtegido(form, pwdPrompt.trim());
      return;
    }

    if (window.jQuery) window.jQuery(document).off('focusin.bs.modal');

    Swal.fire({
      title: 'Confirmación de Seguridad',
      text: 'Ingresa tu contraseña de usuario para autorizar este cambio y registrarlo en el historial.',
      input: 'password',
      inputPlaceholder: 'Tu contraseña actual',
      inputAttributes: { autocapitalize: 'off', autocorrect: 'off', autocomplete: 'current-password' },
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Confirmar y Guardar',
      cancelButtonText: 'Cancelar',
      confirmButtonColor: '#d19a22',
      cancelButtonColor: '#6c757d',
      preConfirm: function (value) {
        if (!value || !value.trim()) {
          Swal.showValidationMessage('Debes ingresar tu contraseña para continuar.');
          return false;
        }
        return value.trim();
      }
    }).then(function (result) {
      if (!result.isConfirmed || !result.value) return;
      enviarFormularioProtegido(form, result.value);
    });
  }, true);
})();