<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>AutoHub - purchases</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="/autohub/assets/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="logo-icon">OA</div>
            <div>
                <h5 class="m-0">OPTMS AutoHub</h5><small class="text-muted">FUTURE-PROOF • API v1</small>
            </div>
        </div>
        <div class="sidebar-nav" id="sidebarNav"></div>
        <div class="p-3 border-top">
            <div class="small fw-bold" id="userName">User</div>
            <div class="small text-muted" id="userRole"></div><button class="btn btn-sm btn-outline-danger mt-2" onclick="logout()">Logout</button>
        </div>
    </div>
    <div class="main">
        <div class="topbar"><span class="fw-bold">Purchases</span><span class="badge bg-success">API v1 • LIVE</span></div>
        <div class="p-3 p-lg-4">
            <h4 class="fw-bold">Purchases</h4>
            <p class="small text-muted">Calls <code>/api/v1/purchases</code> - Same URL in PHP today, Node tomorrow</p>
            <div class="card-premium p-4">
                <div id="data" class="small">Loading via API v1...</div>
            </div>
            <script>
                requireAuth();
                (async () => {
                    try {
                        const d = await API.get('purchases');
                        document.getElementById('data').textContent = JSON.stringify(d).slice(0, 500);
                    } catch (e) {
                        document.getElementById('data').textContent = 'API: ' + e.message;
                    }
                })();
            </script>
        </div>
    </div>
    <script src="/autohub/assets/js/api.js"></script>
    <script src="/autohub/assets/js/layout.js"></script>
</body>

</html>