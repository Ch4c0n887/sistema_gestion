(function () {
  'use strict';

  /* Tema SweetAlert2 consolidado en views/assets/css/style.css */

  const RUTAS_PROTEGIDAS_PASSWORD = /router\/request(Motor|Programa|Curso|Lapso)\.php/i;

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

  function alertas_ajax(alerta, form) {
    if (!alerta || typeof alerta !== 'object') return;

    const tipoAlerta = String(alerta.Alerta || 'simple').toLowerCase();
    const titulo = alerta.Titulo || 'Aviso';
    const texto = alerta.Texto || '';
    const icono = alerta.Tipo || 'info';

    if (typeof Swal === 'undefined') {
      alert(titulo + (texto ? '\n\n' + texto : ''));
      if (tipoAlerta === 'recargar') {
        if (typeof window.sgRefrescarEnSitio === 'function') {
          window.sgRefrescarEnSitio(form);
        } else {
          window.location.reload();
        }
      } else if (tipoAlerta === 'redireccionar' && alerta.URL) {
        window.location.href = alerta.URL;
      }
      return;
    }

    if (tipoAlerta === 'simple') {
      Swal.fire(crearConfigSwalSistema({
        title: titulo,
        text: texto,
        icon: icono,
        confirmButtonText: 'Aceptar'
      }));
    } else if (tipoAlerta === 'recargar') {
      const esBackup = !!(form && form.querySelector && form.querySelector('input[name="importarBackup"]'));
      if (!esBackup && typeof window.sgRefrescarEnSitio === 'function') {
        window.sgRefrescarEnSitio(form);
      }

      Swal.fire(crearConfigSwalSistema({
        title: titulo,
        text: texto,
        icon: icono,
        confirmButtonText: 'Aceptar'
      })).then(function () {
        if (esBackup || typeof window.sgRefrescarEnSitio !== 'function') {
          window.location.reload();
        }
      });
    } else if (tipoAlerta === 'limpiar') {
      if (typeof window.sgRefrescarEnSitio === 'function') {
        window.sgRefrescarEnSitio(form);
      }
      Swal.fire(crearConfigSwalSistema({
        title: titulo,
        text: texto,
        icon: icono,
        confirmButtonText: 'Aceptar'
      })).then(function () {
        if (form && typeof form.reset === 'function') {
          form.reset();
          const modal = form.closest('.modal');
          if (modal && window.jQuery) {
            window.jQuery(modal).modal('hide');
          }
        } else {
          const primerForm = document.querySelector('.FormularioAjax');
          if (primerForm) primerForm.reset();
        }
        if (typeof window.syncSearchableSelects === 'function') {
          window.syncSearchableSelects();
        }
      });
    } else if (tipoAlerta === 'redireccionar') {
      if (alerta.Titulo || alerta.Texto) {
        Swal.fire(crearConfigSwalSistema({
          title: titulo,
          text: texto,
          icon: icono,
          confirmButtonText: 'Aceptar'
        })).then(function () {
          if (alerta.URL) window.location.href = alerta.URL;
        });
      } else if (alerta.URL) {
        window.location.href = alerta.URL;
      }
    }
  }

  function ejecutarEnvioAjax(form, passwordValue) {
    const action = form.getAttribute('action') || '';
    const method = (form.getAttribute('method') || 'POST').toUpperCase();
    const btnSubmit = form.querySelector('button[type="submit"]');

    const reactivados = [];
    form.querySelectorAll('select:disabled').forEach(function (sel) {
      if (sel.value !== '') {
        sel.disabled = false;
        reactivados.push(sel);
      }
    });

    const data = new FormData(form);
    if (typeof passwordValue === 'string') {
      data.set('password_confirmacion', passwordValue);
    }

    reactivados.forEach(function (sel) { sel.disabled = true; });
    if (btnSubmit) {
      btnSubmit.disabled = true;
      btnSubmit.classList.add('sg-btn-saving');
    }

    fetch(action, {
      method: method,
      mode: 'same-origin',
      cache: 'no-cache',
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: data
    })
      .then(function (respuesta) {
        return respuesta.text().then(function (texto) {
          try {
            return JSON.parse(texto);
          } catch (err) {
            console.error('Respuesta no JSON desde ' + action + ' (HTTP ' + respuesta.status + '):', texto);
            const detalle = limpiarHtmlError(texto) || ('Respuesta vacía del servidor (HTTP ' + respuesta.status + ')');
            throw new Error('[' + action + '] ' + detalle);
          }
        });
      })
      .then(function (respuesta) {
        if (respuesta && respuesta.Tipo === 'success') {
          const modal = form.closest('.modal');
          if (modal && window.jQuery) {
            window.jQuery(modal).modal('hide');
          }
        }
        alertas_ajax(respuesta, form);
      })
      .catch(function (err) {
        alertas_ajax({
          Alerta: 'simple',
          Titulo: 'Error de respuesta',
          Texto: err && err.message ? err.message : 'No se pudo procesar la solicitud.',
          Tipo: 'error'
        }, form);
      })
      .finally(function () {
        if (btnSubmit) {
          btnSubmit.disabled = false;
          btnSubmit.classList.remove('sg-btn-saving');
        }
      });
  }

  function manejarEnvioFormulario(event) {
    const form = event.target;
    if (!form || form.tagName !== 'FORM') return;

    const action = form.getAttribute('action') || '';
    const esProtegida = RUTAS_PROTEGIDAS_PASSWORD.test(action);
    const esFormularioAjax = form.classList.contains('FormularioAjax');

    if (!esFormularioAjax && !esProtegida) return;

    event.preventDefault();
    event.stopImmediatePropagation();

    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
      if (typeof form.reportValidity === 'function') form.reportValidity();
      return;
    }

    if (esProtegida) {
      if (typeof Swal === 'undefined') {
        const pwdPrompt = window.prompt('Por seguridad, ingresa tu contraseña actual para confirmar esta operación:');
        if (!pwdPrompt || !pwdPrompt.trim()) return;
        ejecutarEnvioAjax(form, pwdPrompt.trim());
        return;
      }

      if (window.jQuery) window.jQuery(document).off('focusin.bs.modal');

      Swal.fire(crearConfigSwalSistema({
        title: 'Confirmación de Seguridad',
        text: 'Ingresa tu contraseña de usuario para autorizar este cambio y registrarlo en el historial.',
        input: 'password',
        inputPlaceholder: 'Tu contraseña actual',
        inputAttributes: { autocapitalize: 'off', autocorrect: 'off', autocomplete: 'current-password' },
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Confirmar y Guardar',
        cancelButtonText: 'Cancelar',
        preConfirm: function (value) {
          if (!value || !value.trim()) {
            Swal.showValidationMessage('Debes ingresar tu contraseña para continuar.');
            return false;
          }
          return value.trim();
        }
      })).then(function (result) {
        if (!result.isConfirmed || !result.value) return;
        ejecutarEnvioAjax(form, result.value);
      });
      return;
    }

    const tipo = form.getAttribute('data-form');
    if (tipo === 'load') {
      ejecutarEnvioAjax(form);
      return;
    }

    let titulo_alerta = '¿Confirmar acción?';
    let texto_alerta = '¿Deseas realizar la operación solicitada?';
    let texto_boton = 'Continuar';
    let icono_alerta = 'question';

    if (tipo === 'save') {
      titulo_alerta = '¿Guardar registro?';
      texto_alerta = 'Los datos quedarán guardados en el sistema.';
      texto_boton = 'Guardar';
    } else if (tipo === 'delete') {
      titulo_alerta = '¿Eliminar registro?';
      texto_alerta = 'Los datos serán eliminados completamente del sistema.';
      texto_boton = 'Eliminar';
      icono_alerta = 'warning';
    } else if (tipo === 'update') {
      titulo_alerta = '¿Actualizar registro?';
      texto_alerta = 'Los datos del sistema serán actualizados.';
      texto_boton = 'Actualizar';
    } else if (tipo === 'search') {
      titulo_alerta = '¿Limpiar búsqueda?';
      texto_alerta = 'Se eliminará el término de búsqueda y tendrás que escribir uno nuevo.';
      texto_boton = 'Limpiar';
    } else {
      titulo_alerta = '¿Estás seguro?';
    }

    if (typeof Swal === 'undefined') {
      if (window.confirm(titulo_alerta + '\n\n' + texto_alerta)) {
        ejecutarEnvioAjax(form);
      }
      return;
    }

    Swal.fire(crearConfigSwalSistema({
      title: titulo_alerta,
      text: texto_alerta,
      icon: icono_alerta,
      showCancelButton: true,
      confirmButtonText: texto_boton,
      cancelButtonText: 'Cancelar',
      reverseButtons: false
    })).then(function (result) {
      if (result.isConfirmed || result.value) {
        ejecutarEnvioAjax(form);
      }
    });
  }

  document.addEventListener('submit', manejarEnvioFormulario, true);

  window.crearConfigSwalSistema = crearConfigSwalSistema;
  window.alertas_ajax = alertas_ajax;
})();