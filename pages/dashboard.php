<?php $pageTitle = 'Dashboard';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/sidebar.php'; ?>
<div class="main">
    <div class="topbar">
        <div>
            <div class="topbar-title">Dashboard</div>
            <small class="text-muted" id="shopLine">Loading your shop...</small>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm" onclick="location.href='/autohub/pages/stock-audit'"><i class="fa-solid fa-clipboard-check"></i> Stock Audit</button>
            <button class="btn btn-primary btn-sm" onclick="location.href='/autohub/pages/pos'"><i class="fa-solid fa-cash-register"></i> New Sale</button>
        </div>
    </div>

    <div class="p-3 p-lg-4 dash-wrap">
        <!-- WELCOME -->
        <div class="welcome-card">
            <div>
                <div class="welcome-eyebrow"><span class="dot"></span> <span id="todayDate"></span> • <span id="shopBadge">Shop</span></div>
                <h2 id="welcomeText">Welcome back 👋</h2>
                <p id="welcomeSub">Here's what's happening in your shop today.</p>
            </div>
            <div class="welcome-actions">
                <a href="/../pages/products" class="wa-btn"><i class="fa-solid fa-boxes-stacked"></i> Add Product</a>
                <a href="/../pages/customers" class="wa-btn"><i class="fa-solid fa-user-plus"></i> Add Customer</a>
                <a href="/../pages/reports" class="wa-btn wa-dark"><i class="fa-solid fa-chart-pie"></i> View Reports</a>
            </div>
            <div class="welcome-glow"></div>
        </div>

        <!-- KPIs -->
        <div class="kpi-grid">
            <div class="kpi-card kpi-blue">
                <div class="kpi-top"><span class="kpi-icon blue"><i class="fa-solid fa-indian-rupee-sign"></i></span><span class="kpi-trend up">▲ Today</span></div>
                <div class="kpi-label">Today's Sales</div>
                <div class="kpi-value" id="kpiSales">₹0</div>
                <div class="kpi-sub"><span id="kpiOrders">0</span> orders today • <a href="/autohub/pages/sales">View sales →</a></div>
            </div>
            <div class="kpi-card kpi-green">
                <div class="kpi-top"><span class="kpi-icon green"><i class="fa-solid fa-warehouse"></i></span><span class="kpi-trend">Stock Value</span></div>
                <div class="kpi-label">Stock Value (at Selling Price)</div>
                <div class="kpi-value" id="kpiStockValue">₹0</div>
                <div class="kpi-sub"><span id="kpiProducts">0</span> products • <span id="kpiUnits">0</span> units in stock</div>
            </div>
            <div class="kpi-card kpi-red">
                <div class="kpi-top"><span class="kpi-icon red"><i class="fa-solid fa-triangle-exclamation"></i></span><span class="kpi-trend down" id="lowBadge">0 Low</span></div>
                <div class="kpi-label">Low Stock Alert</div>
                <div class="kpi-value" id="kpiLow">0 Items</div>
                <div class="kpi-sub">Below min. stock • <a href="/autohub/pages/inventory">Reorder →</a></div>
            </div>
            <div class="kpi-card kpi-amber">
                <div class="kpi-top"><span class="kpi-icon amber"><i class="fa-solid fa-users"></i></span><span class="kpi-trend">Total</span></div>
                <div class="kpi-label">Customers &amp; Users</div>
                <div class="kpi-value" id="kpiCustomers">0</div>
                <div class="kpi-sub"><span id="kpiUsers">0</span> team users • <a href="/autohub/pages/users">Manage →</a></div>
            </div>
        </div>

        <!-- CHART + PAYMENT -->
        <div class="dash-grid-2">
            <div class="card-premium dash-card">
                <div class="dash-card-head">
                    <div>
                        <h6>Sales — Last 7 Days</h6><small>Revenue per day</small>
                    </div>
                    <select id="chartRange" class="form-select form-select-sm" style="width:auto" onchange="renderChart()">
                        <option value="7">Last 7 days</option>
                        <option value="30">Last 30 days</option>
                    </select>
                </div>
                <div style="height:260px"><canvas id="salesChart"></canvas></div>
                <div class="chart-foot"><span>Total in period: <strong id="chartTotal">₹0</strong></span><span>Avg / day: <strong id="chartAvg">₹0</strong></span></div>
            </div>

            <div class="card-premium dash-card">
                <div class="dash-card-head">
                    <div>
                        <h6>Payment Split</h6><small>How customers paid</small>
                    </div><span class="badge-live"><span class="dot"></span> LIVE</span>
                </div>
                <div style="height:200px"><canvas id="payChart"></canvas></div>
                <div class="pay-rows" id="payRows"></div>
            </div>
        </div>

        <!-- LOW STOCK + RECENT -->
        <div class="dash-grid-2">
            <div class="card-premium dash-card">
                <div class="dash-card-head">
                    <div>
                        <h6>⚠️ Low Stock — Reorder Now</h6><small>Products at or below min. stock</small>
                    </div><a href="/../pages/inventory" class="link-btn">View all →</a>
                </div>
                <div id="lowStockList">
                    <div class="empty">Checking stock...</div>
                </div>
            </div>

            <div class="card-premium dash-card">
                <div class="dash-card-head">
                    <div>
                        <h6>🕒 Recent Activity</h6><small>Audit log — who did what</small>
                    </div><a href="/autohub/pages/audit-logs" class="link-btn">All logs →</a>
                </div>
                <div id="auditList">
                    <div class="empty">Loading activity...</div>
                </div>
            </div>
        </div>

        <!-- RECENT SALES -->
        <div class="card-premium dash-card">
            <div class="dash-card-head">
                <div>
                    <h6>🧾 Recent Sales</h6><small>Latest bills in this shop</small>
                </div><a href="/autohub/pages/sales" class="link-btn">All sales →</a>
            </div>
            <div id="salesList">
                <div class="empty">Loading sales...</div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    requireAuth();
    const money = n => '₹' + Number(n || 0).toLocaleString('en-IN', {
        maximumFractionDigits: 0
    });
    const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;'
    } [c]));
    const fmtDate = s => {
        if (!s) return '-';
        return new Date(s.replace(' ', 'T')).toLocaleString('en-IN', {
            dateStyle: 'medium',
            timeStyle: 'short'
        });
    };

    let salesChart = null,
        payChart = null,
        allSales = [];

    document.getElementById('todayDate').textContent = new Date().toLocaleDateString('en-IN', {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    (async () => {
        const u = currentUser();
        document.getElementById('shopLine').textContent = 'Shop: ' + (u.tenant_name || u.tenant_id || '') + ' • Role: ' + (u.role || '');
        document.getElementById('shopBadge').textContent = u.tenant_name || 'My Shop';
        document.getElementById('welcomeText').textContent = 'Welcome back, ' + (u.name?.split(' ')[0] || 'Owner') + ' 👋';
        document.getElementById('welcomeSub').textContent = 'Here\'s what\'s happening in ' + (u.tenant_name || 'your shop') + ' today.';

        // Fetch all in parallel — failures become [] so dashboard never breaks
        const [products, sales, customers, users, logs] = await Promise.all([
            API.get('products').catch(() => []),
            API.get('sales').catch(() => []),
            API.get('customers').catch(() => []),
            API.get('users').catch(() => []),
            API.get('audit-logs?limit=6').catch(() => []),
        ]);
        allSales = Array.isArray(sales) ? sales : (sales?.data || []);

        // --- KPIs ---
        const today = new Date().toISOString().slice(0, 10);
        const todaySales = allSales.filter(s => String(s.created_at || '').slice(0, 10) === today);
        const todayTotal = todaySales.reduce((a, s) => a + Number(s.grand_total || s.total || s.amount || 0), 0);
        document.getElementById('kpiSales').textContent = money(todayTotal);
        document.getElementById('kpiOrders').textContent = todaySales.length;

        const stockValue = products.reduce((a, p) => a + Number(p.selling_price || 0) * Number(p.current_stock || 0), 0);
        const units = products.reduce((a, p) => a + Number(p.current_stock || 0), 0);
        document.getElementById('kpiStockValue').textContent = money(stockValue);
        document.getElementById('kpiProducts').textContent = products.length;
        document.getElementById('kpiUnits').textContent = units;

        const low = products.filter(p => Number(p.current_stock || 0) <= Number(p.min_stock || 5));
        document.getElementById('kpiLow').textContent = low.length + ' Items';
        document.getElementById('lowBadge').textContent = low.length + ' Low';
        document.getElementById('kpiCustomers').textContent = Array.isArray(customers) ? customers.length : 0;
        document.getElementById('kpiUsers').textContent = Array.isArray(users) ? users.length : 0;

        // --- Low Stock List ---
        document.getElementById('lowStockList').innerHTML = low.length ? low.slice(0, 5).map(p => `
    <div class="stock-row">
      <div><strong>${esc(p.name)}</strong><br><small>${esc(p.sku||'')} • ${esc(p.category||'')}</small></div>
      <div class="text-end"><span class="badge bg-danger">${p.current_stock} left</span><br><small>Min: ${p.min_stock||5}</small></div>
    </div>`).join('') : '<div class="empty">✅ All stock is healthy. No low-stock items.</div>';

        // --- Audit ---
        document.getElementById('auditList').innerHTML = logs.length ? logs.map(l => `
    <div class="audit-row"><span class="audit-dot"></span>
      <div><strong>${esc(l.user_name||'System')}</strong> ${esc(l.action)} <small>• ${esc(l.module)}</small><br><small class="text-muted">${fmtDate(l.created_at)}</small></div>
    </div>`).join('') : '<div class="empty">No activity yet — create a product or user to see it here.</div>';

        // --- Recent Sales ---
        document.getElementById('salesList').innerHTML = allSales.length ? allSales.slice(0, 5).map(s => `
    <div class="stock-row">
      <div><strong>${esc(s.invoice_no || s.id || 'Sale')}</strong><br><small>${esc(s.customer_name || 'Walk-in')} • ${fmtDate(s.created_at)}</small></div>
      <div class="text-end"><strong>${money(s.grand_total || s.total || 0)}</strong><br><small>${esc(s.payment_method || 'Cash')}</small></div>
    </div>`).join('') : '<div class="empty">No sales yet. Click <b>New Sale</b> to create your first bill.</div>';

        renderChart();
    })();

    function renderChart() {
        const days = parseInt(document.getElementById('chartRange').value || 7);
        const labels = [],
            data = [];
        for (let i = days - 1; i >= 0; i--) {
            const d = new Date();
            d.setDate(d.getDate() - i);
            const key = d.toISOString().slice(0, 10);
            labels.push(d.toLocaleDateString('en-IN', {
                day: 'numeric',
                month: 'short'
            }));
            data.push(allSales.filter(s => String(s.created_at || '').slice(0, 10) === key).reduce((a, s) => a + Number(s.grand_total || s.total || 0), 0));
        }
        const total = data.reduce((a, b) => a + b, 0);
        document.getElementById('chartTotal').textContent = money(total);
        document.getElementById('chartAvg').textContent = money(days ? total / days : 0);
        if (salesChart) salesChart.destroy();
        salesChart = new Chart(document.getElementById('salesChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Sales',
                    data,
                    backgroundColor: '#2457D6',
                    borderRadius: 8,
                    maxBarThickness: 32
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => '₹' + v
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        // Payment split — from real sales if present, else demo split
        let cash = 0,
            upi = 0,
            card = 0,
            other = 0;
        allSales.forEach(s => {
            const m = (s.payment_method || 'Cash').toLowerCase();
            const amt = Number(s.grand_total || s.total || 0);
            if (m.includes('upi')) upi += amt;
            else if (m.includes('card')) card += amt;
            else if (m.includes('cash')) cash += amt;
            else other += amt;
        });
        if (!allSales.length) {
            cash = 55;
            upi = 35;
            card = 10;
        }
        if (payChart) payChart.destroy();
        payChart = new Chart(document.getElementById('payChart'), {
            type: 'doughnut',
            data: {
                labels: ['Cash', 'UPI', 'Card', 'Other'],
                datasets: [{
                    data: [cash, upi, card, other],
                    backgroundColor: ['#2457D6', '#16A36A', '#F4A62A', '#98A2B3'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10
                        }
                    }
                }
            }
        });
        const tot = cash + upi + card + other || 1;
        document.getElementById('payRows').innerHTML = [
            ['Cash', cash, '#2457D6'],
            ['UPI', upi, '#16A36A'],
            ['Card', card, '#F4A62A']
        ].map(([l, v, c]) => `
    <div class="pay-row"><span><span class="pay-dot" style="background:${c}"></span>${l}</span><strong>${money(v)} • ${Math.round(v/tot*100)}%</strong></div>`).join('');
    }
</script>
<?php require __DIR__ . '/../includes/footer.php'; ?>