<?php $pageTitle='Products'; require __DIR__.'/../includes/header.php'; require __DIR__.'/../includes/sidebar.php'; ?>
<div class="main">
  <div class="p-3 p-lg-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div><h4 class="fw-bold m-0">Products</h4><small class="text-muted">Spare parts catalog • Calls <code>../api/v1/products</code></small></div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" onclick="load()">↻ Refresh</button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#m">+ Add Product</button>
      </div>
    </div>

    <div class="card-premium p-3 mt-3">
      <div class="row g-2 mb-3">
        <div class="col-md-4"><input id="search" class="form-control" placeholder="Search name, SKU, category..." oninput="load()"></div>
        <div class="col-md-3">
          <select id="catFilter" class="form-select" onchange="load()">
            <option value="">All Categories</option>
            <option>Two Wheeler</option><option>Four Wheeler</option><option>Batteries</option>
            <option>Engine Oil</option><option>Tyres</option><option>Brakes</option><option>Filters</option><option>Electrical</option><option>Lighting</option><option>Accessories</option>
          </select>
        </div>
        <div class="col-md-3">
          <select id="stockFilter" class="form-select" onchange="load()"><option value="">All Stock</option><option value="low">Low Stock Only</option><option value="out">Out of Stock</option></select>
        </div>
        <div class="col-md-2"><span class="badge bg-primary w-100 py-2" id="countBadge">0 products</span></div>
      </div>
      <div id="list"></div>
    </div>
  </div>

  <!-- Add Product Modal -->
  <div class="modal fade" id="m"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header"><h5>Add Product</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input id="f_name" class="form-control mb-2" placeholder="Product Name * e.g. Brake Pad - Splendor">
      <div class="row g-2"><div class="col-6"><input id="f_sku" class="form-control mb-2" placeholder="SKU (auto if blank)"></div><div class="col-6"><input id="f_brand" class="form-control mb-2" placeholder="Brand e.g. Bosch"></div></div>
      <select id="f_category" class="form-select mb-2"><option>Two Wheeler</option><option>Four Wheeler</option><option>Batteries</option><option>Engine Oil</option><option>Tyres</option><option>Brakes</option><option>Filters</option><option>Electrical</option><option>Lighting</option><option>Accessories</option></select>
      <div class="row g-2"><div class="col-4"><input id="f_buy" type="number" class="form-control mb-2" placeholder="Buy ₹"></div><div class="col-4"><input id="f_sell" type="number" class="form-control mb-2" placeholder="Sell ₹"></div><div class="col-4"><input id="f_mrp" type="number" class="form-control mb-2" placeholder="MRP ₹"></div></div>
      <div class="row g-2"><div class="col-4"><input id="f_stock" type="number" class="form-control mb-2" placeholder="Stock" value="0"></div><div class="col-4"><input id="f_min" type="number" class="form-control mb-2" placeholder="Min Stock" value="5"></div><div class="col-4"><input id="f_rack" class="form-control mb-2" placeholder="Rack e.g. A-12"></div></div>
      <button class="btn btn-primary w-100" onclick="createProduct()">Save Product</button>
      <div id="mmsg" class="small mt-2"></div>
    </div>
  </div></div></div>

  <?php require __DIR__.'/../includes/footer.php'; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
requireAuth();
const money = n => '₹' + Number(n||0).toLocaleString('en-IN');
const esc = s => String(s ?? '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
async function load(){
  try{
    const q=document.getElementById('search').value, cat=document.getElementById('catFilter').value, sf=document.getElementById('stockFilter').value;
    let d = await API.get('products' + (q ? '?search='+encodeURIComponent(q) : ''));
    if(cat) d = d.filter(p=>p.category===cat);
    if(sf==='low') d = d.filter(p=>Number(p.current_stock||0) <= Number(p.min_stock||5));
    if(sf==='out') d = d.filter(p=>Number(p.current_stock||0)===0);
    document.getElementById('countBadge').textContent = d.length + ' products';
    document.getElementById('list').innerHTML = d.length ? `<div class="table-responsive"><table class="table align-middle"><tr><th>Product</th><th>Category</th><th>Buy / Sell</th><th>Stock</th><th>Value</th></tr>${d.map(p=>{
      const stock=Number(p.current_stock||0), min=Number(p.min_stock||5);
      const badge = stock===0 ? '<span class="badge bg-danger">Out</span>' : stock<=min ? '<span class="badge bg-warning text-dark">Low</span>' : '<span class="badge bg-success">In Stock</span>';
      return `<tr><td><strong>${esc(p.name)}</strong><br><small>${esc(p.sku||'')} • ${esc(p.brand||'')} • Rack ${esc(p.rack||'-')}</small></td><td>${esc(p.category||'')}</td><td>₹${p.purchase_price} → <strong>₹${p.selling_price}</strong><br><small>MRP ₹${p.mrp||''} • Margin ₹${Number(p.selling_price||0)-Number(p.purchase_price||0)}</small></td><td>${stock} ${badge}<br><small>Min ${min}</small></td><td><strong>${money(Number(p.selling_price||0)*stock)}</strong></td></tr>`;
    }).join('')}</table></div>` : '<div class="empty">No products yet. Click <b>+ Add Product</b>.</div>';
  }catch(e){ document.getElementById('list').innerHTML = '<span class="text-danger">'+esc(e.message)+'</span>'; }
}
async function createProduct(){
  try{
    const body = {name:document.getElementById('f_name').value, sku:document.getElementById('f_sku').value, brand:document.getElementById('f_brand').value, category:document.getElementById('f_category').value, purchase_price:document.getElementById('f_buy').value||0, selling_price:document.getElementById('f_sell').value||0, mrp:document.getElementById('f_mrp').value||0, current_stock:document.getElementById('f_stock').value||0, min_stock:document.getElementById('f_min').value||5, rack:document.getElementById('f_rack').value};
    await API.post('products', body);
    toast('Product saved'); bootstrap.Modal.getInstance(document.getElementById('m')).hide(); load();
  }catch(e){ document.getElementById('mmsg').textContent = e.message; }
}
load();
</script>