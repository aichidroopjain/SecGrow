/* Admin helpers: confirm buttons, auto-submit selects, and a small rich-text editor. */
(function () {
  'use strict';
  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-confirm]');
    if (b && !window.confirm(b.getAttribute('data-confirm'))) ev.preventDefault();
  });
  document.querySelectorAll('select[data-autosubmit]').forEach(function (s) {
    s.addEventListener('change', function () { s.form.submit(); });
  });

  var tools = [['B', 'bold', 'Bold'], ['I', 'italic', 'Italic'], ['H2', 'h2', 'Heading'], ['H3', 'h3', 'Sub-heading'], ['¶', 'p', 'Paragraph'],
    ['• List', 'insertUnorderedList', 'Bulleted list'], ['1. List', 'insertOrderedList', 'Numbered list'], ['Link', 'link', 'Add link'], ['Unlink', 'unlink', 'Remove link'], ['Clear', 'removeFormat', 'Clear formatting'], ['</> HTML', 'source', 'Edit HTML']];

  document.querySelectorAll('.rte').forEach(function (holder) {
    var src = document.getElementById(holder.dataset.for);
    var bar = document.createElement('div'); bar.className = 'rte-bar';
    var area = document.createElement('div'); area.className = 'rte-area prose'; area.contentEditable = 'true';
    area.innerHTML = src.value;
    src.style.display = 'none';
    var sourceMode = false;
    tools.forEach(function (t) {
      var b = document.createElement('button'); b.type = 'button'; b.textContent = t[0]; b.title = t[2];
      b.addEventListener('click', function () {
        if (t[1] === 'source') {
          sourceMode = !sourceMode;
          if (sourceMode) { src.value = area.innerHTML; src.style.display = ''; area.style.display = 'none'; }
          else { area.innerHTML = src.value; src.style.display = 'none'; area.style.display = ''; }
          b.classList.toggle('on', sourceMode);
          return;
        }
        area.focus();
        if (t[1] === 'link') { var u = prompt('Link address (https://…)'); if (u) document.execCommand('createLink', false, u); }
        else if (['h2', 'h3', 'p'].indexOf(t[1]) > -1) document.execCommand('formatBlock', false, t[1]);
        else document.execCommand(t[1], false, null);
        src.value = area.innerHTML;
      });
      bar.appendChild(b);
    });
    area.addEventListener('input', function () { src.value = area.innerHTML; });
    src.form.addEventListener('submit', function () { if (!sourceMode) src.value = area.innerHTML; });
    holder.appendChild(bar); holder.appendChild(area);
  });
})();
