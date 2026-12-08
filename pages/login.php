<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign In — OPTMS AutoHub ERP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
<link href="/autohub/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-body">
<div class="login-shell">
  <!-- LEFT : BRAND -->
  <aside class="login-brand">
    <div class="brand-top">
      <div class="brand-logo"><span>OA</span></div>
      <div><div class="brand-name">OPTMS AutoHub</div>
      <div class="brand-sub">ERP for Automobile Spare Parts</div></div>
    </div>
    <h1 class="brand-headline">Run your entire<br><span>spare parts business</span><br>from one dashboard.</h1>
    <p class="brand-desc">Billing, stock, batteries, purchases, accounts &amp; reports — for wholesale, retail, dealers and garages.</p>
    <div class="brand-stats">
      <div><strong>14+</strong><span>Modules</span></div>
      <div><strong>Multi</strong><span>Tenant &amp; User</span></div>
      <div><strong>API v1</strong><span>Future-Proof</span></div>
    </div>
    <div class="brand-features">
      <div><i class="fa-solid fa-circle-check"></i> Live stock &amp; low-stock alerts</div>
      <div><i class="fa-solid fa-circle-check"></i> POS billing in seconds</div>
      <div><i class="fa-solid fa-circle-check"></i> Battery warranty &amp; claims</div>
      <div><i class="fa-solid fa-circle-check"></i> Audit log — who did what</div>
    </div>
    <div class="brand-footer">
      <div class="avatars"><span>SS</span><span class="a2">AR</span><span class="a3">MK</span></div>
      <div><small>Trusted by shops, dealers &amp; distributors</small><br><strong>Wholesale • Retail • Garage</strong></div>
    </div>
    <div class="brand-glow"></div><div class="brand-grid"></div>
  </aside>

  <!-- RIGHT : FORM -->
  <main class="login-main">
    <div class="login-card">
      <div class="d-flex justify-content-between align-items-start">
        <div><h2>Welcome back 👋</h2><p class="text-muted">Sign in to your shop workspace.</p></div>
        <span class="badge-live"><span class="dot"></span> LIVE • API v1</span>
      </div>
      <form id="f" novalidate>
        <label class="form-label">Work Email</label>
        <div class="input-wrap">
          <i class="fa-regular fa-envelope"></i>
          <input id="email" type="email" class="form-control" placeholder="you@yourshop.in" value="admin@demo.autohub.in" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
          <label class="form-label m-0">Password</label>
          <button type="button" class="link-btn" onclick="forgot()">Forgot password?</button>
        </div>
        <div class="input-wrap">
          <i class="fa-solid fa-lock"></i>
          <input id="pass" type="password" class="form-control" placeholder="••••••••" value="admin123" required>
          <button type="button" class="eye-btn" id="togglePass"><i class="fa-regular fa-eye"></i></button>
        </div>
        <label class="remember"><input type="checkbox" id="remember" checked> Keep me signed in on this device</label>
        <button id="loginBtn" class="btn-login" type="submit">
          <span id="btnText">Sign In <i class="fa-solid fa-arrow-right"></i></span>
          <span id="btnLoad" class="d-none"><span class="spinner"></span> Signing you in...</span>
        </button>
        <div id="msg" class="msg-box d-none"></div>
      </form>
      <div class="demo-box">
        <div><i class="fa-solid fa-flask"></i> <strong>Demo Account</strong><span>Super Admin</span></div>
        <button type="button" class="copy-btn" id="fillDemo">Use demo <i class="fa-regular fa-copy"></i></button>
      </div>
      <p class="demo-creds">admin@demo.autohub.in &nbsp;•&nbsp; admin123</p>
      <div class="login-foot">
        <span><i class="fa-solid fa-shield-halved"></i> Secured • Multi-tenant</span><span>Bluehost Ready</span>
      </div>
    </div>
    <p class="copyright">© 2026 OPTMS AutoHub • Built for real spare parts businesses</p>
  </main>
</div>
<script>
/* FIXED: auto-detect /autohub vs root — fixes /api/v1/auth 404 */
const API_BASE = window.location.pathname.includes('/autohub/') ? '/autohub/api/v1' : '/api/v1';
const DASHBOARD = window.location.pathname.includes('/autohub/') ? '/autohub/pages/dashboard' : '/pages/dashboard';
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
document.getElementById('togglePass').addEventListener('click', function(){
  const p = document.getElementById('pass'); const show = p.type === 'password';
  p.type = show ? 'text' : 'password';
  this.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
});
document.getElementById('fillDemo').addEventListener('click', () => {
  document.getElementById('email').value = 'admin@demo.autohub.in';
  document.getElementById('pass').value = 'admin123';
});
function forgot(){ showMsg('Ask your Shop Admin / Super Admin to reset your password from Users → Reset Password.', 'info'); }
function showMsg(text, type){
  const m = document.getElementById('msg');
  m.className = 'msg-box ' + (type === 'error' ? 'msg-error' : type === 'info' ? 'msg-info' : 'msg-success');
  m.innerHTML = text; m.classList.remove('d-none');
}
document.getElementById('f').addEventListener('submit', async e => {
  e.preventDefault();
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('pass').value;
  if(!email || !password){ showMsg('Please enter your email and password.', 'error'); return; }
  const btn = document.getElementById('loginBtn');
  btn.disabled = true;
  document.getElementById('btnText').classList.add('d-none');
  document.getElementById('btnLoad').classList.remove('d-none');
  try{
    const r = await fetch(API_BASE + '/auth.php?action=login', {
      method: 'POST', headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ email, password })
    });
    const d = await r.json().catch(()=>({success:false, error:{message:'Server returned invalid response. Check api/v1/auth.php exists.'}}));
    if(d.success){
      localStorage.setItem('autohub_token', d.data.token);
      localStorage.setItem('autohub_user', JSON.stringify(d.data.user));
      showMsg('Welcome, ' + esc(d.data.user.name) + ' — opening your dashboard...', 'success');
      setTimeout(()=> location.href = DASHBOARD, 600);
    } else { showMsg(esc(d.error?.message || 'Login failed'), 'error'); }
  }catch(err){
    showMsg('Could not reach server: ' + esc(err.message) + '<br><small>Check: file exists at ' + esc(API_BASE) + '/auth.php</small>', 'error');
  } finally {
    btn.disabled = false;
    document.getElementById('btnText').classList.remove('d-none');
    document.getElementById('btnLoad').classList.add('d-none');
  }
});
</script>
</body>
</html>