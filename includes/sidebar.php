<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="logo-icon">OA</div>
    <div class="brand-text">
      <div class="brand-name">OPTMS AutoHub</div>
      <div class="brand-sub">STEP 2 • API v1 • Multi-Tenant</div>
    </div>
    <button class="sidebar-close" onclick="toggleSidebar()">×</button>
  </div>

  <div class="sidebar-search">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input id="sidebarSearch" placeholder="Search menu..." oninput="filterNav(this.value)">
  </div>

  <nav class="sidebar-nav" id="sidebarNav">
    <div class="nav-section">MAIN</div>
    <a class="nav-link" data-page="dashboard" href="/autohub/pages/dashboard"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a>
    <a class="nav-link" data-page="pos" href="/autohub/pages/pos"><i class="fa-solid fa-cash-register"></i><span>POS Billing</span><span class="nav-badge">HOT</span></a>

    <div class="nav-section">CATALOG</div>
    <a class="nav-link" data-page="products" href="/autohub/pages/products"><i class="fa-solid fa-boxes-stacked"></i><span>Products</span></a>
    <a class="nav-link" data-page="inventory" href="/autohub/pages/inventory"><i class="fa-solid fa-warehouse"></i><span>Inventory</span></a>
    <a class="nav-link" data-page="stock-audit" href="/autohub/pages/stock-audit"><i class="fa-solid fa-clipboard-check"></i><span>Stock Audit</span></a>
    <a class="nav-link" data-page="batteries" href="/autohub/pages/batteries"><i class="fa-solid fa-car-battery"></i><span>Batteries</span></a>

    <div class="nav-section">TRANSACTIONS</div>
    <a class="nav-link" data-page="purchases" href="/autohub/pages/purchases"><i class="fa-solid fa-cart-flatbed"></i><span>Purchase</span></a>
    <a class="nav-link" data-page="sales" href="/autohub/pages/sales"><i class="fa-solid fa-file-invoice"></i><span>Sales</span></a>

    <div class="nav-section">PARTNERS</div>
    <a class="nav-link" data-page="customers" href="/autohub/pages/customers"><i class="fa-solid fa-users"></i><span>Customers</span></a>
    <a class="nav-link" data-page="suppliers" href="/autohub/pages/suppliers"><i class="fa-solid fa-truck-field"></i><span>Suppliers</span></a>

    <div class="nav-section">FINANCE</div>
    <a class="nav-link" data-page="accounts" href="/autohub/pages/accounts"><i class="fa-solid fa-sack-dollar"></i><span>Accounts</span></a>
    <a class="nav-link" data-page="reports" href="/autohub/pages/reports"><i class="fa-solid fa-chart-pie"></i><span>Reports</span></a>

    <div class="nav-section">ADMIN</div>
    <a class="nav-link" data-page="users" href="/autohub/pages/users"><i class="fa-solid fa-user-shield"></i><span>Users &amp; Roles</span></a>
    <a class="nav-link" data-page="tenants" href="/autohub/pages/tenants"><i class="fa-solid fa-building"></i><span>Tenants (Shops)</span></a>
    <a class="nav-link" data-page="audit-logs" href="/autohub/pages/audit-logs"><i class="fa-solid fa-clock-rotate-left"></i><span>Audit Logs</span></a>
    <a class="nav-link" data-page="settings" href="/autohub/pages/settings"><i class="fa-solid fa-gear"></i><span>Settings</span></a>
  </nav>

  <div class="sidebar-help">
    <div class="help-icon"><i class="fa-solid fa-headset"></i></div>
    <div><strong>Need help?</strong><small>Stock, billing or audit issue?</small></div>
    <a href="/autohub/pages/audit-logs">View logs →</a>
  </div>

  <div class="sidebar-user">
    <div class="avatar">SS</div>
    <div class="user-info">
      <strong id="userName">User</strong>
      <small id="userRole">Role • Shop</small>
    </div>
    <button class="logout-btn" onclick="logout()" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
  </div>
</aside>

<!-- TOPBAR / HEADER -->
<header class="topbar">
  <div class="topbar-left">
    <button class="icon-btn" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
    <div>
      <div class="topbar-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></div>
      <div class="breadcrumb"><a href="/autohub/pages/dashboard">Home</a> <span>/</span> <span><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></span></div>
    </div>
  </div>
  <div class="topbar-center">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input id="globalSearch" placeholder="Search products, customers, bills..." onkeydown="if(event.key==='Enter') globalSearchGo()">
  </div>
  <div class="topbar-right">
    <button class="icon-btn bell" onclick="toggleNotif(event)"><i class="fa-regular fa-bell"></i><span class="bell-dot">3</span></button>
    <div class="notif-dropdown" id="notifDropdown">
      <strong>Notifications</strong>
      <div>⚠️ 6 items low in stock</div>
      <div>✅ New sale — ₹2,450</div>
      <div>🔋 Battery warranty expiring</div>
      <a href="/autohub/pages/audit-logs">View all →</a>
    </div>
    <div class="top-avatar">SS</div>
  </div>
</header>