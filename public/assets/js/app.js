/* AgriCart - Main JS */
document.addEventListener('DOMContentLoaded', function () {

  // ── Navbar toggle ──────────────────────────────────────────
  var navToggle = document.getElementById('navToggle');
  var navLinks  = document.getElementById('navLinks');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      navLinks.classList.toggle('open');
    });
  }

  // ── Sidebar mobile toggle ──────────────────────────────────
  var mobToggle = document.getElementById('mobToggle');
  var sidebar   = document.getElementById('sidebar');
  var overlay   = document.getElementById('overlay');
  if (mobToggle && sidebar) {
    mobToggle.addEventListener('click', function () {
      sidebar.classList.toggle('open');
      if (overlay) overlay.classList.toggle('show');
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function () {
      if (sidebar) sidebar.classList.remove('open');
      overlay.classList.remove('show');
    });
  }

  var loadingScreen = document.getElementById('loadingScreen');
  function showLoading() {
    if (loadingScreen) loadingScreen.classList.add('visible');
  }
  function hideLoading() {
    if (loadingScreen) loadingScreen.classList.remove('visible');
  }

  document.querySelectorAll('form.loading-form').forEach(function (form) {
    form.addEventListener('submit', function () {
      showLoading();
    });
  });

  document.querySelectorAll('a[href*="auth/logout"]').forEach(function (link) {
    link.addEventListener('click', function () {
      showLoading();
    });
  });

  window.addEventListener('beforeunload', function () {
    showLoading();
  });

  // ── Wishlist toggle (AJAX) ─────────────────────────────────
  document.querySelectorAll('.prod-wish').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var pid  = this.dataset.id;
      var self = this;
      fetch(BASE_URL + '/buyer/wishlist/toggle', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'product_id=' + pid + '&csrf_token=' + getCsrf()
      })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        self.classList.toggle('on', d.added);
        var icon = self.querySelector('i');
        if (icon) {
          icon.className = (d.added ? 'fas' : 'far') + ' fa-heart';
        }
        showToast(d.added ? 'Added to wishlist!' : 'Removed from wishlist.');
      })
      .catch(function () {
        window.location.href = BASE_URL + '/auth/login';
      });
    });
  });

  // ── Cart quantity +/- buttons ──────────────────────────────
  document.querySelectorAll('.qty-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var action = this.dataset.action;
      var input  = this.closest('.qty-row').querySelector('.qty-in');
      if (!input) return;
      var val = parseInt(input.value) || 1;
      var max = parseInt(input.max) || 9999;
      if (action === 'inc' && val < max) input.value = val + 1;
      if (action === 'dec' && val > 1)   input.value = val - 1;
    });
  });

  // ── Cart AJAX add (product listing pages) ─────────────────
  document.querySelectorAll('form[data-ajax-cart]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var fd = new FormData(form);
      fetch(BASE_URL + '/cart/add', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (d.count !== undefined) {
            document.querySelectorAll('#cartCount').forEach(function (el) {
              el.textContent = d.count;
            });
          }
          showToast('Added to cart!');
        });
    });
  });

  // ── Quick add to cart button (product cards) ───────────────
  document.querySelectorAll('.btn-add-cart').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var pid = this.dataset.id;
      var form = new FormData();
      form.append('product_id', pid);
      form.append('quantity', 1);
      form.append('ajax', 1);
      form.append('csrf_token', getCsrf());
      fetch(BASE_URL + '/cart/add', { method: 'POST', body: form })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          if (d.count !== undefined) {
            document.querySelectorAll('#cartCount').forEach(function (el) {
              el.textContent = d.count;
            });
          }
          showToast('Added to cart!');
        })
        .catch(function (err) {
          console.error('Error:', err);
          showToast('Error adding to cart', 'error');
        });
    });
  });

  // ── Coupon apply on checkout page ─────────────────────────
  var applyBtn = document.getElementById('applyCoupon');
  if (applyBtn) {
    applyBtn.addEventListener('click', function () {
      var code = document.getElementById('couponCode').value.trim();
      if (!code) return;
      fetch(BASE_URL + '/cart/coupon', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'code=' + encodeURIComponent(code) + '&csrf_token=' + getCsrf()
      })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d.error) {
          showToast(d.error, 'error');
        } else {
          // Store coupon code in hidden field
          document.getElementById('couponCodeHidden').value = code;
          
          // Show discount row
          document.getElementById('discountRow').style.display = 'flex';
          
          // Get subtotal and shipping from data attributes
          var subtotalEl = document.querySelector('[data-subtotal]');
          var shippingEl = document.querySelector('[data-shipping]');
          
          var subtotal = 0, shipping = 0;
          if (subtotalEl) {
            var match = subtotalEl.textContent.match(/[\d,.]+/);
            if (match) subtotal = parseFloat(match[0].replace(/,/g, ''));
          }
          if (shippingEl) {
            shipping = parseFloat(shippingEl.dataset.value || 0);
          }
          
          // Update discount amount display
          document.getElementById('discountAmt').textContent = '-₱' + d.discount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          
          // Calculate and update grand total
          var total = subtotal + shipping - d.discount;
          var totalEl = document.getElementById('grandTotal');
          if (totalEl) {
            totalEl.textContent = '₱' + total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
          }
          
          showToast(d.message);
        }
      });
    });
  }

  // ── Payment method highlight ───────────────────────────────
  document.querySelectorAll('input[name="payment_method"]').forEach(function (r) {
    function highlight(radio) {
      document.querySelectorAll('.pay-opt').forEach(function (o) {
        o.style.borderColor = 'var(--border)';
        o.style.background  = '';
      });
      var opt = radio.closest('.pay-opt');
      if (opt) {
        opt.style.borderColor = 'var(--g)';
        opt.style.background  = 'var(--g-pale)';
      }
    }
    r.addEventListener('change', function () { highlight(this); });
    if (r.checked) highlight(r);
  });

  // ── Auto-dismiss alerts ────────────────────────────────────
  document.querySelectorAll('.alert').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .5s';
      el.style.opacity    = '0';
      setTimeout(function () { el.remove(); }, 500);
    }, 4500);
  });

  // ── Confirm delete ─────────────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      if (!confirm(this.dataset.confirm || 'Are you sure?')) e.preventDefault();
    });
  });

  // ── Icon preview (category form) ──────────────────────────
  var iconIn   = document.querySelector('input[name="icon"]');
  var iconPrev = document.getElementById('iconPreview');
  if (iconIn && iconPrev) {
    iconIn.addEventListener('input', function () {
      iconPrev.className = 'fas ' + this.value.trim();
    });
  }

  // ── Chart rendering queue ─────────────────────────────────
  window.chartQueue = window.chartQueue || [];
  function renderQueuedCharts() {
    while (window.chartQueue.length > 0) {
      var item = window.chartQueue.shift();
      var ctx = document.getElementById(item.id);
      if (!ctx || typeof Chart === 'undefined') {
        window.chartQueue.unshift(item);
        return;
      }
      new Chart(ctx, item.config);
    }
  }

  if (document.querySelector('canvas') && typeof Chart === 'undefined') {
    var s   = document.createElement('script');
    s.src   = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
    s.async = true;
    s.onload = renderQueuedCharts;
    document.head.appendChild(s);
  } else {
    renderQueuedCharts();
  }

  // ── Toast ──────────────────────────────────────────────────
  window.showToast = function (msg, type) {
    var t = document.createElement('div');
    t.style.cssText = [
      'position:fixed', 'bottom:24px', 'right:24px',
      'background:' + (type === 'error' ? '#e53935' : 'var(--g)'),
      'color:#fff', 'padding:12px 22px', 'border-radius:10px',
      'font-family:var(--font)', 'font-weight:700', 'font-size:.9rem',
      'z-index:9999', 'box-shadow:0 4px 20px rgba(0,0,0,.2)',
      'max-width:320px', 'word-break:break-word'
    ].join(';');
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(function () {
      t.style.transition = 'opacity .4s';
      t.style.opacity    = '0';
      setTimeout(function () { t.remove(); }, 400);
    }, 3200);
  };

  // ── Helpers ───────────────────────────────────────────────
  function getCsrf() {
    var inp = document.querySelector('input[name="csrf_token"]');
    return inp ? inp.value : '';
  }

});
