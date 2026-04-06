
// assets/js/main.js
document.addEventListener('DOMContentLoaded', function(){
  // Simple toast function
  function toast(msg, timeout=1800){
    const t = document.createElement('div');
    t.className = 'toast-ui';
    t.style.position = 'fixed';
    t.style.right = '20px';
    t.style.bottom = '20px';
    t.style.background = 'rgba(17,24,39,0.95)';
    t.style.color = 'white';
    t.style.padding = '10px 14px';
    t.style.borderRadius = '10px';
    t.style.boxShadow = '0 6px 20px rgba(2,6,23,0.2)';
    t.style.zIndex = 99999;
    t.style.fontSize = '14px';
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(()=>{ t.style.opacity='0'; t.style.transition='opacity .3s'; }, timeout-300);
    setTimeout(()=> t.remove(), timeout);
  }

  // Attach nicer alerts to add buttons (progressive enhancement)
  document.querySelectorAll('.add-btn').forEach(btn=>{
    btn.addEventListener('click', (e)=>{
      // small animation
      btn.classList.add('disabled');
      setTimeout(()=>btn.classList.remove('disabled'), 600);
      toast('Menambahkan ke keranjang...');
    });
  });

  // Confirm checkout (if button present)
  const checkoutBtn = document.getElementById('checkoutBtn');
  if(checkoutBtn){
    checkoutBtn.addEventListener('click', (ev)=>{
      ev.preventDefault();
      if(confirm('Konfirmasi checkout? Pastikan subtotal sudah benar.')){
        // call original action if exists: if button inside form, submit; else fetch
        const form = checkoutBtn.closest('form');
        if(form) form.submit();
        else {
          // fallback: POST to checkout.php and show toast
          fetch('checkout.php', {method:'POST'}).then(r=>r.json()).then(data=>{
            if(data.success){
              toast('Transaksi berhasil. ID: ' + data.transaction_id);
              setTimeout(()=> window.location = 'index.php', 900);
            } else {
              alert('Gagal: ' + (data.message || 'unknown'));
            }
          });
        }
      }
    });
  }
});

