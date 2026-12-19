(function () {
  const storagePrefix = 'gestion_form_draft_';
  const maxAge = 4 * 60 * 60 * 1000;

  function getFormValues(form) {
    const values = {};
    Array.from(form.elements).forEach(field => {
      if (!field.id && !field.name) return;
      if (['button', 'submit', 'reset', 'file', 'password'].includes(field.type)) return;

      const key = field.id || field.name;
      if (field.type === 'checkbox' || field.type === 'radio') {
        if (field.checked) values[key] = field.value;
      } else if (field.multiple) {
        values[key] = Array.from(field.selectedOptions).map(option => option.value);
      } else {
        values[key] = field.value;
      }
    });
    return values;
  }

  function saveDraft(link) {
    const selector = link.getAttribute('data-draft-form');
    const form = selector ? document.querySelector(selector) : null;
    const source = link.getAttribute('data-save-form-draft');
    if (!form || !source) return;

    sessionStorage.setItem(storagePrefix + source, JSON.stringify({
      values: getFormValues(form),
      savedAt: Date.now()
    }));
  }

  function restoreDraft() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('restore_draft') !== '1') return;

    const source = params.get('draft_source');
    const formId = params.get('draft_form');
    if (!source || !formId || !/^[a-z0-9-]+$/.test(source) || !/^[a-zA-Z0-9_-]+$/.test(formId)) return;

    const storageKey = storagePrefix + source;
    const rawDraft = sessionStorage.getItem(storageKey);
    if (!rawDraft) return;

    let draft;
    try {
      draft = JSON.parse(rawDraft);
    } catch (error) {
      sessionStorage.removeItem(storageKey);
      return;
    }

    if (!draft.values || !draft.savedAt || Date.now() - draft.savedAt > maxAge) {
      sessionStorage.removeItem(storageKey);
      return;
    }

    const form = document.getElementById(formId);
    if (!form) return;

    Object.keys(draft.values).forEach(key => {
      const field = form.elements.namedItem(key) || document.getElementById(key);
      if (!field || field.form !== form) return;

      if (field.type === 'checkbox' || field.type === 'radio') {
        field.checked = field.value === draft.values[key];
      } else if (field.multiple && Array.isArray(draft.values[key])) {
        Array.from(field.options).forEach(option => {
          option.selected = draft.values[key].includes(option.value);
        });
      } else {
        field.value = draft.values[key];
      }
    });

    sessionStorage.removeItem(storageKey);
    window.dispatchEvent(new CustomEvent('formdraft:restored', {
      detail: { source: source, values: draft.values }
    }));
    if (typeof window.syncSearchableSelects === 'function') {
      window.syncSearchableSelects();
      setTimeout(function () {
        if (typeof window.syncSearchableSelects === 'function') {
          window.syncSearchableSelects();
        }
      }, 60);
    }
  }

  window.saveFormDraftFromLink = saveDraft;
  window.restoreFormDraft = restoreDraft;

  document.addEventListener('click', function (event) {
    var link = event.target && event.target.closest ? event.target.closest('[data-save-form-draft]') : null;
    if (link) {
      saveDraft(link);
    }
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', restoreDraft, { once: true });
  } else {
    restoreDraft();
  }
})();
