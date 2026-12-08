<footer class="app-footer">
  <span>© 2026 <strong>OPTMS AutoHub</strong> • API v1 • Bluehost Ready</span>
  <span class="footer-links">
    <a href="/autohub/pages/audit-logs">Audit Log</a>
    <a href="/autohub/pages/settings">Settings</a>
    <span class="version-badge">v2.0 • Light Classic</span>
  </span>
</footer>
</div><!-- /.app-layout -->

<script src="/autohub/assets/js/api.js"></script>
<script src="/autohub/assets/js/app.js"></script>
<script>
function toggleSidebar(){ document.getElementById('sidebar').classList.toggle('collapsed'); document.body.classList.toggle('sidebar-collapsed'); }
function toggleNotif(e){ e.stopPropagation(); document.getElementById('notifDropdown').classList.toggle('show'); }
document.addEventListener('click', ()=>{ const d=document.getElementById('notifDropdown'); if(d) d.classList.remove('show'); });
function filterNav(q){
  q = q.toLowerCase();
  document.querySelectorAll('#sidebarNav .nav-link').forEach(a=>{
    a.style.display = a.textContent.toLowerCase().includes(q) ? 'flex' : 'none';
  });
}
function globalSearchGo(){
  const q = document.getElementById('globalSearch').value;
  if(q) location.href = '/autohub/pages/products?search=' + encodeURIComponent(q);
}
/* Auto-active nav */
(function(){
  const cur = location.pathname.split('/').pop().replace('.php','');
  document.querySelectorAll('#sidebarNav .nav-link').forEach(a=>{
    if(a.dataset.page === cur) a.classList.add('active');
  });
  // Fill user from localStorage (same as api.js currentUser)
  try{
    const u = JSON.parse(localStorage.getItem('autohub_user') || '{}');
    const n = document.getElementById('userName'); if(n && u.name) n.textContent = u.name;
    const r = document.getElementById('userRole'); if(r) r.textContent = (u.role||'') + ' • ' + (u.tenant_name || u.tenant_id || '');
  }catch(e){}
})();
</script>
</body>
</html>