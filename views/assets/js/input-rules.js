(function () {
  var textFieldSelector = 'input[type="text"][name], input[type="tel"][name], input[type="number"][name], textarea[name]';
  var numericSearchSelector = "#buscar-cedula";
  var nameFieldPattern = /^(?:nombre|nombres|apellidos)(?:_|$)/i;
  var lettersOnlyPattern = "(?=.*[A-Za-zÀ-ÖØ-öø-ÿ])[A-Za-zÀ-ÖØ-öø-ÿ .'-]+";
  var lettersOnlyTitle = "Ingrese solo letras, espacios, apóstrofes, puntos o guiones.";
  var numericIdPattern = "[0-9]{6,15}";
  var numericPhonePattern = "[0-9]{7,15}";
  var numericOnlyTitle = "Ingrese solo números.";

  function isLettersOnlyField(field) {
    return nameFieldPattern.test(field.name) || field.hasAttribute("data-letters-only");
  }

  function isNumericOnlyField(field) {
    return field.type === "tel" ||
      field.type === "number" ||
      field.matches(numericSearchSelector) ||
      (field.name === "cedula" && field.id !== "e-cedula");
  }

  function normalizeValue(field) {
    var value = field.value.toUpperCase();

    if (field.id === "e-cedula") {
      value = value.replace(/[^VE0-9-]/g, "");
    } else if (isNumericOnlyField(field)) {
      value = value.replace(/[^0-9]/g, "");
    } else if (isLettersOnlyField(field)) {
      value = value.replace(/[^A-ZÀ-ÖØ-Þ .'-]/g, "");
    }

    field.value = value;
  }

  function applyRules(form) {
    var fields = form.querySelectorAll(textFieldSelector);

    Array.prototype.forEach.call(fields, function (field) {
      field.style.textTransform = "uppercase";
      normalizeValue(field);

      if (isLettersOnlyField(field)) {
        field.setAttribute("pattern", lettersOnlyPattern);
        field.setAttribute("title", lettersOnlyTitle);
      }

      if (isNumericOnlyField(field)) {
        if (field.type !== "number") {
          field.setAttribute("pattern", field.type === "tel" ? numericPhonePattern : numericIdPattern);
        }
        field.setAttribute("title", numericOnlyTitle);
      }
    });
  }

  function applyToAllForms(root) {
    var forms = root && root.querySelectorAll ? root.querySelectorAll("form") : document.forms;
    Array.prototype.forEach.call(forms, applyRules);
  }
  window.applyInputRulesToForms = applyToAllForms;

  document.addEventListener("input", function (event) {
    var field = event.target;
    if (field.matches && (field.matches(textFieldSelector) || field.matches(numericSearchSelector))) {
      normalizeValue(field);
    }
  }, true);

  document.addEventListener("submit", function (event) {
    if (event.target && event.target.tagName === "FORM") {
      applyRules(event.target);
    }
  }, true);

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", applyToAllForms);
  } else {
    applyToAllForms();
  }
})();
