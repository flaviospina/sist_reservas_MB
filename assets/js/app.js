/* ============================================================
   Sistema de Reservas MB — app.js
   ============================================================ */

/* ── Lock Screen ─────────────────────────────────────────── */
var _lockActive = false;

function lockScreen() {
  _lockActive = true;
  var overlay = document.getElementById('lock-overlay');
  if (overlay) {
    overlay.style.display = 'flex';
    // Limpa erro anterior e valor
    var err = document.getElementById('lock-error');
    if (err) err.style.display = 'none';
    var inp = document.getElementById('lock-senha');
    if (inp) { inp.value = ''; setTimeout(function(){ inp.focus(); }, 120); }
  }
}

async function unlockScreen() {
  var inp   = document.getElementById('lock-senha');
  var err   = document.getElementById('lock-error');
  var senha = inp ? inp.value : '';

  if (!senha) {
    if (err) { err.textContent = 'Digite sua senha.'; err.style.display = 'block'; }
    return;
  }
  if (err) err.style.display = 'none';

  var fd = new FormData();
  fd.append('senha', senha);

  try {
    var res  = await fetch(BASE_URL + '/actions/verificar_senha.php', { method:'POST', body:fd });
    var json = await res.json();
    if (json && json.ok) {
      _lockActive = false;
      document.getElementById('lock-overlay').style.display = 'none';
      if (inp) inp.value = '';
    } else {
      // Mostra erro DENTRO do overlay (evita z-index do SweetAlert)
      if (inp) {
        inp.value = '';
        inp.style.borderColor = '#ef4444';
        inp.style.boxShadow   = '0 0 0 3px rgba(239,68,68,0.2)';
        setTimeout(function(){
          inp.style.borderColor = '';
          inp.style.boxShadow   = '';
        }, 1800);
        inp.focus();
      }
      if (err) {
        err.textContent = '❌ Senha incorreta. Tente novamente.';
        err.style.display = 'block';
        setTimeout(function(){ if(err) err.style.display='none'; }, 3000);
      }
    }
  } catch (e) {
    if (err) { err.textContent = '⚠️ Erro de conexão. Tente novamente.'; err.style.display = 'block'; }
  }
}

document.addEventListener('keydown', function(e) {
  if (_lockActive && e.key === 'Enter') unlockScreen();
});

/* ── Confirmar logout ─────────────────────────────────────── */
async function confirmLogout(e) {
  e.preventDefault();
  var url = e.currentTarget.href;
  var r = await Swal.fire({
    icon: 'question',
    title: 'Deseja sair?',
    text: 'Você será desconectado do sistema.',
    showCancelButton: true,
    confirmButtonText: 'Sair',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#374151',
    background: '#0f2044',
    color: '#e8edf5',
  });
  if (r.isConfirmed) window.location.href = url;
  return false;
}