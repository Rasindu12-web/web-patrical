(function(){
  const $ = (q,el=document)=>el.querySelector(q);
  const $$ = (q,el=document)=>Array.from(el.querySelectorAll(q));
  const baseUrl = (function(){ 
    const a = document.createElement('a');
    a.href = document.querySelector('base')?.href || window.location.href;
    return '';
  })();

  function toast(type, title, message, timeout=3200){
    const root = document.getElementById('toastRoot');
    if(!root) return;
    const t = document.createElement('div');
    t.className = 'toast ' + (type||'');
    t.innerHTML = `<div class="t-title">${escapeHtml(title||'Notice')}</div><div class="t-msg">${escapeHtml(message||'')}</div>`;
    root.appendChild(t);
    setTimeout(()=>{ t.style.opacity='0'; t.style.transform='translateY(6px)'; }, timeout);
    setTimeout(()=>{ t.remove(); }, timeout+300);
  }
  function escapeHtml(s){ return String(s).replace(/[&<>"']/g,m=>({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;' }[m])); }

  // Flash messages from server
  const flash = document.getElementById('flashData');
  if (flash) {
    try {
      const data = JSON.parse(flash.getAttribute('data-flash')||'[]');
      data.forEach(f=> toast(f.type==='error'?'error':'success', f.type==='error'?'Error':'Success', f.message));
    } catch(e){}
  }

  // Mobile nav toggle
  const navToggle = document.getElementById('navToggle');
  const navMobile = document.getElementById('navMobile');
  if(navToggle && navMobile){
    navToggle.addEventListener('click', ()=>{
      const show = navMobile.style.display !== 'flex';
      navMobile.style.display = show ? 'flex' : 'none';
    });
  }

  // Search autocomplete
  const searchInput = document.getElementById('searchInput');
  const suggBox = document.getElementById('searchSuggestions');
  let searchTimer = null;
  if (searchInput && suggBox) {
    const close = ()=>{ suggBox.style.display='none'; suggBox.innerHTML=''; };
    searchInput.addEventListener('input', ()=>{
      clearTimeout(searchTimer);
      const q = searchInput.value.trim();
      if(q.length < 1){ close(); return; }
      searchTimer = setTimeout(async ()=>{
        try{
          const res = await fetch(`ajax/search?q=${encodeURIComponent(q)}`, {headers:{'Accept':'application/json'}});
          const json = await res.json();
          if(!json.success) { close(); return; }
          const items = json.data.items || [];
          if(!items.length){ close(); return; }
          suggBox.innerHTML = items.map(it=>(
            `<a href="product?id=${it.id}"><span>${escapeHtml(it.name)}</span><b>Rs ${escapeHtml(it.price)}</b></a>`
          )).join('');
          suggBox.style.display='block';
        }catch(e){ close(); }
      }, 180);
    });
    document.addEventListener('click', (e)=>{
      if(!suggBox.contains(e.target) && e.target!==searchInput) close();
    });
  }

  async function postJson(url, data){
    const fd = new FormData();
    Object.keys(data).forEach(k=> fd.append(k, data[k]));
    const res = await fetch(url, {method:'POST', body: fd, headers:{'Accept':'application/json'}});
    return res.json();
  }

  // Add to cart buttons
  $$('[data-add-cart]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const productId = btn.getAttribute('data-add-cart');
      try{
        const json = await postJson('ajax/cart/add', {csrf: window.__CSRF__ || '', product_id: productId, qty: 1});
        if(json.success){
          $('#cartBadge') && ($('#cartBadge').textContent = json.data.cart_count);
          toast('success','Added', json.message);
        }else{
          toast('error','Error', json.message || 'Failed');
        }
      }catch(e){ toast('error','Error','Network error'); }
    });
  });

  // Cart quantity controls
  function updateQty(pid, qty){
    return postJson('ajax/cart/update', {csrf: window.__CSRF__ || '', product_id: pid, qty: qty});
  }
  function removeItem(pid){
    return postJson('ajax/cart/remove', {csrf: window.__CSRF__ || '', product_id: pid});
  }

  $$('[data-qty-minus]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const pid = btn.getAttribute('data-qty-minus');
      const input = document.querySelector(`[data-qty-input="${pid}"]`);
      const qty = Math.max(1, (parseInt(input.value||'1',10) || 1) - 1);
      input.value = qty;
      const json = await updateQty(pid, qty);
      if(json.success){ $('#cartBadge') && ($('#cartBadge').textContent=json.data.cart_count); location.reload(); }
    });
  });
  $$('[data-qty-plus]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const pid = btn.getAttribute('data-qty-plus');
      const input = document.querySelector(`[data-qty-input="${pid}"]`);
      const qty = Math.min(99, (parseInt(input.value||'1',10) || 1) + 1);
      input.value = qty;
      const json = await updateQty(pid, qty);
      if(json.success){ $('#cartBadge') && ($('#cartBadge').textContent=json.data.cart_count); location.reload(); }
    });
  });
  $$('[data-qty-input]').forEach(input=>{
    input.addEventListener('change', async ()=>{
      const pid = input.getAttribute('data-qty-input');
      const qty = Math.min(99, Math.max(1, parseInt(input.value||'1',10) || 1));
      input.value = qty;
      const json = await updateQty(pid, qty);
      if(json.success){ $('#cartBadge') && ($('#cartBadge').textContent=json.data.cart_count); location.reload(); }
    });
  });
  $$('[data-remove-cart]').forEach(btn=>{
    btn.addEventListener('click', async ()=>{
      const pid = btn.getAttribute('data-remove-cart');
      const json = await removeItem(pid);
      if(json.success){ $('#cartBadge') && ($('#cartBadge').textContent=json.data.cart_count); location.reload(); }
    });
  });

  // Clear cart
  const clearBtn = document.getElementById('btnClearCart');
  if(clearBtn){
    clearBtn.addEventListener('click', async ()=>{
      const json = await postJson('ajax/cart/clear', {csrf: window.__CSRF__ || ''});
      if(json.success){ $('#cartBadge') && ($('#cartBadge').textContent='0'); location.reload(); }
    });
  }

  // Simple bar chart for admin
  window.drawBarChart = function(canvasId, dataObj){
    const c = document.getElementById(canvasId);
    if(!c) return;
    const ctx = c.getContext('2d');
    const labels = Object.keys(dataObj);
    const values = labels.map(k=> Number(dataObj[k]||0));
    const max = Math.max(1, ...values);
    const padding = 30;
    const w = c.width, h = c.height;
    ctx.clearRect(0,0,w,h);

    // axes
    ctx.globalAlpha = 1;
    ctx.lineWidth = 1;
    ctx.strokeStyle = 'rgba(15,23,42,.25)';
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, h-padding);
    ctx.lineTo(w-padding, h-padding);
    ctx.stroke();

    const barW = (w - padding*2) / labels.length * 0.7;
    const gap = (w - padding*2) / labels.length * 0.3;

    labels.forEach((lab, i)=>{
      const v = values[i];
      const barH = (h - padding*2) * (v/max);
      const x = padding + i*(barW+gap) + gap/2;
      const y = (h-padding) - barH;

      ctx.fillStyle = 'rgba(37,99,235,.65)';
      ctx.fillRect(x, y, barW, barH);

      ctx.fillStyle = 'rgba(15,23,42,.85)';
      ctx.font = '12px system-ui';
      ctx.fillText(String(v), x + barW/2 - 6, y - 6);

      ctx.save();
      ctx.translate(x + barW/2, h - padding + 14);
      ctx.rotate(-0.4);
      ctx.fillStyle = 'rgba(100,116,139,.9)';
      ctx.fillText(lab, -20, 0);
      ctx.restore();
    });
  };
})();