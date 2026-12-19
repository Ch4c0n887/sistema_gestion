(function () {
  'use strict';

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