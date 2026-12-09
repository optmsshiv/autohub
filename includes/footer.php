<footer class="app-footer">
  <span>© 2026 <strong>OPTMS AutoHub</strong> • API v1 • Bluehost Ready</span>
  <span class="footer-links">
    <a href="audit-logs">Audit Log</a>
    <a href="settings">Settings</a>
    <span class="version-badge">v2.0 • Light Classic • ../ paths</span>
  </span>
</footer>
</div><!-- /.app-layout -->
<script src="../assets/js/api.js"></script>
<script src="../assets/js/app.js"></script>
<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
    document.body.classList.toggle('sidebar-collapsed');
  }

  function toggleNotif(e) {
    e.stopPropagation();
    document.getElementById('notifDropdown').classList.toggle('show');
  }
  document.addEventListener('click', () => {
    const d = document.getElementById('notifDropdown');
    if (d) d.classList.remove('show');
  });

  function filterNav(q) {
    q = q.toLowerCase();
    document.querySelectorAll('#sidebarNav .nav-link').forEach(a => {
      a.style.display = a.textContent.toLowerCase().includes(q) ? 'flex' : 'none';
    });
  }

  function globalSearchGo() {
    const q = document.getElementById('globalSearch').value;
    if (q) location.href = 'products?search=' + encodeURIComponent(q);
  }
  (function() {
    const cur = location.pathname.split('/').pop().replace('.php', '');
    document.querySelectorAll('#sidebarNav .nav-link').forEach(a => {
      if (a.dataset.page === cur) a.classList.add('active');
    });
    try {
      const u = JSON.parse(localStorage.getItem('autohub_user') || '{}');
      const n = document.getElementById('userName');
      if (n && u.name) n.textContent = u.name;
      const r = document.getElementById('userRole');
      // if(r) r.textContent=(u.role||'')+' • '+(u.tenant_name||u.tenant_id||'');
      if (r) r.textContent = (u.role || '').replace('SUPER_ADMIN', 'SUPER ADMIN') + ' • ' + ((u.tenant_name || 'Demo').split(' ')[0]);
    } catch (e) {}
  })();
</script>
</body>

</html>