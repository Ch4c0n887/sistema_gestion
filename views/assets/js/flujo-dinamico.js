/* ==========================================================================
   FLUJO DINÁMICO FLUIDO + ACTUALIZACIÓN IN-PLACE SIN RECARGA NI SALTOS
   Sistema de Gestión Académica - Amalia Morandi
   ========================================================================== */
(function () {
  'use strict';

  if (window.__sgFlujoDinamicoActivo) return;
  window.__sgFlujoDinamicoActivo = true;

  var refreshInFlight = false;
  var refreshQueued = false;
  var lastQueuedForm = null;

  // --------------------------------------------------------------------------
  // 1. Estilos de carga fluida inicial e imágenes naturales (sin saltos)
  // --------------------------------------------------------------------------
  (function inyectarEstilosFlujo() {
    if (document.getElementById('sg-flujo-dinamico-style')) return;
    var style = document.createElement('style');
    style.id = 'sg-flujo-dinamico-style';
    style.textContent = [
      '@keyframes sgFadeSlideIn {',
      '  from { opacity: 0; transform: translateY(6px); }',
      '  to   { opacity: 1; transform: translateY(0); }',
      '}',
      '.content-wrapper > .main-panel, .content-wrapper > .dash-wrapper, .dash-wrapper > .welcome-banner, .dash-wrapper > .dash-card, .dash-wrapper > .row {',
      '  animation: sgFadeSlideIn 240ms cubic-bezier(0.22, 1, 0.36, 1) both;',
      '}',
      'img.sg-img-pending {',
      '  opacity: 0;',
      '  transition: opacity 260ms ease;',
      '}',
      'img.sg-img-ready {',
      '  opacity: 1;',
      '  transition: opacity 260ms ease;',
      '}',
      '.tab-content > .tab-pane.active {',
      '  animation: sgFadeSlideIn 180ms cubic-bezier(0.22, 1, 0.36, 1) both;',
      '}',
      '.sg-btn-saving {',
      '  opacity: 0.72 !important;',
      '  pointer-events: none;',
      '  transition: opacity 120ms ease;',
      '}',
      '@media (prefers-reduced-motion: reduce) {',
      '  .content-wrapper > .main-panel, .content-wrapper > .dash-wrapper, .dash-wrapper > .welcome-banner, .dash-wrapper > .dash-card, .dash-wrapper > .row, .tab-content > .tab-pane.active {',
      '    animation: none !important;',
      '  }',
      '  img.sg-img-pending, img.sg-img-ready { opacity: 1 !important; transition: none !important; }',
      '}'
    ].join('\n');
    document.head.appendChild(style);
  })();

  // --------------------------------------------------------------------------
  // 2. Carga natural de imágenes (las que ya están en caché nunca se ocultan)
  // --------------------------------------------------------------------------
  function prepararImagenesNaturales(scope) {
    var root = scope || document;
    var imgs = root.querySelectorAll('img');
    Array.prototype.forEach.call(imgs, function (img) {
      if (img.dataset.sgImgInit === '1') return;
      img.dataset.sgImgInit = '1';

      if (img.complete && img.naturalWidth > 0) {
        return;
      }

      img.classList.add('sg-img-pending');
      var mostrar = function () {
        img.classList.remove('sg-img-pending');
        img.classList.add('sg-img-ready');
      };
      img.addEventListener('load', mostrar, { once: true });
      img.addEventListener('error', mostrar, { once: true });

      setTimeout(function () {
        if (img.complete) mostrar();
      }, 350);
    });
  }

  // --------------------------------------------------------------------------
  // 3. Helpers de estado de UI (no perder pestaña, scroll, filtros ni selects)
  // --------------------------------------------------------------------------
  function getMainContainer(doc) {
    var root = doc || document;
    return root.getElementById('app-pjax-container')
      || root.querySelector('.page-body-wrapper > .main-panel > .content-wrapper')
      || root.querySelector('.main-panel > .content-wrapper');
  }

  function normHtml(str) {
    return String(str || '').replace(/\s+/g, ' ').trim();
  }

  function isClientWidget(node) {
    return !!(node && node.nodeType === 1 && (
      node.classList.contains('ss-wrapper') ||
      node.classList.contains('select2-container') ||
      node.classList.contains('tooltip')
    ));
  }

  function isUserFilterInput(el) {
    if (!el || el.nodeType !== 1) return false;
    var tag = el.tagName;
    if (tag === 'INPUT') {
      var t = (el.type || '').toLowerCase();
      if (t === 'hidden') return false;
      return true;
    }
    if (tag === 'TEXTAREA') return true;
    return false;
  }

  function getOptionSignature(sel) {
    return Array.prototype.map.call(sel.options, function (opt) {
      return opt.value + '::' + opt.textContent.trim() + '::' + (opt.disabled ? '1' : '0');
    }).join('|');
  }

  function syncAttributesSafe(curEl, newEl) {
    var tag = curEl.tagName;
    var isTabLink = curEl.matches && curEl.matches('[data-toggle="tab"], [data-bs-toggle="tab"]');
    var isTabPane = curEl.classList && curEl.classList.contains('tab-pane');
    var isCollapse = curEl.classList && curEl.classList.contains('collapse');
    var isModal = curEl.classList && curEl.classList.contains('modal');

    var keepClasses = [];
    ['active', 'show', 'collapsing', 'ss-native-hidden', 'sg-img-ready', 'sg-img-pending', 'was-validated'].forEach(function (cls) {
      if (curEl.classList.contains(cls)) {
        if (
          cls === 'ss-native-hidden' ||
          cls === 'sg-img-ready' ||
          cls === 'sg-img-pending' ||
          cls === 'was-validated' ||
          (isTabLink && cls === 'active') ||
          (isTabPane && (cls === 'active' || cls === 'show')) ||
          (isCollapse && (cls === 'show' || cls === 'collapsing')) ||
          (isModal && cls === 'show')
        ) {
          keepClasses.push(cls);
        }
      }
    });

    var skipAttrs = {
      'data-searchable-init': 1,
      'data-sg-img-init': 1,
      'aria-selected': isTabLink ? 1 : 0,
      'aria-expanded': (isTabLink || isCollapse) ? 1 : 0,
      'aria-hidden': isModal ? 1 : 0,
      'style': (isModal || isCollapse || curEl.classList.contains('ss-native-hidden')) ? 1 : 0,
      'tabindex': curEl.classList.contains('ss-native-hidden') ? 1 : 0
    };

    var esHiddenInput = (tag === 'INPUT' && (curEl.type || '').toLowerCase() === 'hidden');
    if (isUserFilterInput(curEl)) {
      skipAttrs['value'] = 1;
      skipAttrs['checked'] = 1;
    }

    if (tag === 'IMG' && curEl.getAttribute('src') === newEl.getAttribute('src')) {
      skipAttrs['src'] = 1;
    }

    Array.prototype.slice.call(curEl.attributes).forEach(function (attr) {
      var name = attr.name;
      if (skipAttrs[name]) return;
      if (!newEl.hasAttribute(name)) {
        curEl.removeAttribute(name);
      }
    });

    Array.prototype.slice.call(newEl.attributes).forEach(function (attr) {
      var name = attr.name;
      if (skipAttrs[name]) return;
      if (name === 'class') {
        var newCls = attr.value;
        if (curEl.getAttribute('class') !== newCls) {
          curEl.setAttribute('class', newCls);
        }
        return;
      }
      if (curEl.getAttribute(name) !== attr.value) {
        curEl.setAttribute(name, attr.value);
      }
    });

    keepClasses.forEach(function (cls) {
      curEl.classList.add(cls);
    });
    if (isTabLink && !keepClasses.includes('active')) {
      curEl.classList.remove('active');
    }
    if (isTabPane) {
      if (!keepClasses.includes('active')) curEl.classList.remove('active');
      if (!keepClasses.includes('show')) curEl.classList.remove('show');
    }

    // Sincronizar .value en inputs ocultos (clave para estado_actual al volver a pulsar Activar/Desactivar)
    if (esHiddenInput) {
      var newVal = newEl.getAttribute('value');
      if (newVal === null) newVal = '';
      if (curEl.value !== newVal) {
        curEl.value = newVal;
      }
    }
  }

  function morphSelectElement(curSel, newSel) {
    syncAttributesSafe(curSel, newSel);

    if (newSel.options.length <= 1 && curSel.options.length > 1) {
      return;
    }

    if (getOptionSignature(curSel) !== getOptionSignature(newSel)) {
      var prevVal = curSel.value;
      curSel.innerHTML = newSel.innerHTML;
      if (prevVal !== '' && Array.prototype.some.call(curSel.options, function (o) { return o.value === prevVal; })) {
        curSel.value = prevVal;
      }
    }
  }

  function morphTableElement(curTable, newTable) {
    var usaDataTable = !!(window.jQuery && window.jQuery.fn && window.jQuery.fn.DataTable && window.jQuery.fn.DataTable.isDataTable(curTable));
    var dtPage = 0;
    var dtSearch = '';
    var dtOpts = null;

    if (usaDataTable) {
      try {
        var dtPrev = window.jQuery(curTable).DataTable();
        dtPage = dtPrev.page();
        dtSearch = dtPrev.search();
        dtOpts = dtPrev.init ? Object.assign({}, dtPrev.init()) : null;
        dtPrev.destroy();
      } catch (e) {
        usaDataTable = false;
      }
    }

    var curTbody = curTable.tBodies && curTable.tBodies[0];
    var newTbody = newTable.tBodies && newTable.tBodies[0];

    if (curTbody && newTbody) {
      var curRowsClone = curTbody.cloneNode(true);
      curRowsClone.querySelectorAll('tr').forEach(function (tr) {
        if (tr.style && tr.style.display === 'none') tr.style.display = '';
        tr.hidden = false;
      });
      if (normHtml(curRowsClone.innerHTML) !== normHtml(newTbody.innerHTML)) {
        curTbody.innerHTML = newTbody.innerHTML;
      }
    } else {
      morphChildren(curTable, newTable);
    }

    if (usaDataTable) {
      try {
        var dtNew = dtOpts ? window.jQuery(curTable).DataTable(dtOpts) : window.jQuery(curTable).DataTable();
        if (dtSearch) dtNew.search(dtSearch);
        if (dtPage > 0) dtNew.page(dtPage);
        dtNew.draw(false);
      } catch (e) {}
    }
  }

  function morphChildren(curParent, newParent) {
    var curNodes = [];
    Array.prototype.forEach.call(curParent.childNodes, function (n) {
      if (isClientWidget(n)) return;
      if (n.nodeType === 1 && n.tagName === 'SCRIPT') return;
      curNodes.push(n);
    });

    var newNodes = [];
    Array.prototype.forEach.call(newParent.childNodes, function (n) {
      if (n.nodeType === 1 && n.tagName === 'SCRIPT') return;
      newNodes.push(n);
    });

    var maxLen = Math.max(curNodes.length, newNodes.length);
    for (var i = 0; i < maxLen; i++) {
      var curNode = curNodes[i];
      var newNode = newNodes[i];

      if (!newNode) {
        if (curNode && curNode.parentNode === curParent) {
          curParent.removeChild(curNode);
        }
        continue;
      }

      if (!curNode) {
        curParent.appendChild(document.importNode(newNode, true));
        continue;
      }

      if (curNode.nodeType !== newNode.nodeType) {
        curParent.replaceChild(document.importNode(newNode, true), curNode);
        continue;
      }

      if (curNode.nodeType === 3) {
        if (curNode.nodeValue !== newNode.nodeValue) {
          curNode.nodeValue = newNode.nodeValue;
        }
        continue;
      }

      if (curNode.nodeType !== 1) {
        continue;
      }

      if (curNode.tagName !== newNode.tagName || (curNode.id !== newNode.id && (curNode.id || newNode.id))) {
        curParent.replaceChild(document.importNode(newNode, true), curNode);
        continue;
      }

      if (curNode.id && (curNode.classList.contains('dash-badge-pill') || curNode.id.indexOf('total-') === 0)) {
        var newTxt = newNode.textContent.trim();
        var curTxt = curNode.textContent.trim();
        if (/^0\s+\S+/.test(newTxt) && !/^0\s+\S+/.test(curTxt)) {
          continue;
        }
      }

      if (curNode.tagName === 'SELECT') {
        morphSelectElement(curNode, newNode);
        continue;
      }
      if (curNode.tagName === 'TABLE') {
        morphTableElement(curNode, newNode);
        continue;
      }
      if (curNode.tagName === 'IMG' || curNode.tagName === 'TEXTAREA') {
        syncAttributesSafe(curNode, newNode);
        continue;
      }

      syncAttributesSafe(curNode, newNode);
      morphChildren(curNode, newNode);
    }
  }

  function limpiarFormularioSiFueCreacion(form) {
    if (!form || form.tagName !== 'FORM') return;
    var tipo = (form.getAttribute('data-form') || '').toLowerCase();
    var dentroModal = !!form.closest('.modal');
    var esAccionTabla = !!(
      form.closest('table') ||
      form.querySelector('input[name*="cambiarEstado"], input[name*="status"], input[name*="desactivar"], input[name*="habilitar"], input[name*="archivar"], input[name*="migrar"]')
    );

    if (tipo === 'save' && !dentroModal && !esAccionTabla) {
      try { form.reset(); } catch (e) {}

      var estBanner = form.querySelector('#est-found-banner');
      if (estBanner) estBanner.style.display = 'none';
      var codEst = form.querySelector('#p-cod-estudiante');
      if (codEst) codEst.value = '';
      form.querySelectorAll('[id^="info-verificacion-curso-"]').forEach(function (el) {
        el.classList.add('dash-hidden');
      });
      var bloque2 = form.querySelector('#bloque-segundo-curso');
      if (bloque2) bloque2.classList.add('dash-hidden');
    }
  }

  function reaplicarFiltrosYContadores(container) {
    try {
      Object.keys(window).forEach(function (k) {
        if (/^actualizarContador/i.test(k) && typeof window[k] === 'function') {
          window[k]();
        }
      });
    } catch (e) {}

    container.querySelectorAll('input[type="search"], input[id^="buscar-"], input[data-table-search]').forEach(function (inp) {
      if (inp.value && inp.value.trim() !== '') {
        inp.dispatchEvent(new Event('input', { bubbles: true }));
      }
    });

    if (typeof window.aplicarFiltrosInscritos === 'function') {
      try { window.aplicarFiltrosInscritos(); } catch (e) {}
    }

    if (typeof window.initAllSearchableSelects === 'function') {
      try { window.initAllSearchableSelects(container); } catch (e) {}
    }
    if (typeof window.syncSearchableSelects === 'function') {
      try { window.syncSearchableSelects(); } catch (e) {}
    }
  }

  function actualizarNavbarPerfil(newDoc) {
    var nuevaNavImg = newDoc.querySelector('.navbar .nav-profile-img img');
    var curNavImg = document.querySelector('.navbar .nav-profile-img img');
    if (nuevaNavImg && curNavImg && curNavImg.getAttribute('src') !== nuevaNavImg.getAttribute('src')) {
      curNavImg.setAttribute('src', nuevaNavImg.getAttribute('src'));
    }
  }

  // --------------------------------------------------------------------------
  // 4. Actualización totalmente silenciosa e in-place (sin recargar ni mover)
  // --------------------------------------------------------------------------
  function refrescarEnElMismoSitio(form) {
    if (form && form.querySelector && form.querySelector('input[name="importarBackup"]')) {
      window.location.reload();
      return Promise.resolve(false);
    }

    if (refreshInFlight) {
      refreshQueued = true;
      lastQueuedForm = form || null;
      return Promise.resolve(true);
    }

    var container = getMainContainer(document);
    if (!container) {
      window.location.reload();
      return Promise.resolve(false);
    }

    refreshInFlight = true;

    return window.fetch(window.location.href, {
      method: 'GET',
      credentials: 'same-origin',
      cache: 'no-store',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-SG-SilentRefresh': '1',
        'Cache-Control': 'no-cache, no-store',
        'Pragma': 'no-cache',
        'Accept': 'text/html'
      }
    }).then(function (resp) {
      if (!resp.ok) throw new Error('HTTP ' + resp.status);
      var finalUrl = (resp.url || '').toLowerCase();
      if (finalUrl.indexOf('/login') !== -1 || finalUrl.indexOf('/recovery') !== -1) {
        window.location.href = resp.url;
        return false;
      }
      return resp.text().then(function (html) {
        var parser = new DOMParser();
        var newDoc = parser.parseFromString(html, 'text/html');
        var newContainer = getMainContainer(newDoc);
        if (!newContainer) {
          return false;
        }

        var scrollX = window.scrollX || window.pageXOffset || 0;
        var scrollY = window.scrollY || window.pageYOffset || 0;

        morphChildren(container, newContainer);
        limpiarFormularioSiFueCreacion(form);
        actualizarNavbarPerfil(newDoc);
        reaplicarFiltrosYContadores(container);
        prepararImagenesNaturales(container);

        window.scrollTo(scrollX, scrollY);
        return true;
      });
    }).catch(function (err) {
      console.warn('[FlujoDinamico] No se pudo sincronizar en segundo plano:', err);
      return false;
    }).finally(function () {
      refreshInFlight = false;
      if (refreshQueued) {
        var nextForm = lastQueuedForm;
        refreshQueued = false;
        lastQueuedForm = null;
        refrescarEnElMismoSitio(nextForm);
      }
    });
  }

  window.sgRefrescarEnSitio = refrescarEnElMismoSitio;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () {
      prepararImagenesNaturales(document);
    }, { once: true });
  } else {
    prepararImagenesNaturales(document);
  }
})();

/* === Respaldo automático para fotos de perfil sin imagen === */
(function sgAvatarDefaultFallback() {
  var DEFAULT_AVATAR = '/sistema_gestion/views/assets/images/profiles/avatar-default.svg';
  var SEL = '#perfil-avatar-preview, .perfil-avatar-img, .nav-profile-img img, img[alt*="Foto de perfil" i]';

  function asegurarAvatar(img) {
    if (!img || img.tagName !== 'IMG') return;
    var srcAttr = (img.getAttribute('src') || '').trim();
    if (!srcAttr) {
      img.src = DEFAULT_AVATAR;
      return;
    }
    if (img.dataset.sgAvatarErrBound !== '1') {
      img.dataset.sgAvatarErrBound = '1';
      img.addEventListener('error', function () {
        if (img.getAttribute('src') !== DEFAULT_AVATAR) {
          img.src = DEFAULT_AVATAR;
        }
      });
    }
    if (img.complete && img.naturalWidth === 0 && img.getAttribute('src') !== DEFAULT_AVATAR) {
      img.src = DEFAULT_AVATAR;
    }
  }

  function revisarAvatares() {
    document.querySelectorAll(SEL).forEach(asegurarAvatar);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', revisarAvatares, { once: true });
  } else {
    revisarAvatares();
  }
  window.addEventListener('load', revisarAvatares);
})();