/* SECGROW® Wealth · preferred day and time picker on the enquiry form. */
(function () {
  'use strict';
  var box = document.getElementById('slot-picker');
  if (!box) return;
  var open = {};
  try { open = JSON.parse(box.dataset.open) || {}; } catch (e) { open = {}; }
  if (Array.isArray(open)) open = {};
  var minutes = +box.dataset.minutes || 60;
  var panel = box.querySelector('.slot-panel'), ui = box.querySelector('.slot-ui'), cal = box.querySelector('.cal'), list = box.querySelector('.time-list'), head = box.querySelector('.times-head');
  var fDate = box.querySelector('[name=pref_date]'), fTime = box.querySelector('[name=pref_time]'), none = box.querySelector('[name=pref][value=none]'), pick = box.querySelector('[name=pref][value=pick]'), chosen = box.querySelector('.slot-chosen');
  var days = Object.keys(open).sort();
  var MONTHS = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
  var WD = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], WDL = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
  if (!days.length) { cal.innerHTML = ''; head.textContent = 'No open slots at the moment. Please choose the first option and we will contact you.'; }

  function parse(d) { var p = d.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }
  function iso(dt) { return dt.getFullYear() + '-' + ('0' + (dt.getMonth() + 1)).slice(-2) + '-' + ('0' + dt.getDate()).slice(-2); }
  function t12(t) { var p = t.split(':'), h = +p[0], m = p[1]; return ((h + 11) % 12 + 1) + ':' + m + ' ' + (h < 12 ? 'AM' : 'PM'); }
  function range(t) { var p = t.split(':'), e = +p[0] * 60 + +p[1] + minutes; return t12(t) + ' to ' + t12(('0' + Math.floor(e / 60) % 24).slice(-2) + ':' + ('0' + e % 60).slice(-2)); }
  function nice(d) { var dt = parse(d); return WDL[dt.getDay()] + ', ' + dt.getDate() + ' ' + MONTHS[dt.getMonth()] + ' ' + dt.getFullYear(); }

  var first = days.length ? parse(days[0]) : new Date(), last = days.length ? parse(days[days.length - 1]) : new Date();
  var view = fDate.value && open[fDate.value] ? parse(fDate.value) : new Date(first);
  view.setDate(1);

  function drawCal() {
    if (!days.length) return;
    var y = view.getFullYear(), m = view.getMonth(), h = '';
    var prevOk = new Date(y, m, 1) > new Date(first.getFullYear(), first.getMonth(), 1), nextOk = new Date(y, m, 1) < new Date(last.getFullYear(), last.getMonth(), 1);
    h += '<div class="cal-head"><button type="button" class="cal-nav" data-nav="-1" aria-label="Previous month"' + (prevOk ? '' : ' disabled') + '>‹</button><strong>' + MONTHS[m] + ' ' + y + '</strong><button type="button" class="cal-nav" data-nav="1" aria-label="Next month"' + (nextOk ? '' : ' disabled') + '>›</button></div>';
    h += '<div class="cal-grid">' + WD.map(function (w) { return '<span class="cal-wd">' + w + '</span>'; }).join('');
    var lead = (new Date(y, m, 1).getDay() + 6) % 7, n = new Date(y, m + 1, 0).getDate(), i;
    for (i = 0; i < lead; i++) h += '<span></span>';
    for (i = 1; i <= n; i++) {
      var d = iso(new Date(y, m, i)), ok = !!open[d];
      h += '<button type="button" class="cal-day' + (d === fDate.value ? ' on' : '') + '" data-day="' + d + '"' + (ok ? ' aria-label="' + nice(d) + ', ' + open[d].length + ' open slots"' : ' disabled aria-label="' + nice(d) + ', not available"') + (d === fDate.value ? ' aria-pressed="true"' : '') + '>' + i + '</button>';
    }
    cal.innerHTML = h + '</div><p class="cal-key"><span class="k k-open"></span> Open <span class="k k-closed"></span> Not available</p>';
  }
  function drawTimes() {
    var d = fDate.value;
    list.innerHTML = '';
    if (!d) { head.textContent = days.length ? 'Pick a day to see the open time slots.' : head.textContent; return; }
    var slots = open[d] || [];
    head.textContent = slots.length ? nice(d) : box.dataset.empty;
    slots.forEach(function (t) {
      var b = document.createElement('button');
      b.type = 'button'; b.className = 'slot' + (t === fTime.value ? ' on' : ''); b.dataset.time = t; b.textContent = range(t);
      b.setAttribute('aria-pressed', t === fTime.value ? 'true' : 'false');
      list.appendChild(b);
    });
  }
  function summary() {
    if (none.checked) chosen.textContent = '';
    else chosen.textContent = fDate.value && fTime.value ? 'You picked: ' + nice(fDate.value) + ', ' + range(fTime.value) + ' (India time)' : '';
    panel.hidden = none.checked; chosen.classList.remove('warn');
  }
  cal.addEventListener('click', function (ev) {
    var nav = ev.target.closest('[data-nav]'), day = ev.target.closest('[data-day]');
    if (nav) { view.setMonth(view.getMonth() + +nav.dataset.nav); drawCal(); }
    if (day) { fDate.value = day.dataset.day; fTime.value = ''; drawCal(); drawTimes(); summary(); }
  });
  list.addEventListener('click', function (ev) {
    var b = ev.target.closest('[data-time]');
    if (b) { fTime.value = b.dataset.time; drawTimes(); summary(); }
  });
  [none, pick].forEach(function (x) { x.addEventListener('change', function () { if (none.checked) { fDate.value = ''; fTime.value = ''; drawCal(); drawTimes(); } summary(); }); });
  box.closest('form').addEventListener('submit', function (ev) {
    if (!none.checked && !(fDate.value && fTime.value)) {
      ev.preventDefault(); ev.stopImmediatePropagation();
      chosen.textContent = 'Please pick a day and a time slot, or choose the first option.'; chosen.classList.add('warn');
      box.scrollIntoView({ block: 'center' });
    }
  }, true);
  drawCal(); drawTimes(); summary();
})();
