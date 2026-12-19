(function () {
  'use strict';

  var instances = new WeakMap();
  var allInstances = [];
  var nativeValueDescriptor = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');

  function normalizeText(str) {
    return String(str || '')
      .normalize('NFD')
      .replace(/[\u0300-\u036f]/g, '')
      .toLowerCase()
      .trim();
  }

  function isEnhanceable(select) {
    if (!select || select.tagName !== 'SELECT') return false;
    if (select.multiple || (select.size && select.size > 1)) return false;
    if (select.dataset.noSearch === '1' || select.dataset.searchableInit === '1') return false;
    if (select.closest('.dataTables_length') || select.closest('.select2-container')) return false;
    if (select.classList.contains('d-none')) return false;
    return true;
  }

  function closeAllExcept(exceptInstance) {
    allInstances.forEach(function (inst) {
      if (inst !== exceptInstance) {
        inst.close(true);
      }
    });
  }

  function createSearchableSelect(select) {
    if (!isEnhanceable(select)) return null;
    select.dataset.searchableInit = '1';

    var wrapper = document.createElement('div');
    wrapper.className = 'ss-wrapper';

    var control = document.createElement('div');
    control.className = 'ss-control';

    var input = document.createElement('input');
    input.type = 'text';
    input.className = 'ss-input';
    input.autocomplete = 'off';
    input.setAttribute('role', 'combobox');
    input.setAttribute('aria-autocomplete', 'list');
    input.setAttribute('aria-expanded', 'false');

    var toggleBtn = document.createElement('button');
    toggleBtn.type = 'button';
    toggleBtn.className = 'ss-toggle';
    toggleBtn.tabIndex = -1;
    toggleBtn.setAttribute('aria-label', 'Desplegar opciones');
    toggleBtn.innerHTML = '<i class="mdi mdi-chevron-down"></i>';

    var dropdown = document.createElement('div');
    dropdown.className = 'ss-dropdown';
    dropdown.setAttribute('role', 'listbox');

    control.appendChild(input);
    control.appendChild(toggleBtn);
    wrapper.appendChild(control);
    wrapper.appendChild(dropdown);

    select.parentNode.insertBefore(wrapper, select.nextSibling);
    select.classList.add('ss-native-hidden');
    select.tabIndex = -1;

    var isOpen = false;
    var highlightedIndex = -1;
    var visibleOptions = [];
    var isReadOnly = select.hasAttribute('readonly') || select.style.pointerEvents === 'none';

    function getSelectedOption() {
      if (select.selectedIndex >= 0 && select.options[select.selectedIndex]) {
        return select.options[select.selectedIndex];
      }
      return select.options[0] || null;
    }

    function isDisabledOrReadOnly() {
      isReadOnly = select.hasAttribute('readonly') || select.style.pointerEvents === 'none';
      return select.disabled || isReadOnly;
    }

    function syncLabel() {
      var selected = getSelectedOption();
      var disabled = isDisabledOrReadOnly();
      wrapper.classList.toggle('ss-disabled', disabled);
      input.disabled = disabled;
      toggleBtn.disabled = disabled;

      if (selected) {
        if (selected.value === '') {
          input.value = '';
          input.placeholder = selected.textContent.trim();
        } else {
          input.value = selected.textContent.trim();
          input.placeholder = selected.textContent.trim();
        }
      } else {
        input.value = '';
        input.placeholder = 'Seleccione...';
      }
    }

    function renderOptions(filterQuery) {
      dropdown.innerHTML = '';
      visibleOptions = [];
      highlightedIndex = -1;

      var query = normalizeText(filterQuery);
      var currentVal = select.value;

      Array.from(select.options).forEach(function (opt) {
        if (opt.hidden) return;
        var label = opt.textContent.trim();
        if (query !== '' && normalizeText(label).indexOf(query) === -1) {
          return;
        }

        var item = document.createElement('div');
        item.className = 'ss-option';
        item.textContent = label;
        item.dataset.value = opt.value;
        item.setAttribute('role', 'option');

        if (opt.value === currentVal) {
          item.classList.add('ss-selected');
        }
        if (opt.disabled) {
          item.classList.add('ss-option-disabled');
        } else {
          item.addEventListener('mousedown', function (ev) {
            ev.preventDefault();
            chooseOption(opt.value);
          });
          visibleOptions.push(item);
        }

        dropdown.appendChild(item);
      });

      if (dropdown.children.length === 0) {
        var empty = document.createElement('div');
        empty.className = 'ss-empty';
        empty.textContent = 'Sin coincidencias para "' + filterQuery + '"';
        dropdown.appendChild(empty);
      }
    }

    function highlightItem(idx) {
      visibleOptions.forEach(function (el) {
        el.classList.remove('ss-highlighted');
      });
      if (idx >= 0 && idx < visibleOptions.length) {
        highlightedIndex = idx;
        visibleOptions[idx].classList.add('ss-highlighted');
        visibleOptions[idx].scrollIntoView({ block: 'nearest' });
      }
    }

    function chooseOption(val) {
      var prev = select.value;
      if (nativeValueDescriptor && nativeValueDescriptor.set) {
        nativeValueDescriptor.set.call(select, val);
      } else {
        select.value = val;
      }
      close(true);
      if (prev !== val) {
        select.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }

    function open(showAll) {
      if (isDisabledOrReadOnly()) return;
      closeAllExcept(api);
      isOpen = true;
      wrapper.classList.add('ss-open');
      input.setAttribute('aria-expanded', 'true');
      renderOptions(showAll ? '' : input.value);
    }

    function close(restoreLabel) {
      if (!isOpen && !restoreLabel) return;
      isOpen = false;
      wrapper.classList.remove('ss-open');
      input.setAttribute('aria-expanded', 'false');
      if (restoreLabel) {
        syncLabel();
      }
    }

    input.addEventListener('focus', function () {
      if (isDisabledOrReadOnly()) return;
      open(true);
      if (input.value !== '') {
        setTimeout(function () {
          try { input.select(); } catch (e) {}
        }, 0);
      }
    });

    input.addEventListener('click', function () {
      if (isDisabledOrReadOnly()) return;
      if (!isOpen) open(true);
    });

    input.addEventListener('input', function () {
      if (isDisabledOrReadOnly()) return;
      if (!isOpen) {
        isOpen = true;
        wrapper.classList.add('ss-open');
        input.setAttribute('aria-expanded', 'true');
      }
      renderOptions(input.value);
      if (visibleOptions.length > 0) {
        highlightItem(0);
      }
    });

    input.addEventListener('keydown', function (ev) {
      if (isDisabledOrReadOnly()) return;
      if (ev.key === 'ArrowDown') {
        ev.preventDefault();
        if (!isOpen) open(true);
        if (visibleOptions.length > 0) {
          highlightItem((highlightedIndex + 1) % visibleOptions.length);
        }
      } else if (ev.key === 'ArrowUp') {
        ev.preventDefault();
        if (!isOpen) open(true);
        if (visibleOptions.length > 0) {
          highlightItem(highlightedIndex <= 0 ? visibleOptions.length - 1 : highlightedIndex - 1);
        }
      } else if (ev.key === 'Enter') {
        if (isOpen) {
          ev.preventDefault();
          if (highlightedIndex >= 0 && visibleOptions[highlightedIndex]) {
            chooseOption(visibleOptions[highlightedIndex].dataset.value);
          } else if (visibleOptions.length === 1) {
            chooseOption(visibleOptions[0].dataset.value);
          } else {
            close(true);
          }
        }
      } else if (ev.key === 'Escape') {
        if (isOpen) {
          ev.preventDefault();
          close(true);
        }
      } else if (ev.key === 'Tab') {
        close(true);
      }
    });

    input.addEventListener('blur', function () {
      setTimeout(function () {
        if (!wrapper.contains(document.activeElement)) {
          close(true);
        }
      }, 120);
    });

    toggleBtn.addEventListener('mousedown', function (ev) {
      ev.preventDefault();
      if (isDisabledOrReadOnly()) return;
      if (isOpen) {
        close(true);
      } else {
        input.focus();
        open(true);
      }
    });

    select.addEventListener('change', function () {
      syncLabel();
    });

    // Sincronizar cuando cualquier script modifique .value por código
    if (nativeValueDescriptor && nativeValueDescriptor.set && nativeValueDescriptor.get) {
      try {
        Object.defineProperty(select, 'value', {
          configurable: true,
          get: function () {
            return nativeValueDescriptor.get.call(this);
          },
          set: function (val) {
            nativeValueDescriptor.set.call(this, val);
            syncLabel();
          }
        });
      } catch (e) {}
    }

    // Observar cambios dinámicos en cascadas (innerHTML, disabled, hidden)
    var observer = new MutationObserver(function () {
      syncLabel();
      if (isOpen) {
        renderOptions('');
      }
    });
    observer.observe(select, {
      childList: true,
      subtree: true,
      attributes: true,
      attributeFilter: ['disabled', 'hidden', 'selected', 'readonly', 'style']
    });

    var form = select.closest('form');
    if (form) {
      form.addEventListener('reset', function () {
        setTimeout(syncLabel, 60);
      });
    }

    var api = {
      select: select,
      sync: syncLabel,
      close: close
    };

    instances.set(select, api);
    allInstances.push(api);
    syncLabel();
    return api;
  }

  function pruneDetachedInstances() {
    allInstances = allInstances.filter(function (inst) {
      return inst && inst.select && document.body.contains(inst.select);
    });
  }

  function initAllSearchableSelects(root) {
    pruneDetachedInstances();
    var scope = root || document;
    scope.querySelectorAll('select').forEach(function (sel) {
      createSearchableSelect(sel);
    });
  }

  function syncAllSearchableSelects() {
    pruneDetachedInstances();
    allInstances.forEach(function (inst) {
      inst.sync();
    });
  }

  document.addEventListener('click', function (ev) {
    if (!ev.target.closest('.ss-wrapper')) {
      closeAllExcept(null);
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    initAllSearchableSelects(document);
    if (window.jQuery) {
      window.jQuery(document).on('shown.bs.modal', function () {
        initAllSearchableSelects(document);
        setTimeout(syncAllSearchableSelects, 50);
      });
      window.jQuery(document).on('shown.bs.tab', function () {
        setTimeout(syncAllSearchableSelects, 30);
      });
    }
  });

  window.initAllSearchableSelects = initAllSearchableSelects;
  window.syncSearchableSelects = syncAllSearchableSelects;
})();