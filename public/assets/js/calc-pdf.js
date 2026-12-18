/* SECGROW® Wealth · calculator PDF download.
   The PDF is made inside the visitor's browser. The name typed here is printed on the PDF only:
   it is not sent to the server, not stored and not tracked. */
(function () {
  'use strict';
  var dlg = document.getElementById('pdf-dialog');
  if (!dlg) return;
  var form = dlg.querySelector('form'), nameBox = dlg.querySelector('#pdf-client-name'), msg = dlg.querySelector('.pdf-msg'), go = dlg.querySelector('.pdf-go');
  var current = null, libs = null;

  document.addEventListener('click', function (ev) {
    var b = ev.target.closest('.pdf-btn');
    if (b) { current = b.closest('.tool'); msg.textContent = ''; go.disabled = false; if (dlg.showModal) dlg.showModal(); else dlg.setAttribute('open', ''); nameBox.focus(); }
    if (ev.target.closest('.pdf-cancel')) close();
  });
  function close() { if (dlg.close) dlg.close(); else dlg.removeAttribute('open'); }

  form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var name = nameBox.value.replace(/[\u0000-\u001f<>]/g, '').replace(/\s+/g, ' ').trim().slice(0, 80);
    if (name.length < 2) { msg.textContent = 'Please enter the client name to print on the PDF.'; nameBox.focus(); return; }
    if (!current || !current.sgwLast) return;
    go.disabled = true; msg.textContent = 'Preparing your PDF…';
    load().then(function (l) { return build(l, current, name); }).then(function (r) {
      return save(r.blob, r.filename);
    }).then(function () { msg.textContent = ''; close(); go.disabled = false; })
      .catch(function (e) { go.disabled = false; msg.textContent = (e && e.userMessage) || 'Sorry, the PDF could not be created. Please try again.'; });
  });

  function script(src) {
    return new Promise(function (ok, bad) { var s = document.createElement('script'); s.src = src; s.onload = ok; s.onerror = bad; document.head.appendChild(s); });
  }
  function b64(buf) { var s = '', a = new Uint8Array(buf), i; for (i = 0; i < a.length; i += 8192) s += String.fromCharCode.apply(null, a.subarray(i, i + 8192)); return btoa(s); }
  function file(url) { return fetch(url).then(function (r) { if (!r.ok) throw new Error(url); return r.arrayBuffer(); }); }
  function load() {
    if (libs) return libs;
    var base = dlg.dataset.assets;
    libs = Promise.all([
      script(base + 'js/vendor/jspdf.umd.min.js'),
      file(base + 'fonts/montserrat-pdf-400.ttf'), file(base + 'fonts/montserrat-pdf-600.ttf'),
      file(dlg.dataset.logo).catch(function () { return null; })
    ]).then(function (r) { return { reg: b64(r[1]), bold: b64(r[2]), logo: r[3] }; });
    libs.catch(function () { libs = null; });
    return libs;
  }
  function save(blob, filename) {
    if (window.SGW_SAVE) return window.SGW_SAVE(blob, filename);
    var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = filename; document.body.appendChild(a); a.click();
    setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 2000);
    return Promise.resolve();
  }
  function rgb(hex) { hex = (hex || '').replace('#', ''); return [parseInt(hex.substr(0, 2), 16) || 0, parseInt(hex.substr(2, 2), 16) || 0, parseInt(hex.substr(4, 2), 16) || 0]; }

  function build(l, el, client) {
    var d = JSON.parse(dlg.dataset.pdf), last = el.sgwLast;
    var doc = new window.jspdf.jsPDF({ unit: 'mm', format: 'a4', compress: true });
    doc.addFileToVFS('M-400.ttf', l.reg); doc.addFont('M-400.ttf', 'Mont', 'normal');
    doc.addFileToVFS('M-600.ttf', l.bold); doc.addFont('M-600.ttf', 'Mont', 'bold');
    var W = 210, H = 297, M = 16, CW = W - 2 * M, y = 0;
    var TEAL = rgb(d.teal), GOLD = rgb(d.gold), INK = [30, 43, 42], MUTED = [85, 98, 95], LINE = [226, 216, 196], FOOT = 30;
    function font(b, size, col) { doc.setFont('Mont', b ? 'bold' : 'normal'); doc.setFontSize(size); doc.setTextColor.apply(doc, col || INK); }
    function clean(s) { return String(s == null ? '' : s).replace(/→/g, 'to').replace(/[^\u0020-\u00ff\u20b9\u2013\u2014\u2018\u2019\u201c\u201d\u2022\u2026]/g, ''); }
    function para(text, size, col, bold, width, gap) {
      font(bold, size, col);
      var lines = doc.splitTextToSize(clean(text), width || CW), lh = size * 0.3528 * 1.45, i;
      for (i = 0; i < lines.length; i++) { need(lh); doc.text(lines[i], M, y + lh * 0.75); y += lh; }
      y += gap == null ? 1.5 : gap;
    }
    function need(h) { if (y + h > H - FOOT) { doc.addPage(); header(true); } }
    function header(small) {
      doc.setFillColor.apply(doc, TEAL); doc.rect(0, 0, W, 3, 'F');
      doc.setFillColor.apply(doc, GOLD); doc.rect(0, 3, W, 1, 'F');
      var lx = M, ly = 10, lh = small ? 9 : 12;
      var drawn = false;
      if (l.logo) { try { var p = doc.getImageProperties(new Uint8Array(l.logo)); doc.addImage(new Uint8Array(l.logo), p.fileType, lx, ly, lh * p.width / p.height, lh, 'logo', 'FAST'); drawn = true; } catch (e) { drawn = false; } }
      if (!drawn) { font(true, 15, TEAL); doc.text(clean(d.brand), lx, ly + 8); }
      font(true, 8, MUTED); doc.text('ILLUSTRATION', W - M, ly + 4, { align: 'right' });
      font(false, 8, MUTED); doc.text(clean(d.date), W - M, ly + 8.5, { align: 'right' });
      y = ly + lh + 5;
      doc.setDrawColor.apply(doc, LINE); doc.setLineWidth(0.3); doc.line(M, y, W - M, y); y += 7;
    }

    header(false);
    font(true, 17, TEAL); doc.text(doc.splitTextToSize(clean(last.name), CW), M, y + 4); y += 7 * doc.splitTextToSize(clean(last.name), CW).length + 1;
    font(false, 9.5, MUTED); doc.text(clean(last.common), M, y + 2); y += 8;

    // prepared for
    doc.setFillColor(250, 246, 238); doc.setDrawColor.apply(doc, LINE); doc.roundedRect(M, y, CW, 15, 2, 2, 'FD');
    font(true, 7.5, MUTED); doc.text('PREPARED FOR', M + 5, y + 5.5); doc.text('DATE', W - M - 5, y + 5.5, { align: 'right' });
    font(true, 12, TEAL); doc.text(doc.splitTextToSize(clean(client), CW - 60)[0], M + 5, y + 11.5);
    font(false, 10, INK); doc.text(clean(d.date), W - M - 5, y + 11.5, { align: 'right' });
    y += 21;

    // inputs (left) and results (right)
    var colW = (CW - 6) / 2, top = y, rowH = 9.5, i;
    font(true, 8, MUTED); doc.text('WHAT YOU ENTERED', M, y + 3);
    var yy = y + 7;
    last.inputs.forEach(function (r) {
      var lab = doc.splitTextToSize(clean(r[0]), colW - 34);
      font(false, 9, INK); doc.text(lab, M, yy + 4);
      font(true, 9.5, INK); doc.text(clean(r[1]), M + colW, yy + 4, { align: 'right' });
      yy += Math.max(rowH, lab.length * 4.4 + 4);
      doc.setDrawColor.apply(doc, LINE); doc.line(M, yy - 2.5, M + colW, yy - 2.5);
    });
    var rx = M + colW + 6, ry = top, lines = [], rh = 10;
    last.out.forEach(function (o) {
      font(false, 8.5); var k = doc.splitTextToSize(clean(o[0]), colW - 12);
      font(true, o[2] === 1 ? 15 : 11); var v = doc.splitTextToSize(clean(o[1]), colW - 12);
      lines.push([k, v, o[2] === 1]); rh += k.length * 4.2 + v.length * (o[2] === 1 ? 7 : 5.4) + 3.5;
    });
    doc.setFillColor.apply(doc, TEAL); doc.roundedRect(rx, ry, colW, rh, 2.5, 2.5, 'F');
    font(true, 8, GOLD); doc.text('ILLUSTRATION', rx + 6, ry + 7.5);
    var py = ry + 12.5;
    lines.forEach(function (ln) {
      font(false, 8.5, [232, 239, 238]); doc.text(ln[0], rx + 6, py + 3); py += ln[0].length * 4.2;
      font(true, ln[2] ? 15 : 11, ln[2] ? GOLD : [255, 255, 255]); doc.text(ln[1], rx + 6, py + (ln[2] ? 5.5 : 4.2)); py += ln[1].length * (ln[2] ? 7 : 5.4) + 3.5;
    });
    y = Math.max(yy, ry + rh) + 7;

    // year table
    if (last.rows && last.rows.length) {
      var n = last.head.length, cw = CW / n;
      var thead = function () {
        need(16);
        doc.setFillColor(243, 236, 221); doc.rect(M, y, CW, 7.5, 'F');
        font(true, 8, TEAL);
        last.head.forEach(function (h, c) { doc.text(clean(h), c === 0 ? M + 3 : M + cw * (c + 1) - 3, y + 5, { align: c === 0 ? 'left' : 'right' }); });
        y += 7.5;
      };
      need(30); font(true, 8, MUTED); doc.text('YEAR-BY-YEAR ILLUSTRATION', M, y + 3); y += 6;
      thead();
      last.rows.forEach(function (r) {
        if (y + 6 > H - FOOT) { doc.addPage(); header(true); thead(); }
        font(false, 8.5, INK);
        r.forEach(function (c, ci) { doc.text(clean(c), ci === 0 ? M + 3 : M + cw * (ci + 1) - 3, y + 4.2, { align: ci === 0 ? 'left' : 'right' }); });
        y += 6; doc.setDrawColor.apply(doc, LINE); doc.setLineWidth(0.15); doc.line(M, y, W - M, y);
      });
      y += 7;
    }

    // disclosures: kept together on one page where possible
    need(54);
    font(true, 8, MUTED); doc.text('IMPORTANT INFORMATION', M, y + 3); y += 6.5;
    para(d.disclaimer, 8.5, INK, true);
    para(d.note, 8, INK);
    para(d.disclosure, 8, INK);
    d.risks.forEach(function (r) { para(r, 8, INK, false, CW, 0.6); });

    // footer on every page
    var pages = doc.getNumberOfPages(), p;
    for (p = 1; p <= pages; p++) {
      doc.setPage(p);
      var fy = H - FOOT + 5;
      doc.setDrawColor.apply(doc, GOLD); doc.setLineWidth(0.6); doc.line(M, fy, W - M, fy);
      font(true, 8, TEAL); doc.text(clean(d.company), M, fy + 5);
      font(true, 7, INK); doc.text(clean(d.reg.join('   |   ')), M, fy + 9.2);
      font(false, 6.8, MUTED);
      doc.text(doc.splitTextToSize(clean('Registered Office: ' + d.address + '   |   CIN: ' + d.cin), CW), M, fy + 13);
      doc.text(clean('Email: ' + d.email + '   |   Phone: ' + d.phone + '   |   ' + d.site), M, fy + 19.5);
      doc.text('Page ' + p + ' of ' + pages, W - M, fy + 19.5, { align: 'right' });
    }
    doc.setProperties({ title: last.name + ' · Illustration for ' + client, author: d.company, subject: 'Illustration only. Not investment advice.', creator: d.brand + ' website' });
    var safe = function (s) { return s.replace(/[^A-Za-z0-9]+/g, '-').replace(/^-|-$/g, ''); };
    return { blob: doc.output('blob'), filename: 'SECGROW-Wealth-' + safe(last.name) + '-' + (safe(client) || 'Client') + '.pdf' };
  }
})();
