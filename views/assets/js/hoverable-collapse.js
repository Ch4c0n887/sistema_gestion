(function($) {
  'use strict';

  function closeAllCompactMenus(exceptItem) {
    var $items = $('#sidebar > .nav > .nav-item.hover-open, #sidebar > .nav > .nav-item.click-open');
    if (exceptItem) {
      $items = $items.not(exceptItem);
    }
    $items.removeClass('hover-open click-open');
  }

  // Hover en modo sidebar compacto (solo ítems de nivel raíz)
  $(document).on('mouseenter mouseleave', '#sidebar > .nav > .nav-item', function(ev) {
    var body = $('body');
    if (!body.hasClass('sidebar-icon-only')) return;

    if (body.hasClass('sidebar-fixed')) {
      if (ev.type === 'mouseenter') {
        body.removeClass('sidebar-icon-only');
      }
      return;
    }

    var $menuItem = $(this);
    if (ev.type === 'mouseenter') {
      $('#sidebar > .nav > .nav-item.hover-open').not($menuItem).removeClass('hover-open');
      $menuItem.addClass('hover-open');
    } else {
      $menuItem.removeClass('hover-open');
    }
  });

  // Al PRESIONAR un ítem colapsable en modo compacto, bloquear animación Bootstrap (.collapsing)
  // y alternar el panel flotante crema/dorado de forma limpia
  document.addEventListener('click', function(ev) {
    if (!document.body.classList.contains('sidebar-icon-only')) return;

    var link = ev.target && ev.target.closest
      ? ev.target.closest('#sidebar > .nav > .nav-item > a.nav-link[data-toggle="collapse"]')
      : null;

    if (link) {
      ev.preventDefault();
      ev.stopPropagation();
      ev.stopImmediatePropagation();

      var item = link.closest('.nav-item');
      var estabaAbierto = item.classList.contains('click-open');
      closeAllCompactMenus(item);
      if (estabaAbierto) {
        item.classList.remove('click-open', 'hover-open');
      } else {
        item.classList.add('click-open', 'hover-open');
      }
      return;
    }

    // Cerrar panel flotante si se hace clic fuera del sidebar
    if (!ev.target.closest || !ev.target.closest('#sidebar')) {
      closeAllCompactMenus(null);
    }
  }, true);

  // Limpiar estados flotantes al alternar entre modo normal y compacto
  $(document).on('click', '[data-toggle="minimize"]', function() {
    closeAllCompactMenus(null);
  });
})(jQuery);