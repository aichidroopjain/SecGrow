/* SECGROW® Wealth · plain JavaScript, no tracking, no data capture. */
(function () {
  'use strict';

  /* mobile menu */
  var btn = document.querySelector('.menu-btn'), menu = document.getElementById('menu');
  if (btn && menu) btn.addEventListener('click', function () {
    var open = menu.classList.toggle('open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  });

  /* copy link */
  document.querySelectorAll('.copy-link').forEach(function (b) {
    b.addEventListener('click', function () {
      if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.url).then(function () { b.textContent = 'Link copied'; });
    });
  });

  /* FAQ: one open at a time (for browsers without <details name>) */
  document.querySelectorAll('.faq details').forEach(function (d) {
    d.addEventListener('toggle', function () {
      if (d.open) document.querySelectorAll('.faq details').forEach(function (o) { if (o !== d) o.open = false; });
    });
  });

  /* ---------------- Time and Value tools ---------------- */
  document.querySelectorAll('.tool[data-tool]').forEach(function (el) {

  var RATE = +el.dataset.rate || 10, MAX = +el.dataset.max || 12, INFL = +el.dataset.inflation || 6;
  var inr = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });
  var num = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 2 });
  var R = function (x) { return inr.format(Math.round(x)); };
  var rateHint = 'Assumed rate: default ' + RATE + '%; the field accepts no more than ' + MAX + '%.';

  function money(id, label, def, min, max, step) { return { id: id, label: label, def: def, min: min || 0, max: max, step: step || 500, kind: 'money' }; }
  function yrs(id, label, def, min, max) { return { id: id, label: label, def: def, min: min || 1, max: max || 50, step: 1 }; }
  function pct(id, label, def, max, hint) { return { id: id, label: label, def: def, min: 0, max: max, step: 0.1, hint: hint }; }
  var rate = function (label) { return pct('r', label || 'Assumed annual rate (%)', RATE, MAX, rateHint); };
  var infl = function (label) { return pct('inf', label || 'Assumed inflation (%)', INFL, 15, 'Inflation in India has varied over time; adjust as needed.'); };

  /* SIP future value: monthly rate = annual/12, investment at the start of each month */
  function sipFV(P, years, r) {
    var i = r / 1200, m = Math.round(years * 12);
    return i === 0 ? P * m : P * ((Math.pow(1 + i, m) - 1) / i) * (1 + i);
  }

  var tools = {
    'future-value-regular-investments': {
      inputs: [money('p', 'Monthly investment (₹)', 10000, 500, 500000), yrs('n', 'Investment period (years)', 15), rate()],
      calc: function (v) {
        var inv = v.p * v.n * 12, fv = sipFV(v.p, v.n, v.r), rows = [];
        for (var y = 1; y <= v.n; y++) rows.push([y, R(v.p * 12 * y), R(sipFV(v.p, y, v.r))]);
        return { out: [['Amount invested', R(inv)], ['Illustrative future value at ' + v.r + '% a year', R(fv), 1], ['Illustrative growth', R(fv - inv)]], head: ['Year', 'Amount invested', 'Illustrative value'], rows: rows };
      }
    },
    'future-value': {
      inputs: [money('p', 'One-time amount (₹)', 100000, 1000, 50000000, 1000), yrs('n', 'Investment period (years)', 10), rate()],
      calc: function (v) {
        var fv = v.p * Math.pow(1 + v.r / 100, v.n), rows = [];
        for (var y = 1; y <= v.n; y++) rows.push([y, R(v.p * Math.pow(1 + v.r / 100, y))]);
        return { out: [['Amount invested', R(v.p)], ['Illustrative future value at ' + v.r + '% a year', R(fv), 1], ['Illustrative growth', R(fv - v.p)]], head: ['Year', 'Illustrative value'], rows: rows };
      }
    },
    'present-value': {
      inputs: [money('f', 'Future amount (₹)', 1000000, 1000, 100000000, 1000), yrs('n', 'Years from now', 10), pct('r', 'Assumed annual rate of growth or inflation (%)', INFL, Math.max(MAX, 15))],
      calc: function (v) {
        var pv = v.f / Math.pow(1 + v.r / 100, v.n);
        return { out: [['Future amount', R(v.f)], ['Worth in today’s money', R(pv), 1]] };
      }
    },
    'future-cost-of-a-goal': {
      inputs: [money('c', 'Cost of the goal today (₹)', 1000000, 1000, 100000000, 1000), yrs('n', 'Years until the goal', 10), infl()],
      calc: function (v) {
        var fc = v.c * Math.pow(1 + v.inf / 100, v.n), rows = [];
        for (var y = 1; y <= v.n; y++) rows.push([y, R(v.c * Math.pow(1 + v.inf / 100, y))]);
        return { out: [['Cost today', R(v.c)], ['Estimated cost in ' + v.n + ' years at ' + v.inf + '% inflation', R(fc), 1]], head: ['Year', 'Estimated cost'], rows: rows };
      }
    },
    'purchasing-power': {
      inputs: [money('a', 'Amount today (₹)', 100000, 100, 100000000, 100), yrs('n', 'Years from now', 10), infl()],
      calc: function (v) {
        var k = Math.pow(1 + v.inf / 100, v.n);
        return { out: [['Amount today', R(v.a)], ['What it may buy in ' + v.n + ' years, in today’s money', R(v.a / k), 1], ['Amount needed then to buy what ' + R(v.a) + ' buys today', R(v.a * k)]] };
      }
    },
    'cost-of-waiting': {
      inputs: [money('p', 'Monthly investment (₹)', 10000, 500, 500000), yrs('n', 'Years until the target date', 20, 2), yrs('d', 'Delay before starting (years)', 5, 1, 30), rate()],
      calc: function (v) {
        var d = Math.min(v.d, v.n - 1), now = sipFV(v.p, v.n, v.r), late = sipFV(v.p, v.n - d, v.r);
        return { out: [['Starting now: illustrative value', R(now), 1], ['Starting after ' + d + ' years: illustrative value', R(late)], ['Difference in the illustration', R(now - late)], ['Amount invested: now vs later', R(v.p * 12 * v.n) + ' vs ' + R(v.p * 12 * (v.n - d)), 2]] };
      }
    },
    'increasing-regular-investments': {
      inputs: [money('p', 'Starting monthly investment (₹)', 10000, 500, 500000), pct('s', 'Yearly increase in the monthly amount (%)', 10, 50), yrs('n', 'Investment period (years)', 15), rate()],
      calc: function (v) {
        var i = v.r / 1200, bal = 0, inv = 0, amt = v.p, rows = [];
        for (var y = 1; y <= v.n; y++) {
          for (var m = 0; m < 12; m++) { bal = (bal + amt) * (1 + i); inv += amt; }
          rows.push([y, R(amt), R(inv), R(bal)]);
          amt = amt * (1 + v.s / 100);
        }
        return { out: [['Amount invested', R(inv)], ['Illustrative future value at ' + v.r + '% a year', R(bal), 1], ['Same without yearly increase', R(sipFV(v.p, v.n, v.r))]], head: ['Year', 'Monthly amount', 'Amount invested', 'Illustrative value'], rows: rows };
      }
    },
    'monthly-amount-for-a-goal': {
      inputs: [money('c', 'Cost of the goal today (₹)', 2500000, 10000, 100000000, 10000), yrs('n', 'Years until the goal', 15), infl(), rate()],
      calc: function (v) {
        var fc = v.c * Math.pow(1 + v.inf / 100, v.n), per = sipFV(1, v.n, v.r);
        var p = fc / per;
        return { out: [['Estimated cost of the goal in ' + v.n + ' years', R(fc)], ['Illustrative monthly amount needed at ' + v.r + '% a year', R(p), 1], ['Total amount invested', R(p * v.n * 12)]] };
      }
    },
    'regular-withdrawals': {
      inputs: [money('c', 'Starting amount (₹)', 5000000, 10000, 500000000, 10000), money('w', 'Monthly withdrawal (₹)', 30000, 500, 5000000), yrs('n', 'Withdrawal period (years)', 15), rate()],
      calc: function (v) {
        var i = v.r / 1200, bal = v.c, out = 0, ran = 0, rows = [];
        for (var y = 1; y <= v.n; y++) {
          for (var m = 1; m <= 12; m++) {
            if (bal <= 0) break;
            bal = bal * (1 + i);
            var w = Math.min(v.w, bal); bal -= w; out += w;
            if (bal <= 0 && !ran) ran = (y - 1) * 12 + m;
          }
          rows.push([y, R(out), R(Math.max(bal, 0))]);
        }
        var res = [['Total withdrawn', R(out)], ['Illustrative balance after ' + v.n + ' years', R(Math.max(bal, 0)), 1]];
        if (ran) res.push(['In this illustration the amount runs out after', Math.floor(ran / 12) + ' years ' + (ran % 12) + ' months', 2]);
        return { out: res, head: ['Year', 'Total withdrawn', 'Illustrative balance'], rows: rows };
      }
    },
    'corpus-for-regular-expenses': {
      inputs: [money('e', 'Monthly expenses today (₹)', 50000, 1000, 5000000, 1000), yrs('y', 'Years until expenses begin', 20, 0, 50), yrs('n', 'Number of years expenses continue', 25, 1, 50), infl(), rate('Assumed annual rate during the expense years (%)')],
      calc: function (v) {
        var w0 = v.e * Math.pow(1 + v.inf / 100, v.y), i = v.r / 1200, g = Math.pow(1 + v.inf / 100, 1 / 12) - 1, m = v.n * 12, pv;
        pv = Math.abs(i - g) < 1e-9 ? w0 * m : w0 * (1 - Math.pow((1 + g) / (1 + i), m)) / (i - g) * (1 + i);
        return { out: [['Monthly expenses when they begin', R(w0)], ['Illustrative amount needed at that time', R(pv), 1]] };
      }
    },
    'annualised-growth-rate': {
      inputs: [money('a', 'Starting value (₹)', 100000, 1, 1000000000, 1000), money('b', 'Ending value (₹)', 200000, 1, 1000000000, 1000), yrs('n', 'Period (years)', 7, 1, 60)],
      calc: function (v) {
        var cagr = (Math.pow(v.b / v.a, 1 / v.n) - 1) * 100;
        return { out: [['Compound annual growth rate', num.format(cagr) + '% a year', 1], ['Absolute change', num.format((v.b / v.a - 1) * 100) + '%']] };
      }
    },
    'time-to-double': {
      inputs: [rate()],
      calc: function (v) {
        if (v.r <= 0) return { out: [['At 0% an amount does not double', '—', 1]] };
        return { out: [['Rule of 72 estimate', num.format(72 / v.r) + ' years', 1], ['Exact figure with yearly compounding', num.format(Math.log(2) / Math.log(1 + v.r / 100)) + ' years']] };
      }
    },
    'loan-emi': {
      inputs: [money('p', 'Loan amount (₹)', 2500000, 10000, 500000000, 10000), pct('r', 'Interest rate (% a year)', 9, 30), yrs('n', 'Loan term (years)', 20, 1, 40)],
      calc: function (v) {
        var i = v.r / 1200, m = v.n * 12, emi = i === 0 ? v.p / m : v.p * i * Math.pow(1 + i, m) / (Math.pow(1 + i, m) - 1), bal = v.p, rows = [];
        for (var y = 1; y <= v.n; y++) { var int = 0; for (var k = 0; k < 12; k++) { var x = bal * i; int += x; bal -= (emi - x); } rows.push([y, R(int), R(Math.max(bal, 0))]); }
        return { out: [['Monthly instalment (EMI)', R(emi), 1], ['Total interest', R(emi * m - v.p)], ['Total payment', R(emi * m)]], head: ['Year', 'Interest in the year', 'Balance at year end'], rows: rows };
      }
    }
  };

  var t = tools[el.dataset.tool];
  if (!t) return;
  var form = el.querySelector('.tool-form');
  form.addEventListener('submit', function (ev) { ev.preventDefault(); });
  var result = el.querySelector('.tool-result'), tbl = el.querySelector('.tbl'), details = el.querySelector('.tool-table');

  t.inputs.forEach(function (f) {
    var lab = document.createElement('label');
    lab.innerHTML = '<span></span><div class="row"><input type="range"><input type="number" inputmode="decimal"></div>' + (f.hint ? '<span class="hint"></span>' : '');
    lab.firstChild.textContent = f.label;
    if (f.hint) lab.lastChild.textContent = f.hint;
    var rng = lab.querySelector('[type=range]'), box = lab.querySelector('[type=number]');
    [rng, box].forEach(function (x) { x.min = f.min; x.max = f.max; x.step = f.step; x.value = Math.min(f.def, f.max); x.id = x.type === 'number' ? 'f-' + el.dataset.tool + '-' + f.id : ''; });
    rng.setAttribute('aria-hidden', 'true'); rng.tabIndex = -1;
    rng.addEventListener('input', function () { box.value = rng.value; run(); });
    box.addEventListener('input', function () { rng.value = box.value; run(); });
    box.addEventListener('change', function () { var x = clamp(f, box.value); box.value = x; rng.value = x; run(); });
    f.box = box;
    form.appendChild(lab);
  });

  function clamp(f, val) { var x = parseFloat(val); if (isNaN(x)) x = f.def; return Math.min(Math.max(x, f.min), f.max); }

  function run() {
    var v = {};
    t.inputs.forEach(function (f) { v[f.id] = clamp(f, f.box.value); });
    var res = t.calc(v), h = '<p class="eyebrow">Illustration</p>';
    res.out.forEach(function (o) { h += '<p class="k"></p><p class="v' + (o[2] === 1 ? '' : ' sm') + '"></p>'; });
    result.innerHTML = h;
    var ks = result.querySelectorAll('.k'), vs = result.querySelectorAll('.v');
    res.out.forEach(function (o, n) { ks[n].textContent = o[0]; vs[n].textContent = o[1]; });
    if (res.rows) {
      details.hidden = false;
      var th = '<table><thead><tr>' + res.head.map(function (x) { return '<th>' + x + '</th>'; }).join('') + '</tr></thead><tbody>';
      th += res.rows.map(function (r) { return '<tr>' + r.map(function (c) { return '<td>' + c + '</td>'; }).join('') + '</tr>'; }).join('');
      tbl.innerHTML = th + '</tbody></table>';
    } else details.hidden = true;
    /* kept for the PDF download */
    el.sgwLast = {
      name: el.querySelector('h1').textContent, common: el.querySelector('.common').textContent,
      inputs: t.inputs.map(function (f) {
        var x = v[f.id], lab = f.label.replace(/\s*\((₹|%|years|% a year)\)/, '');
        return [lab, f.kind === 'money' ? R(x) : (f.step === 1 ? x + (x === 1 ? ' year' : ' years') : num.format(x) + '%' + (/year/.test(f.label) ? ' a year' : ''))];
      }),
      out: res.out, head: res.head, rows: res.rows
    };
  }
  run();
  });
})();

/* Wide tables in policy text: on phones each row is shown as a small card with the column name above each value, so nothing scrolls sideways. */
(function () {
  var tables = document.querySelectorAll('.prose table');
  Array.prototype.forEach.call(tables, function (t) {
    var head = t.rows[0];
    if (!head || head.cells.length < 3) return;
    var labels = Array.prototype.map.call(head.cells, function (c) { return c.tagName === 'TH' ? c.textContent.trim() : null; });
    if (labels.indexOf(null) !== -1) return;
    head.classList.add('stack-head');
    for (var i = 1; i < t.rows.length; i++) Array.prototype.forEach.call(t.rows[i].cells, function (c, j) { if (labels[j]) c.setAttribute('data-label', labels[j]); });
    t.classList.add('stack');
  });
})();

/* Visitor count: tell the server once per browser session, then show the fresh number. No cookie is used. */
(function () {
  if (!document.getElementById('visit-ping') || !window.fetch) return;
  var seen = false;
  try { seen = sessionStorage.getItem('sgw-visit') === '1'; } catch (e) {}
  fetch('/hit', { method: seen ? 'GET' : 'POST', credentials: 'omit' }).then(function (r) { return r.json(); }).then(function (d) {
    try { sessionStorage.setItem('sgw-visit', '1'); } catch (e) {}
    var el = document.getElementById('visitor-count');
    if (el && d && d.total) el.textContent = d.total;
  }).catch(function () {});
})();
