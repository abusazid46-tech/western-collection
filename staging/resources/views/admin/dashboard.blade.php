<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard — Western Collection | Luxury Management</title>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <link rel="icon" type="image/png" href="/favicon.png" />
  <link rel="apple-touch-icon" href="/favicon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --bg-dark: #0a0b0e;
      --bg-surface: #12141a;
      --bg-card: #181b23;
      --bg-card-hover: #1e222d;
      --gold: #d4af37;
      --gold-light: #f3e5ab;
      --gold-gradient: linear-gradient(135deg, #bf953f, #fcf6ba, #b38728, #fbf5b7, #aa771c);
      --text-main: #f8f9fa;
      --text-muted: #9aa0a6;
      --border: rgba(255, 255, 255, 0.08);
      --border-gold: rgba(212, 175, 55, 0.3);
      --success: #10b981;
      --danger: #ef4444;
      --warning: #f59e0b;
      --info: #3b82f6;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
    body {
      background-color: var(--bg-dark);
      color: var(--text-main);
      min-height: 100vh;
      display: flex;
    }

    /* ── SIDEBAR ── */
    .sidebar {
      width: 270px;
      background: var(--bg-surface);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; bottom: 0; left: 0;
      z-index: 50;
      transition: width 0.3s;
    }
    .sidebar-brand {
      padding: 1.75rem 1.5rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      gap: 0.85rem;
    }
    .brand-logo-icon {
      width: 42px; height: 42px;
      border-radius: 10px;
      background: var(--gold-gradient);
      color: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      font-weight: bold;
    }
    .brand-names h2 {
      font-family: 'Cinzel', serif;
      font-size: 1.05rem;
      font-weight: 700;
      letter-spacing: 1px;
      color: #fff;
    }
    .brand-names span {
      font-size: 0.72rem;
      color: var(--gold);
      letter-spacing: 1px;
      text-transform: uppercase;
    }
    .nav-menu {
      list-style: none;
      padding: 1.5rem 0.85rem;
      flex: 1;
      overflow-y: auto;
    }
    .nav-label {
      font-size: 0.68rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: var(--text-muted);
      padding: 0 0.85rem 0.65rem;
      font-weight: 700;
    }
    .nav-item {
      margin-bottom: 0.35rem;
    }
    .nav-link {
      display: flex;
      align-items: center;
      gap: 0.85rem;
      padding: 0.75rem 1rem;
      border-radius: 10px;
      color: var(--text-muted);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 500;
      transition: all 0.2s;
      cursor: pointer;
    }
    .nav-link i { font-size: 1.1rem; width: 22px; text-align: center; }
    .nav-link:hover, .nav-link.active {
      background: rgba(212, 175, 55, 0.1);
      color: var(--gold-light);
    }
    .nav-link.active {
      border-left: 3px solid var(--gold);
      font-weight: 600;
    }
    .badge-count {
      margin-left: auto;
      background: var(--gold);
      color: #000;
      font-size: 0.72rem;
      font-weight: 700;
      padding: 0.15rem 0.45rem;
      border-radius: 20px;
    }
    .badge-new {
      background: var(--danger);
      color: #fff;
      animation: pulse 1.5s infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.7; transform: scale(1.08); }
    }
    .sidebar-footer {
      padding: 1.25rem;
      border-top: 1px solid var(--border);
    }
    .user-profile {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.5rem;
      border-radius: 10px;
      background: rgba(255, 255, 255, 0.03);
    }
    .user-avatar {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: var(--border-gold);
      color: var(--gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
    }
    .user-info { flex: 1; min-width: 0; }
    .user-name { font-size: 0.82rem; font-weight: 600; color: #fff; truncate; }
    .user-role { font-size: 0.7rem; color: var(--text-muted); }
    .logout-btn {
      color: var(--text-muted);
      font-size: 1rem;
      padding: 0.4rem;
      border-radius: 6px;
      cursor: pointer;
      border: none;
      background: none;
      transition: color 0.2s;
    }
    .logout-btn:hover { color: var(--danger); }

    /* ── MAIN CONTENT ── */
    .main-wrapper {
      margin-left: 270px;
      flex: 1;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .topbar {
      height: 70px;
      background: var(--bg-surface);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2rem;
      position: sticky;
      top: 0;
      z-index: 40;
    }
    .page-title {
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: 0.5px;
    }
    .topbar-right {
      display: flex;
      align-items: center;
      gap: 1.25rem;
    }
    .sync-status-pill {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(16, 185, 129, 0.1);
      border: 1px solid rgba(16, 185, 129, 0.3);
      color: #34d399;
      padding: 0.4rem 0.85rem;
      border-radius: 30px;
      font-size: 0.78rem;
      font-weight: 600;
    }
    .sync-dot {
      width: 8px; height: 8px;
      background: #10b981;
      border-radius: 50%;
      box-shadow: 0 0 8px #10b981;
      animation: pulse 1.8s infinite;
    }
    .btn-view-store {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(212, 175, 55, 0.12);
      border: 1px solid var(--border-gold);
      color: var(--gold-light);
      padding: 0.45rem 1rem;
      border-radius: 8px;
      text-decoration: none;
      font-size: 0.82rem;
      font-weight: 600;
      transition: all 0.2s;
    }
    .btn-view-store:hover {
      background: var(--gold);
      color: #000;
    }

    /* ── CONTENT BODY ── */
    .content-area {
      padding: 2rem;
      flex: 1;
    }
    .tab-section { display: none; }
    .tab-section.active { display: block; }

    /* ── KPI METRICS ── */
    .kpi-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }
    .kpi-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 14px;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      transition: transform 0.2s, border-color 0.2s;
    }
    .kpi-card:hover {
      transform: translateY(-2px);
      border-color: var(--border-gold);
    }
    .kpi-info h3 {
      font-size: 0.8rem;
      font-weight: 600;
      color: var(--text-muted);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin-bottom: 0.35rem;
    }
    .kpi-value {
      font-size: 1.8rem;
      font-weight: 700;
      color: #fff;
    }
    .kpi-sub {
      font-size: 0.72rem;
      color: var(--text-muted);
      margin-top: 0.2rem;
    }
    .kpi-icon {
      width: 50px; height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
    }
    .kpi-icon.gold { background: rgba(212, 175, 55, 0.15); color: var(--gold); }
    .kpi-icon.green { background: rgba(16, 185, 129, 0.15); color: var(--success); }
    .kpi-icon.red { background: rgba(239, 68, 68, 0.15); color: var(--danger); }
    .kpi-icon.blue { background: rgba(59, 130, 246, 0.15); color: var(--info); }

    /* ── TABLES & CARDS ── */
    .card-panel {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: 16px;
      overflow: hidden;
      margin-bottom: 2rem;
    }
    .panel-header {
      padding: 1.25rem 1.75rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
    }
    .panel-header h3 {
      font-size: 1.05rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .btn-gold {
      background: var(--gold-gradient);
      color: #000;
      border: none;
      padding: 0.6rem 1.2rem;
      border-radius: 10px;
      font-weight: 700;
      font-size: 0.85rem;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: opacity 0.2s, transform 0.2s;
    }
    .btn-gold:hover { opacity: 0.92; transform: translateY(-1px); }

    .data-table-wrapper {
      overflow-x: auto;
    }
    .data-table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }
    .data-table th {
      background: rgba(255, 255, 255, 0.02);
      padding: 0.95rem 1.5rem;
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: var(--text-muted);
      border-bottom: 1px solid var(--border);
    }
    .data-table td {
      padding: 1.1rem 1.5rem;
      font-size: 0.88rem;
      border-bottom: 1px solid rgba(255, 255, 255, 0.04);
      vertical-align: middle;
    }
    .data-table tbody tr:hover {
      background: rgba(255, 255, 255, 0.02);
    }
    .prod-thumb {
      width: 46px; height: 56px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .prod-cell {
      display: flex;
      align-items: center;
      gap: 0.95rem;
    }
    .prod-title { font-weight: 600; color: #fff; }
    .prod-category { font-size: 0.75rem; color: var(--gold); }

    /* Switch toggle */
    .switch {
      position: relative;
      display: inline-block;
      width: 44px;
      height: 24px;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .slider {
      position: absolute; cursor: pointer;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(255, 255, 255, 0.15);
      transition: .3s;
      border-radius: 24px;
    }
    .slider:before {
      position: absolute; content: "";
      height: 18px; width: 18px;
      left: 3px; bottom: 3px;
      background-color: white;
      transition: .3s;
      border-radius: 50%;
    }
    input:checked + .slider { background-color: var(--success); }
    input:checked + .slider:before { transform: translateX(20px); }

    .status-badge {
      padding: 0.25rem 0.65rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 600;
      display: inline-block;
    }
    .status-new { background: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3); }
    .status-contacted { background: rgba(59, 130, 246, 0.2); color: #60a5fa; border: 1px solid rgba(59, 130, 246, 0.3); }
    .status-confirmed { background: rgba(245, 158, 11, 0.2); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3); }
    .status-shipped { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }

    .btn-action {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--text-main);
      padding: 0.4rem 0.65rem;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.2s;
      font-size: 0.8rem;
    }
    .btn-action:hover { background: rgba(255, 255, 255, 0.15); }
    .btn-action.delete:hover { background: rgba(239, 68, 68, 0.2); color: var(--danger); border-color: rgba(239, 68, 68, 0.3); }
    .btn-whatsapp {
      background: #25d366;
      color: #fff;
      border: none;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      font-size: 0.78rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 0.3rem;
      text-decoration: none;
    }

    /* ── MODALS ── */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.75);
      backdrop-filter: blur(8px);
      z-index: 100;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }
    .modal-backdrop.show { display: flex; }
    .modal-box {
      background: var(--bg-surface);
      border: 1px solid var(--border-gold);
      border-radius: 16px;
      width: 100%;
      max-width: 600px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.8);
      padding: 2rem;
      position: relative;
    }
    .modal-close {
      position: absolute;
      top: 1.25rem; right: 1.25rem;
      background: none; border: none;
      color: var(--text-muted);
      font-size: 1.2rem; cursor: pointer;
    }
    .modal-title {
      font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;
      color: var(--gold-light);
    }
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
    }
    .form-field { margin-bottom: 1.15rem; }
    .form-field label {
      display: block; font-size: 0.8rem; font-weight: 600;
      color: var(--text-muted); margin-bottom: 0.4rem;
    }
    .form-field input, .form-field select, .form-field textarea {
      width: 100%;
      padding: 0.75rem 1rem;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      color: #fff;
      font-size: 0.9rem;
      outline: none;
    }
    .form-field input:focus, .form-field select:focus, .form-field textarea:focus {
      border-color: var(--gold);
    }

    /* ── TOAST NOTIFICATION ── */
    .toast-container {
      position: fixed;
      bottom: 2rem; right: 2rem;
      z-index: 200;
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }
    .toast-msg {
      background: #1e222d;
      border: 1px solid var(--border-gold);
      color: #fff;
      padding: 1rem 1.25rem;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-size: 0.88rem;
      animation: slideIn 0.3s ease;
    }
    @keyframes slideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="/assets/logo-icon.jpg" alt="Western Collection Crown Logo" class="brand-logo-icon" style="width:42px; height:42px; border-radius:10px; object-fit:cover; border:1px solid var(--border-gold);" />
      <div class="brand-names">
        <h2>WESTERN</h2>
        <span>Executive Suite</span>
      </div>
    </div>

    <ul class="nav-menu">
      <div class="nav-label">Store Operations</div>
      <li class="nav-item">
        <a class="nav-link active" onclick="switchTab('dashboard')">
          <i class="fa-solid fa-chart-pie"></i>
          <span>Overview</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" onclick="switchTab('products')">
          <i class="fa-solid fa-shirt"></i>
          <span>Products Catalog</span>
          <span class="badge-count" id="badgeProdCount">0</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" onclick="switchTab('categories')">
          <i class="fa-solid fa-layer-group"></i>
          <span>Categories</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" onclick="switchTab('slides')">
          <i class="fa-solid fa-images"></i>
          <span>Hero Banners</span>
        </a>
      </li>

      <div class="nav-label" style="margin-top: 1.5rem;">Customer Leads</div>
      <li class="nav-item">
        <a class="nav-link" onclick="switchTab('inquiries')">
          <i class="fa-brands fa-whatsapp"></i>
          <span>WhatsApp Orders</span>
          <span class="badge-count badge-new" id="badgeInquiryCount" style="display:none;">0</span>
        </a>
      </li>

      <div class="nav-label" style="margin-top: 1.5rem;">Live Configuration</div>
      <li class="nav-item">
        <a class="nav-link" onclick="switchTab('settings')">
          <i class="fa-solid fa-sliders"></i>
          <span>Store & Marquee</span>
        </a>
      </li>
    </ul>

    <div class="sidebar-footer">
      <div class="user-profile">
        <div class="user-avatar"><i class="fa-solid fa-user-shield"></i></div>
        <div class="user-info">
          <div class="user-name">{{ Auth::user()->name ?? 'Store Admin' }}</div>
          <div class="user-role">{{ Auth::user()->email ?? 'admin@westerncollection.in' }}</div>
        </div>
        <form action="/admin/logout" method="POST">
          @csrf
          <button type="submit" class="logout-btn" title="Logout"><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
        </form>
      </div>
    </div>
  </aside>

  <!-- MAIN WRAPPER -->
  <div class="main-wrapper">
    <!-- TOPBAR -->
    <header class="topbar">
      <h1 class="page-title" id="pageHeaderTitle">Executive Dashboard Overview</h1>
      <div class="topbar-right">
        <div class="sync-status-pill" id="syncPill" title="Any updates in this admin panel sync instantaneously with the customer storefront without reloading">
          <div class="sync-dot"></div>
          <span>Live Sync Active</span>
          <span style="font-size: 0.68rem; opacity: 0.7;" id="syncVerLabel">v...</span>
        </div>
        <a href="/" target="_blank" class="btn-view-store">
          <i class="fa-solid fa-arrow-up-right-from-square"></i>
          <span>View Live Store</span>
        </a>
      </div>
    </header>

    <!-- CONTENT AREA -->
    <main class="content-area">

      <!-- ── TAB 1: DASHBOARD OVERVIEW ── -->
      <section class="tab-section active" id="tab-dashboard">
        <div class="kpi-grid">
          <div class="kpi-card">
            <div class="kpi-info">
              <h3>Total Products</h3>
              <div class="kpi-value" id="kpiTotalProducts">--</div>
              <div class="kpi-sub" id="kpiInStockText">Loading inventory...</div>
            </div>
            <div class="kpi-icon gold"><i class="fa-solid fa-shirt"></i></div>
          </div>
          <div class="kpi-card">
            <div class="kpi-info">
              <h3>Customer Orders / Inquiries</h3>
              <div class="kpi-value" id="kpiTotalInquiries">--</div>
              <div class="kpi-sub" id="kpiNewInquiriesText">Via WhatsApp & Cart</div>
            </div>
            <div class="kpi-icon green"><i class="fa-brands fa-whatsapp"></i></div>
          </div>
          <div class="kpi-card">
            <div class="kpi-info">
              <h3>Active Categories</h3>
              <div class="kpi-value" id="kpiCategories">--</div>
              <div class="kpi-sub">Kurti, Plazo, Frock, Top...</div>
            </div>
            <div class="kpi-icon blue"><i class="fa-solid fa-layer-group"></i></div>
          </div>
          <div class="kpi-card">
            <div class="kpi-info">
              <h3>Out of Stock Alert</h3>
              <div class="kpi-value" id="kpiOutOfStock">0</div>
              <div class="kpi-sub">Items requiring restocking</div>
            </div>
            <div class="kpi-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
          </div>
        </div>

        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-solid fa-bolt" style="color:var(--gold);"></i> Recent Customer WhatsApp Inquiries</h3>
            <button class="btn-gold" onclick="switchTab('inquiries')"><i class="fa-solid fa-list"></i> View All Leads</button>
          </div>
          <div class="data-table-wrapper">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Customer Name & Phone</th>
                  <th>Order Summary</th>
                  <th>Amount</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="recentInquiriesBody">
                <tr><td colspan="6" style="text-align:center; padding: 2rem;">Loading recent orders...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ── TAB 2: PRODUCTS ── -->
      <section class="tab-section" id="tab-products">
        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-solid fa-shirt" style="color:var(--gold);"></i> Manage Products Catalog</h3>
            <div style="display:flex; gap:0.75rem;">
              <input type="text" id="prodSearchInput" placeholder="Search by name, category..." style="padding: 0.55rem 0.95rem; background:rgba(255,255,255,0.05); border:1px solid var(--border); border-radius:8px; color:#fff; font-size:0.85rem;" onkeyup="filterProductsTable()">
              <button class="btn-gold" onclick="openAddProductModal()"><i class="fa-solid fa-plus"></i> Add New Product</button>
            </div>
          </div>
          <div class="data-table-wrapper">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Product</th>
                  <th>Category</th>
                  <th>Price</th>
                  <th>Badge</th>
                  <th>In Stock</th>
                  <th>Featured</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="productsTableBody">
                <tr><td colspan="7" style="text-align:center; padding: 2rem;">Loading catalog...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ── TAB 3: CATEGORIES ── -->
      <section class="tab-section" id="tab-categories">
        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-solid fa-layer-group" style="color:var(--gold);"></i> Categories Management</h3>
            <button class="btn-gold" onclick="openAddCategoryModal()"><i class="fa-solid fa-plus"></i> Add Category</button>
          </div>
          <div class="data-table-wrapper">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Category Name</th>
                  <th>Slug</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="categoriesTableBody">
                <tr><td colspan="5" style="text-align:center; padding: 2rem;">Loading categories...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ── TAB 4: HERO BANNERS ── -->
      <section class="tab-section" id="tab-slides">
        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-solid fa-images" style="color:var(--gold);"></i> Auto-Scrolling Hero Slides</h3>
            <button class="btn-gold" onclick="openAddSlideModal()"><i class="fa-solid fa-plus"></i> Add New Slide</button>
          </div>
          <div class="data-table-wrapper">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Preview</th>
                  <th>Tag & Title</th>
                  <th>Subtitle</th>
                  <th>Active on Site</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="slidesTableBody">
                <tr><td colspan="5" style="text-align:center; padding: 2rem;">Loading hero slides...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ── TAB 5: INQUIRIES ── -->
      <section class="tab-section" id="tab-inquiries">
        <div class="card-panel">
          <div class="panel-header">
            <h3><i class="fa-brands fa-whatsapp" style="color:#25d366;"></i> Customer WhatsApp Inquiries & Orders</h3>
            <button class="btn-action" onclick="loadInquiries()"><i class="fa-solid fa-rotate"></i> Refresh Leads</button>
          </div>
          <div class="data-table-wrapper">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Date & Time</th>
                  <th>Order #</th>
                  <th>Customer Details</th>
                  <th>Items Ordered</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>WhatsApp Chat</th>
                </tr>
              </thead>
              <tbody id="inquiriesTableBody">
                <tr><td colspan="7" style="text-align:center; padding: 2rem;">Loading inquiries...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- ── TAB 6: SETTINGS ── -->
      <section class="tab-section" id="tab-settings">
        <div class="card-panel" style="max-width: 800px;">
          <div class="panel-header">
            <h3><i class="fa-solid fa-sliders" style="color:var(--gold);"></i> Store Settings & Announcement Bar</h3>
          </div>
          <form id="settingsForm" style="padding: 1.75rem;" onsubmit="saveStoreSettings(event)">
            <div class="form-field">
              <label>Top Scrolling Marquee Announcement Bar</label>
              <textarea id="set_announcement" rows="3" placeholder="Enter promotional text shown at top of website..."></textarea>
              <small style="color:var(--text-muted); font-size:0.75rem;">Changes take effect immediately on the live website via Real-Time Sync.</small>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label>Store Name</label>
                <input type="text" id="set_store_name">
              </div>
              <div class="form-field">
                <label>Tagline</label>
                <input type="text" id="set_tagline">
              </div>
            </div>

            <div class="form-row">
              <div class="form-field">
                <label>Contact Phone</label>
                <input type="text" id="set_phone">
              </div>
              <div class="form-field">
                <label>WhatsApp Order Number (without + symbol)</label>
                <input type="text" id="set_whatsapp">
              </div>
            </div>

            <div class="form-field">
              <label>Physical Store Address (Fancy Bazar, Guwahati)</label>
              <input type="text" id="set_address">
            </div>

            <button type="submit" class="btn-gold" style="margin-top: 0.5rem;"><i class="fa-solid fa-floppy-disk"></i> Save & Sync Live to Website</button>
          </form>
        </div>
      </section>

    </main>
  </div>

  <!-- ── MODAL: PRODUCT ── -->
  <div class="modal-backdrop" id="productModal">
    <div class="modal-box" style="max-width: 680px;">
      <button class="modal-close" onclick="closeProductModal()"><i class="fa-solid fa-xmark"></i></button>
      <h2 class="modal-title" id="productModalTitle">Add Luxury Garment (2-3 Image Views)</h2>
      <form id="productForm" onsubmit="submitProductForm(event)" enctype="multipart/form-data">
        <input type="hidden" id="prod_id">

        <div class="form-field">
          <label>Product Title *</label>
          <input type="text" id="prod_title" required placeholder="e.g. Olive Green Floral Printed Kurti">
        </div>

        <div class="form-row">
          <div class="form-field">
            <label>Category *</label>
            <select id="prod_category" required>
              <option value="Kurti">Kurti</option>
              <option value="Plazo">Plazo</option>
              <option value="Frock">Frock</option>
              <option value="Top">Top</option>
              <option value="Legins">Legins</option>
              <option value="Skirt">Skirt</option>
              <option value="Jeans Pant">Jeans Pant</option>
            </select>
          </div>
          <div class="form-field">
            <label>Promotional Badge / Tag</label>
            <input type="text" id="prod_badge" placeholder="Best Seller, Trending, Hot Deal, New">
          </div>
        </div>

        <div class="form-row">
          <div class="form-field">
            <label>Offer Price (Selling Price ₹) *</label>
            <input type="number" id="prod_price" step="0.01" required placeholder="165" oninput="calcDiscountPreview()">
          </div>
          <div class="form-field">
            <label>Actual MRP (Original Price ₹)</label>
            <input type="number" id="prod_original_price" step="0.01" placeholder="190" oninput="calcDiscountPreview()">
            <small id="discountPreviewText" style="color:var(--success); font-weight:700; font-size:0.75rem; display:block; margin-top:2px;"></small>
          </div>
        </div>

        <div class="form-row">
          <div class="form-field">
            <label>Fabric & Material</label>
            <input type="text" id="prod_fabric" placeholder="e.g. Cotton / Chanderi Silk / Georgette" value="Pure Cotton">
          </div>
          <div class="form-field">
            <label>Color</label>
            <input type="text" id="prod_color" placeholder="e.g. Olive Green / Royal Wine / Peach" value="Olive Green">
          </div>
        </div>

        <div class="form-field">
          <label>Available Sizes</label>
          <input type="text" id="prod_sizes" value="S, M, L, XL, XXL, XXXL" placeholder="e.g. S, M, L, XL, XXL">
        </div>

        <div class="form-field">
          <label>Garment Description & Care Highlights</label>
          <textarea id="prod_description" rows="2" placeholder="Premium floral embroidered kurti with square neckline, 3/4 sleeves, comfortable breathable fabric..."></textarea>
        </div>

        <!-- IMAGE 1: MAIN PHOTO (FRONT VIEW) -->
        <div class="form-field" style="background:rgba(255,255,255,0.02); padding:1rem; border-radius:10px; border:1px dashed var(--border-gold);">
          <label style="color:var(--gold-light); font-weight:700;"><i class="fa-solid fa-camera"></i> Primary Photo 1 (Front View) *</label>
          <input type="file" id="prod_image_file" accept="image/*">
          <input type="text" id="prod_image_url" placeholder="Or enter image URL (e.g. assets/product_kurti.jpg)" style="margin-top:0.4rem;">
        </div>

        <!-- IMAGES 2 & 3: ADDITIONAL GALLERY PHOTOS -->
        <div class="form-field" style="background:rgba(255,255,255,0.02); padding:1rem; border-radius:10px; border:1px dashed var(--border); margin-top:0.75rem;">
          <label style="color:var(--text-main); font-weight:700;"><i class="fa-solid fa-images"></i> Additional 2–3 Photos (Back View, Angle, Close-Up)</label>
          <input type="file" id="prod_gallery_files" accept="image/*" multiple>
          <input type="text" id="prod_gallery_urls" placeholder="Or comma-separated image URLs (e.g. assets/product_kurti.jpg, assets/hero_banner2.jpg)" style="margin-top:0.4rem;">
          <small style="color:var(--text-muted); font-size:0.72rem;">These create the side-by-side thumbnail strip shown on product pages (like Meesho/Myntra).</small>
        </div>

        <div class="form-row" style="margin-top: 1rem;">
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <input type="checkbox" id="prod_in_stock" checked style="width:18px; height:18px;">
            <label for="prod_in_stock" style="margin:0; font-size:0.85rem; color:#fff;">Available In Stock</label>
          </div>
          <div style="display:flex; align-items:center; gap:0.5rem;">
            <input type="checkbox" id="prod_is_featured" checked style="width:18px; height:18px;">
            <label for="prod_is_featured" style="margin:0; font-size:0.85rem; color:#fff;">Featured on Homepage</label>
          </div>
        </div>

        <button type="submit" class="btn-gold" style="width:100%; margin-top:1.5rem; justify-content:center; padding:0.85rem;">
          <i class="fa-solid fa-floppy-disk"></i> Save & Broadcast Live with Multi-Photos
        </button>
      </form>
    </div>
  </div>

  <!-- ── MODAL: HERO SLIDE ── -->
  <div class="modal-backdrop" id="slideModal">
    <div class="modal-box">
      <button class="modal-close" onclick="closeSlideModal()"><i class="fa-solid fa-xmark"></i></button>
      <h2 class="modal-title">Add Auto-Scrolling Hero Slide</h2>
      <form id="slideForm" onsubmit="submitSlideForm(event)" enctype="multipart/form-data">
        <div class="form-field">
          <label>Slide Tag</label>
          <input type="text" id="slide_tag" placeholder="e.g. AUTUMN/FESTIVE 2026">
        </div>
        <div class="form-field">
          <label>Slide Headline *</label>
          <input type="text" id="slide_title" required placeholder="e.g. Elegance Redefined">
        </div>
        <div class="form-field">
          <label>Subtitle / Description</label>
          <textarea id="slide_subtitle" rows="2" placeholder="Discover Guwahati's most exclusive collection..."></textarea>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Button Text</label>
            <input type="text" id="slide_button_text" value="Shop New Arrivals">
          </div>
          <div class="form-field">
            <label>Button Target URL</label>
            <input type="text" id="slide_button_url" value="#products">
          </div>
        </div>
        <div class="form-field">
          <label>Banner Image</label>
          <input type="file" id="slide_image_file" accept="image/*">
          <input type="text" id="slide_image_url" placeholder="Or enter existing path, e.g. assets/hero_banner.jpg" style="margin-top:0.4rem;">
        </div>
        <button type="submit" class="btn-gold" style="width:100%; margin-top:1rem; justify-content:center;">
          <i class="fa-solid fa-plus"></i> Publish Slide to Live Hero Carousel
        </button>
      </form>
    </div>
  </div>

  <!-- ── MODAL: CATEGORY ── -->
  <div class="modal-backdrop" id="categoryModal">
    <div class="modal-box">
      <button class="modal-close" onclick="closeCategoryModal()"><i class="fa-solid fa-xmark"></i></button>
      <h2 class="modal-title">Add Garment Category</h2>
      <form id="categoryForm" onsubmit="submitCategoryForm(event)" enctype="multipart/form-data">
        <div class="form-field">
          <label>Category Name *</label>
          <input type="text" id="cat_name" required placeholder="e.g. Designer Dupattas">
        </div>
        <div class="form-field">
          <label>Category Image</label>
          <input type="file" id="cat_image_file" accept="image/*">
          <input type="text" id="cat_image_url" placeholder="Or image path, e.g. assets/product_kurti.jpg" style="margin-top:0.4rem;">
        </div>
        <button type="submit" class="btn-gold" style="width:100%; margin-top:1rem; justify-content:center;">
          <i class="fa-solid fa-plus"></i> Save Category
        </button>
      </form>
    </div>
  </div>

  <!-- TOAST CONTAINER -->
  <div class="toast-container" id="toastContainer"></div>

  <script>
    let ALL_PRODUCTS = [];
    let LAST_INQUIRY_COUNT = null;

    // TAB SWITCHER
    function switchTab(tabId) {
      document.querySelectorAll('.tab-section').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));

      const targetSection = document.getElementById('tab-' + tabId);
      if (targetSection) targetSection.classList.add('active');

      const links = document.querySelectorAll('.nav-link');
      links.forEach(l => {
        if (l.getAttribute('onclick')?.includes(tabId)) l.classList.add('active');
      });

      const titles = {
        dashboard: 'Executive Dashboard Overview',
        products: 'Garment Products Catalog',
        categories: 'Garment Categories Manager',
        slides: 'Hero Carousel & Banners',
        inquiries: 'Customer WhatsApp Leads & Inquiries',
        settings: 'Store Configuration & Live Announcement'
      };
      document.getElementById('pageHeaderTitle').textContent = titles[tabId] || 'Admin Dashboard';

      if (tabId === 'products') loadProducts();
      if (tabId === 'categories') loadCategories();
      if (tabId === 'slides') loadSlides();
      if (tabId === 'inquiries') loadInquiries();
      if (tabId === 'settings') loadSettings();
    }

    // TOAST HELPER
    function showToast(msg, icon = 'fa-check-circle', isGold = true) {
      const container = document.getElementById('toastContainer');
      const toast = document.createElement('div');
      toast.className = 'toast-msg';
      toast.innerHTML = `<i class="fa-solid ${icon}" style="color:${isGold ? 'var(--gold)' : 'var(--success)'}; font-size:1.1rem;"></i> <span>${msg}</span>`;
      container.appendChild(toast);
      setTimeout(() => { toast.remove(); }, 4000);
    }

    // LOAD DASHBOARD STATS
    async function loadStats() {
      try {
        const res = await fetch('/admin/stats');
        const data = await res.json();
        if (data.success) {
          const s = data.stats;
          document.getElementById('kpiTotalProducts').textContent = s.total_products;
          document.getElementById('kpiInStockText').textContent = `${s.in_stock} In Stock • ₹${Math.round(s.inventory_value).toLocaleString('en-IN')} Value`;
          document.getElementById('kpiTotalInquiries').textContent = s.total_inquiries;
          document.getElementById('kpiNewInquiriesText').textContent = `${s.new_inquiries} New uncontacted leads`;
          document.getElementById('kpiCategories').textContent = s.categories;
          document.getElementById('kpiOutOfStock').textContent = s.out_of_stock;
          document.getElementById('badgeProdCount').textContent = s.total_products;
          document.getElementById('syncVerLabel').textContent = 'v' + s.sync_version.slice(-4);

          if (s.new_inquiries > 0) {
            const b = document.getElementById('badgeInquiryCount');
            b.textContent = s.new_inquiries;
            b.style.display = 'inline-block';
          }

          // Check if new inquiry arrived to trigger notification
          if (LAST_INQUIRY_COUNT !== null && s.total_inquiries > LAST_INQUIRY_COUNT) {
            showToast('🔔 New Customer WhatsApp Order received!', 'fa-bell');
          }
          LAST_INQUIRY_COUNT = s.total_inquiries;

          // Render recent inquiries
          renderRecentInquiries(data.recent_inquiries || []);
        }
      } catch (e) {
        console.error('Failed to load stats', e);
      }
    }

    function renderRecentInquiries(inquiries) {
      const tbody = document.getElementById('recentInquiriesBody');
      if (!inquiries.length) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:1.5rem; color:var(--text-muted);">No inquiries logged yet. Customers ordering on WhatsApp will appear here automatically.</td></tr>';
        return;
      }
      tbody.innerHTML = inquiries.map(inq => {
        const phone = inq.customer_phone || '';
        const cleanPhone = phone.replace(/\D/g, '');
        const waLink = cleanPhone ? `https://wa.me/${cleanPhone.startsWith('91') ? cleanPhone : '91' + cleanPhone}` : '#';

        return `
          <tr>
            <td style="font-family:monospace; font-weight:700; color:var(--gold);">${inq.order_no}</td>
            <td>
              <div style="font-weight:600; color:#fff;">${escapeHtml(inq.customer_name || 'Guest')}</div>
              <div style="font-size:0.75rem; color:var(--text-muted);">${escapeHtml(inq.customer_phone || 'WhatsApp')}</div>
            </td>
            <td style="max-width:250px; font-size:0.8rem; color:#d1d5db;">${escapeHtml(inq.items_summary || '')}</td>
            <td style="font-weight:700; color:var(--gold);">₹${Number(inq.total_amount).toLocaleString('en-IN')}</td>
            <td><span class="status-badge status-${(inq.status || 'new').toLowerCase()}">${inq.status}</span></td>
            <td>
              ${cleanPhone ? `<a href="${waLink}" target="_blank" class="btn-whatsapp"><i class="fa-brands fa-whatsapp"></i> Chat</a>` : '—'}
            </td>
          </tr>
        `;
      }).join('');
    }

    // ── PRODUCTS MANAGEMENT ──
    async function loadProducts() {
      try {
        const res = await fetch('/admin/api/products');
        const data = await res.json();
        if (data.success) {
          ALL_PRODUCTS = data.products || [];
          renderProductsTable(ALL_PRODUCTS);
        }
      } catch (e) {
        console.error('Error loading products', e);
      }
    }

    function renderProductsTable(products) {
      const tbody = document.getElementById('productsTableBody');
      if (!products.length) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:2rem;">No products found.</td></tr>';
        return;
      }
      tbody.innerHTML = products.map(p => `
        <tr>
          <td>
            <div class="prod-cell">
              <img src="/${p.image_url}" class="prod-thumb" onerror="this.src='/assets/product_kurti.jpg'">
              <div>
                <div class="prod-title">${escapeHtml(p.title)}</div>
                <div style="font-size:0.72rem; color:var(--text-muted);">Sizes: ${escapeHtml(p.sizes || 'M, L, XL')}</div>
              </div>
            </div>
          </td>
          <td><span class="prod-category">${escapeHtml(p.category)}</span></td>
          <td>
            <div style="font-weight:700; color:var(--gold);">₹${Number(p.price).toLocaleString('en-IN')}</div>
            ${p.original_price ? `<div style="font-size:0.72rem; text-decoration:line-through; color:var(--text-muted);">₹${Number(p.original_price).toLocaleString('en-IN')}</div>` : ''}
          </td>
          <td>${p.badge ? `<span style="background:rgba(212,175,55,0.15); color:var(--gold-light); font-size:0.72rem; padding:0.2rem 0.5rem; border-radius:4px; font-weight:600;">${escapeHtml(p.badge)}</span>` : '—'}</td>
          <td>
            <label class="switch">
              <input type="checkbox" ${p.in_stock ? 'checked' : ''} onchange="toggleProductStock(${p.id})">
              <span class="slider"></span>
            </label>
          </td>
          <td>${p.is_featured ? '<i class="fa-solid fa-star" style="color:var(--gold);" title="Featured on home"></i>' : '<span style="color:var(--text-muted);">—</span>'}</td>
          <td>
            <div style="display:flex; gap:0.4rem;">
              <button class="btn-action" onclick="editProduct(${p.id})" title="Edit Details"><i class="fa-solid fa-pen-to-square"></i></button>
              <button class="btn-action delete" onclick="deleteProduct(${p.id})" title="Delete Product"><i class="fa-solid fa-trash"></i></button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    function filterProductsTable() {
      const q = document.getElementById('prodSearchInput').value.toLowerCase();
      const filtered = ALL_PRODUCTS.filter(p =>
        p.title.toLowerCase().includes(q) ||
        p.category.toLowerCase().includes(q) ||
        (p.badge && p.badge.toLowerCase().includes(q))
      );
      renderProductsTable(filtered);
    }

    async function toggleProductStock(id) {
      try {
        const res = await fetch(`/admin/api/products/${id}/toggle-stock`, { method: 'POST' });
        const data = await res.json();
        if (data.success) {
          showToast(data.message, 'fa-bolt');
          loadStats();
        }
      } catch (e) {
        showToast('Error updating stock', 'fa-triangle-exclamation', false);
      }
    }

    async function deleteProduct(id) {
      if (!confirm('Are you sure you want to delete this product? It will be removed instantly from the live storefront.')) return;
      try {
        const res = await fetch(`/admin/api/products/${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (data.success) {
          showToast(data.message, 'fa-trash');
          loadProducts();
          loadStats();
        }
      } catch (e) {
        showToast('Delete failed', 'fa-triangle-exclamation', false);
      }
    }

    function calcDiscountPreview() {
      const price = parseFloat(document.getElementById('prod_price').value);
      const orig = parseFloat(document.getElementById('prod_original_price').value);
      const text = document.getElementById('discountPreviewText');
      if (orig && price && orig > price) {
        const pct = Math.round(((orig - price) / orig) * 100);
        text.textContent = `Offer: ${pct}% OFF (Save ₹${(orig - price).toFixed(0)})`;
      } else {
        text.textContent = '';
      }
    }

    function openAddProductModal() {
      document.getElementById('productForm').reset();
      document.getElementById('prod_id').value = '';
      document.getElementById('prod_fabric').value = 'Pure Cotton';
      document.getElementById('prod_color').value = 'Olive Green';
      document.getElementById('prod_sizes').value = 'S, M, L, XL, XXL, XXXL';
      document.getElementById('discountPreviewText').textContent = '';
      document.getElementById('productModalTitle').textContent = 'Add Luxury Garment (2-3 Image Views)';
      document.getElementById('productModal').classList.add('show');
    }

    function editProduct(id) {
      const p = ALL_PRODUCTS.find(item => item.id === id);
      if (!p) return;
      document.getElementById('prod_id').value = p.id;
      document.getElementById('prod_title').value = p.title;
      document.getElementById('prod_category').value = p.category;
      document.getElementById('prod_price').value = p.price;
      document.getElementById('prod_original_price').value = p.original_price || '';
      document.getElementById('prod_fabric').value = p.fabric || 'Pure Cotton';
      document.getElementById('prod_color').value = p.color || '';
      document.getElementById('prod_badge').value = p.badge || '';
      document.getElementById('prod_sizes').value = p.sizes || 'S, M, L, XL, XXL, XXXL';
      document.getElementById('prod_description').value = p.description || '';
      document.getElementById('prod_image_url').value = p.image_url || '';
      let galleryStr = '';
      if (Array.isArray(p.gallery_images)) {
        galleryStr = p.gallery_images.join(', ');
      } else if (p.gallery_images) {
        galleryStr = p.gallery_images;
      }
      document.getElementById('prod_gallery_urls').value = galleryStr;
      document.getElementById('prod_in_stock').checked = Boolean(p.in_stock);
      document.getElementById('prod_is_featured').checked = Boolean(p.is_featured);
      calcDiscountPreview();
      document.getElementById('productModalTitle').textContent = 'Edit Product: ' + p.title;
      document.getElementById('productModal').classList.add('show');
    }

    function closeProductModal() {
      document.getElementById('productModal').classList.remove('show');
    }

    async function submitProductForm(e) {
      e.preventDefault();
      const id = document.getElementById('prod_id').value;
      const formData = new FormData();
      formData.append('title', document.getElementById('prod_title').value);
      formData.append('category', document.getElementById('prod_category').value);
      formData.append('price', document.getElementById('prod_price').value);
      formData.append('original_price', document.getElementById('prod_original_price').value);
      formData.append('fabric', document.getElementById('prod_fabric').value);
      formData.append('color', document.getElementById('prod_color').value);
      formData.append('badge', document.getElementById('prod_badge').value);
      formData.append('sizes', document.getElementById('prod_sizes').value);
      formData.append('description', document.getElementById('prod_description').value);
      formData.append('image_url', document.getElementById('prod_image_url').value);
      formData.append('gallery_urls', document.getElementById('prod_gallery_urls').value);
      formData.append('in_stock', document.getElementById('prod_in_stock').checked ? '1' : '0');
      formData.append('is_featured', document.getElementById('prod_is_featured').checked ? '1' : '0');

      const fileInput = document.getElementById('prod_image_file');
      if (fileInput.files[0]) {
        formData.append('image', fileInput.files[0]);
      }

      const galleryInput = document.getElementById('prod_gallery_files');
      if (galleryInput && galleryInput.files.length > 0) {
        for (let i = 0; i < galleryInput.files.length; i++) {
          formData.append('images[]', galleryInput.files[i]);
        }
      }

      const url = id ? `/admin/api/products/${id}` : '/admin/api/products';
      try {
        const res = await fetch(url, { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
          showToast(data.message, 'fa-check-circle');
          closeProductModal();
          loadProducts();
          loadStats();
        } else {
          alert(data.message || 'Error saving product');
        }
      } catch (err) {
        showToast('Error saving product', 'fa-triangle-exclamation', false);
      }
    }

    // ── CATEGORIES ──
    async function loadCategories() {
      try {
        const res = await fetch('/admin/api/categories');
        const data = await res.json();
        if (data.success) {
          const tbody = document.getElementById('categoriesTableBody');
          tbody.innerHTML = data.categories.map(c => `
            <tr>
              <td><img src="/${c.image_url}" class="prod-thumb" onerror="this.src='/assets/product_kurti.jpg'"></td>
              <td style="font-weight:700; color:#fff;">${escapeHtml(c.name)}</td>
              <td style="font-family:monospace; color:var(--text-muted);">${escapeHtml(c.slug)}</td>
              <td><span class="status-badge status-shipped">Active</span></td>
              <td>
                <button class="btn-action delete" onclick="deleteCategory(${c.id})"><i class="fa-solid fa-trash"></i></button>
              </td>
            </tr>
          `).join('');
        }
      } catch (e) {
        console.error('Error loading categories', e);
      }
    }

    function openAddCategoryModal() {
      document.getElementById('categoryForm').reset();
      document.getElementById('categoryModal').classList.add('show');
    }
    function closeCategoryModal() {
      document.getElementById('categoryModal').classList.remove('show');
    }
    async function submitCategoryForm(e) {
      e.preventDefault();
      const formData = new FormData();
      formData.append('name', document.getElementById('cat_name').value);
      formData.append('image_url', document.getElementById('cat_image_url').value);
      const f = document.getElementById('cat_image_file');
      if (f.files[0]) formData.append('image', f.files[0]);

      const res = await fetch('/admin/api/categories', { method: 'POST', body: formData });
      const data = await res.json();
      if (data.success) {
        showToast(data.message);
        closeCategoryModal();
        loadCategories();
        loadStats();
      }
    }
    async function deleteCategory(id) {
      if (!confirm('Delete this category?')) return;
      const res = await fetch(`/admin/api/categories/${id}`, { method: 'DELETE' });
      const data = await res.json();
      if (data.success) { showToast(data.message); loadCategories(); loadStats(); }
    }

    // ── HERO SLIDES ──
    async function loadSlides() {
      try {
        const res = await fetch('/admin/api/slides');
        const data = await res.json();
        if (data.success) {
          const tbody = document.getElementById('slidesTableBody');
          tbody.innerHTML = data.slides.map(s => `
            <tr>
              <td><img src="/${s.image_url}" style="width:100px; height:50px; object-fit:cover; border-radius:6px; border:1px solid var(--border);"></td>
              <td>
                <div style="font-size:0.72rem; color:var(--gold); font-weight:700;">${escapeHtml(s.tag || '')}</div>
                <div style="font-weight:700; color:#fff;">${escapeHtml(s.title)}</div>
              </td>
              <td style="max-width:240px; font-size:0.8rem; color:var(--text-muted);">${escapeHtml(s.subtitle || '')}</td>
              <td>
                <label class="switch">
                  <input type="checkbox" ${s.is_active ? 'checked' : ''} onchange="toggleSlide(${s.id})">
                  <span class="slider"></span>
                </label>
              </td>
              <td>
                <button class="btn-action delete" onclick="deleteSlide(${s.id})"><i class="fa-solid fa-trash"></i></button>
              </td>
            </tr>
          `).join('');
        }
      } catch (e) { console.error('Error loading slides', e); }
    }
    function openAddSlideModal() {
      document.getElementById('slideForm').reset();
      document.getElementById('slideModal').classList.add('show');
    }
    function closeSlideModal() {
      document.getElementById('slideModal').classList.remove('show');
    }
    async function submitSlideForm(e) {
      e.preventDefault();
      const formData = new FormData();
      formData.append('title', document.getElementById('slide_title').value);
      formData.append('tag', document.getElementById('slide_tag').value);
      formData.append('subtitle', document.getElementById('slide_subtitle').value);
      formData.append('button_text', document.getElementById('slide_button_text').value);
      formData.append('button_url', document.getElementById('slide_button_url').value);
      formData.append('image_url', document.getElementById('slide_image_url').value);
      const f = document.getElementById('slide_image_file');
      if (f.files[0]) formData.append('image', f.files[0]);

      const res = await fetch('/admin/api/slides', { method: 'POST', body: formData });
      const data = await res.json();
      if (data.success) {
        showToast(data.message);
        closeSlideModal();
        loadSlides();
      }
    }
    async function toggleSlide(id) {
      const res = await fetch(`/admin/api/slides/${id}/toggle`, { method: 'POST' });
      const data = await res.json();
      if (data.success) showToast(data.message);
    }
    async function deleteSlide(id) {
      if (!confirm('Delete this hero slide?')) return;
      const res = await fetch(`/admin/api/slides/${id}`, { method: 'DELETE' });
      const data = await res.json();
      if (data.success) { showToast(data.message); loadSlides(); }
    }

    // ── INQUIRIES ──
    async function loadInquiries() {
      try {
        const res = await fetch('/admin/api/inquiries');
        const data = await res.json();
        if (data.success) {
          const tbody = document.getElementById('inquiriesTableBody');
          if (!data.inquiries.length) {
            tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:2rem;">No inquiries recorded yet.</td></tr>';
            return;
          }
          tbody.innerHTML = data.inquiries.map(inq => {
            const cleanPhone = (inq.customer_phone || '').replace(/\D/g, '');
            const wa = cleanPhone ? `https://wa.me/${cleanPhone.startsWith('91') ? cleanPhone : '91' + cleanPhone}` : '#';

            return `
              <tr>
                <td style="font-size:0.75rem; color:var(--text-muted);">${new Date(inq.created_at).toLocaleString()}</td>
                <td style="font-family:monospace; color:var(--gold); font-weight:700;">${inq.order_no}</td>
                <td>
                  <div style="font-weight:600; color:#fff;">${escapeHtml(inq.customer_name || 'Guest')}</div>
                  <div style="font-size:0.75rem; color:var(--text-muted);">${escapeHtml(inq.customer_phone || '')}</div>
                </td>
                <td style="max-width:250px; font-size:0.8rem; color:#cbd5e1;">${escapeHtml(inq.items_summary || '')}</td>
                <td style="font-weight:700; color:var(--gold);">₹${Number(inq.total_amount).toLocaleString('en-IN')}</td>
                <td>
                  <select onchange="updateInquiryStatus(${inq.id}, this.value)" style="background:rgba(255,255,255,0.06); border:1px solid var(--border); color:#fff; padding:0.25rem 0.5rem; border-radius:6px; font-size:0.8rem;">
                    <option value="New" ${inq.status === 'New' ? 'selected' : ''}>New</option>
                    <option value="Contacted" ${inq.status === 'Contacted' ? 'selected' : ''}>Contacted</option>
                    <option value="Confirmed" ${inq.status === 'Confirmed' ? 'selected' : ''}>Confirmed</option>
                    <option value="Shipped" ${inq.status === 'Shipped' ? 'selected' : ''}>Shipped</option>
                    <option value="Completed" ${inq.status === 'Completed' ? 'selected' : ''}>Completed</option>
                  </select>
                </td>
                <td>
                  ${cleanPhone ? `<a href="${wa}" target="_blank" class="btn-whatsapp"><i class="fa-brands fa-whatsapp"></i> Chat</a>` : '—'}
                </td>
              </tr>
            `;
          }).join('');
        }
      } catch (e) { console.error('Error loading inquiries', e); }
    }

    async function updateInquiryStatus(id, status) {
      const res = await fetch(`/admin/api/inquiries/${id}/status`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status })
      });
      const data = await res.json();
      if (data.success) { showToast(data.message, 'fa-check'); loadStats(); }
    }

    // ── STORE SETTINGS ──
    async function loadSettings() {
      try {
        const res = await fetch('/admin/api/settings');
        const data = await res.json();
        if (data.success) {
          const s = data.settings;
          document.getElementById('set_announcement').value = s.announcement || '';
          document.getElementById('set_store_name').value = s.store_name || '';
          document.getElementById('set_tagline').value = s.tagline || '';
          document.getElementById('set_phone').value = s.phone || '';
          document.getElementById('set_whatsapp').value = s.whatsapp || '';
          document.getElementById('set_address').value = s.address || '';
        }
      } catch (e) { console.error('Error loading settings', e); }
    }

    async function saveStoreSettings(e) {
      e.preventDefault();
      const payload = {
        announcement: document.getElementById('set_announcement').value,
        store_name: document.getElementById('set_store_name').value,
        tagline: document.getElementById('set_tagline').value,
        phone: document.getElementById('set_phone').value,
        whatsapp: document.getElementById('set_whatsapp').value,
        address: document.getElementById('set_address').value,
      };

      const res = await fetch('/admin/api/settings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (data.success) {
        showToast(data.message, 'fa-broadcast-tower');
        loadStats();
      }
    }

    function escapeHtml(str) {
      if (!str) return '';
      return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
    }

    // INITIALIZATION & REAL-TIME POLLING
    loadStats();
    setInterval(loadStats, 4000); // 4-second real-time sync polling
  </script>
</body>
</html>
