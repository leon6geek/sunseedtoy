/* Mobile nav, inquiry list (localStorage), product gallery, product filters, inquiry page. */
(function () {
  var KEY = 'sunseed_inquiry';
  function read() { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } }
  function save(list) { localStorage.setItem(KEY, JSON.stringify(list)); render(); }
  function render() {
    var n = read().length;
    document.querySelectorAll('[data-cart-count]').forEach(function (el) { el.textContent = n; });
    document.querySelectorAll('[data-add]').forEach(function (b) {
      var on = read().some(function (i) { return i.sku === b.dataset.sku; });
      b.classList.toggle('added', on);
      b.textContent = on ? '✓ In inquiry list' : (b.dataset.label || '+ Add to inquiry');
    });
  }
  function toast() { var t = document.getElementById('toast'); if (!t) return; t.classList.add('show'); setTimeout(function () { t.classList.remove('show'); }, 1400); }

  document.addEventListener('click', function (e) {
    var m = e.target.closest('[data-menu-toggle]');
    if (m) { var nav = document.querySelector('nav.main'); var open = nav.classList.toggle('open'); m.setAttribute('aria-expanded', open); return; }
    var b = e.target.closest('[data-add]');
    if (!b) return;
    e.preventDefault();
    var list = read(), i = list.findIndex(function (x) { return x.sku === b.dataset.sku; });
    var qtyEl = b.dataset.qty ? document.querySelector(b.dataset.qty) : null;
    if (i >= 0 && !qtyEl) list.splice(i, 1);
    else {
      var item = { sku: b.dataset.sku, name: b.dataset.name, url: b.dataset.url, img: b.dataset.img, qty: qtyEl ? qtyEl.value : '' };
      if (i >= 0) list[i] = item; else list.push(item);
      toast();
      if (window.gtag) gtag('event', 'add_to_inquiry', { item_id: b.dataset.sku });
    }
    save(list);
  });

  // Product gallery thumbnails
  document.querySelectorAll('.thumbs button').forEach(function (b) {
    b.addEventListener('click', function () {
      var m = document.getElementById('main-img'); m.src = b.dataset.src; m.removeAttribute('srcset'); m.alt = b.dataset.alt;
      document.querySelectorAll('.thumbs button').forEach(function (x) { x.classList.remove('active'); }); b.classList.add('active');
    });
  });

  // Product archive filters
  var plist = document.getElementById('plist');
  if (plist) {
    var f = 'all', q = '', cards = plist.querySelectorAll('.p-card');
    var apply = function () { cards.forEach(function (c) { c.style.display = (f === 'all' || c.dataset.cat === f) && c.dataset.search.indexOf(q) >= 0 ? '' : 'none'; }); };
    document.querySelectorAll('.filters button').forEach(function (b) { b.addEventListener('click', function () { document.querySelectorAll('.filters button').forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); f = b.dataset.f; apply(); }); });
    var s = document.querySelector('.filters .search'); if (s) s.addEventListener('input', function (e) { q = e.target.value.toLowerCase().trim(); apply(); });
  }

  // Inquiry form (home page and /inquiry/): hidden items field + summary; /inquiry/ also draws the editable list.
  var form = document.getElementById('inq-form');
  if (form) {
    var field = document.getElementById('items-field');
    var sync = function () {
      var list = read();
      field.value = list.map(function (i) { return i.sku + ' - ' + i.name + (i.qty ? ' x ' + i.qty : ''); }).join('\n');
      document.querySelectorAll('[data-cart-summary]').forEach(function (el) { el.textContent = list.length ? list.length + (list.length > 1 ? ' items' : ' item') + ' (' + list.map(function (i) { return i.sku; }).join(', ') + ')' : 'no items yet'; });
    };
    var body = document.getElementById('cart-body');
    var draw = function () {
      sync();
      if (!body) return;
      var list = read();
      document.getElementById('cart-empty').style.display = list.length ? 'none' : '';
      body.innerHTML = '';
      list.forEach(function (it, i) {
        var tr = document.createElement('tr');
        tr.innerHTML = '<td><img alt="" width="56" height="56"></td><td><a></a><br><small></small></td><td><input placeholder="Qty" aria-label="Quantity"></td><td><button class="add-btn" type="button" aria-label="Remove">✕</button></td>';
        if (it.img) tr.querySelector('img').src = it.img;
        var a = tr.querySelector('a'); a.textContent = it.name; a.href = it.url;
        tr.querySelector('small').textContent = it.sku;
        var qi = tr.querySelector('input'); qi.value = it.qty || '';
        qi.addEventListener('input', function () { var l = read(); l[i].qty = qi.value; localStorage.setItem(KEY, JSON.stringify(l)); sync(); });
        tr.querySelector('button').addEventListener('click', function () { var l = read(); l.splice(i, 1); save(l); draw(); });
        body.appendChild(tr);
      });
    };
    draw();
    document.addEventListener('click', function (e) { if (e.target.closest('[data-add]')) setTimeout(sync, 0); });
    form.addEventListener('submit', function () {
      sync();
      if (window.gtag) gtag('event', 'generate_lead', { items: read().length });
      localStorage.removeItem(KEY);
    });
  }

  document.querySelectorAll('[data-catalog]').forEach(function (a) { a.addEventListener('click', function () { if (window.gtag) gtag('event', 'catalog_download', { catalog: a.dataset.catalog }); }); });
  render();
})();
