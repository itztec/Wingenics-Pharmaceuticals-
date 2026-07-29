<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Wingenics Pharmaceuticals LLP</title>
    
    <link rel="icon" type="image/png" href="../assets/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <img src="../assets/logo.png" alt="Wingenics Logo" class="sidebar-logo">
            <div>
                <div class="sidebar-brand-name">Wingenics</div>
                <div class="sidebar-brand-tag">Admin Panel</div>
            </div>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-label">Main Menu</li>
            <li class="menu-item active">
                <a href="index.html"><i class="fas fa-chart-line"></i> Dashboard</a>
            </li>
            <li class="menu-item">
                <a href="products.html"><i class="fas fa-pills"></i> Products</a>
            </li>
            <li class="menu-item">
                <a href="add-product.html"><i class="fas fa-plus-circle"></i> Add Product</a>
            </li>
            
            <li class="menu-label">System</li>
            <li class="menu-item">
                <a href="../index.html" target="_blank"><i class="fas fa-globe"></i> View Website</a>
            </li>
            <li class="menu-item">
                <a href="#" onclick="alert('Logout functionality placeholder.'); return false;"><i class="fas fa-right-from-bracket"></i> Logout</a>
            </li>
        </ul>

        <div class="sidebar-footer">
            &copy; 2026 Wingenics Pharma<br>
            v1.0.0 (Netlify Static Edition)
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="admin-main">
        <!-- Top Navbar -->
        <header class="admin-header">
            <div class="header-left">
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="breadcrumb-nav">
                    <i class="fas fa-home"></i> <span>Dashboard</span>
                </div>
            </div>

            <div class="header-right" style="display: flex; align-items: center; gap: 1rem;">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Switch to Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="admin-profile">
                    <div class="profile-avatar">WP</div>
                    <div class="profile-info">
                        <span class="profile-name">Administrator</span>
                        <span class="profile-role">Wingenics Pharma</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Admin Content -->
        <main class="admin-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title">Dashboard Overview</h1>
                    <p class="page-subtitle">Welcome back. Overview of pharmaceutical catalog metrics and recent activities.</p>
                </div>
                <div>
                    <a href="add-product.html" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Add New Product
                    </a>
                </div>
            </div>

            <!-- Metric Cards -->
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-icon green">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <div class="metric-val" id="metricTotalProducts">0</div>
                        <div class="metric-label">Total Medicines</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon blue">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <div class="metric-val" id="metricTotalCategories">0</div>
                        <div class="metric-label">Active Categories</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon purple">
                        <i class="fas fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="metric-val" id="metricInStock">0</div>
                        <div class="metric-label">In Stock Items</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="metric-val">Today</div>
                        <div class="metric-label">Last Updated</div>
                    </div>
                </div>
            </div>

            <!-- Recent Products Table -->
            <div class="card-admin">
                <div class="card-admin-header">
                    <h2 class="card-admin-title"><i class="fas fa-table-list" style="color: var(--admin-primary); margin-right: 0.5rem;"></i> Recent Medicines</h2>
                    <a href="products.html" class="btn-admin btn-admin-secondary">View All Products <i class="fas fa-arrow-right" style="margin-left: 0.35rem;"></i></a>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Composition</th>
                                <th>Packing</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="recentProductsTableBody">
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--admin-text-muted); padding: 2rem;">Loading products...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</div>

<!-- View Product Details Modal -->
<div class="modal-overlay" id="viewProductModal" role="dialog" aria-modal="true">
    <div class="modal-container" style="max-width: 750px;">
        <button class="modal-close" id="closeViewModalBtn" aria-label="Close modal">
            <i class="fas fa-times"></i>
        </button>
        <div class="modal-body" style="grid-template-columns: 0.8fr 1.2fr; gap: 2rem;">
            <div class="modal-img-container">
                <img id="viewModalImg" src="" alt="" class="modal-img">
            </div>
            <div class="modal-details">
                <span class="modal-company" id="viewModalCompany"></span>
                <h2 class="modal-title" id="viewModalName" style="font-size: 1.5rem;"></h2>
                <div style="margin-bottom: 0.75rem;">
                    <span class="badge-admin badge-purple" id="viewModalCategory"></span>
                    <span id="viewModalAvailability"></span>
                </div>
                <div class="modal-composition" id="viewModalComposition" style="font-size: 0.85rem;"></div>

                <div class="modal-section-title"><i class="fas fa-file-text"></i> Description</div>
                <p class="modal-text" id="viewModalDescription"></p>

                <div class="modal-section-title"><i class="fas fa-stethoscope"></i> Uses & Indications</div>
                <p class="modal-text" id="viewModalUses"></p>

                <div class="modal-section-title"><i class="fas fa-star"></i> Key Benefits</div>
                <p class="modal-text" id="viewModalBenefits"></p>

                <div class="modal-grid-info" style="margin-top: 1rem;">
                    <div class="modal-info-item">
                        <span class="modal-info-label">Packing</span>
                        <span class="modal-info-value" id="viewModalPacking"></span>
                    </div>
                    <div class="modal-info-item">
                        <span class="modal-info-label">MRP</span>
                        <span class="modal-info-value" id="viewModalMrp" style="color: var(--admin-primary);"></span>
                    </div>
                    <div class="modal-info-item" style="grid-column: span 2;">
                        <span class="modal-info-label">Created Date</span>
                        <span class="modal-info-value" id="viewModalCreated" style="font-weight: 500;"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="assets/js/admin-data.js"></script>
<script src="assets/js/admin.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', async () => {
        const products = await AdminStore.getProducts();
        
        // Metrics
        document.getElementById('metricTotalProducts').textContent = products.length;
        
        const categories = [...new Set(products.map(p => p.category).filter(Boolean))];
        document.getElementById('metricTotalCategories').textContent = categories.length;

        const inStock = products.filter(p => p.availability !== 'Out of Stock').length;
        document.getElementById('metricInStock').textContent = inStock;

        // Table
        const tbody = document.getElementById('recentProductsTableBody');
        const recent = products.slice(0, 5);

        if (recent.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: var(--admin-text-muted); padding: 2rem;">No products found.</td></tr>`;
            return;
        }

        tbody.innerHTML = recent.map(p => `
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 0.85rem;">
                        <img src="../${p.image || 'assets/images/paracetamol.png'}" alt="${escapeHtml(p.name)}" class="table-img" onerror="this.src='../assets/images/paracetamol.png'">
                        <div>
                            <div class="table-title">${escapeHtml(p.name)}</div>
                            <div class="table-sub">${escapeHtml(p.company || 'Wingenics Pharmaceuticals LLP')}</div>
                        </div>
                    </div>
                </td>
                <td><span class="badge-admin badge-purple">${escapeHtml(p.category || 'General')}</span></td>
                <td>${escapeHtml(p.composition || 'N/A')}</td>
                <td>${escapeHtml(p.packing || 'N/A')}</td>
                <td>
                    ${p.availability === 'Out of Stock' 
                        ? '<span class="badge-admin badge-danger"><i class="fas fa-circle-xmark"></i> Out of Stock</span>' 
                        : '<span class="badge-admin badge-success"><i class="fas fa-circle-check"></i> In Stock</span>'}
                </td>
                <td style="text-align: right;">
                    <button type="button" class="btn-admin btn-admin-secondary btn-icon-only" title="View Details" onclick='openViewModal(${escapeJson(p)})'>
                        <i class="fas fa-eye"></i>
                    </button>
                    <a href="edit-product.html?id=${p.id}" class="btn-admin btn-admin-secondary btn-icon-only" title="Edit Product">
                        <i class="fas fa-pen-to-square"></i>
                    </a>
                </td>
            </tr>
        `).join('');
    });

    function escapeHtml(str) {
        return (str || '').replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    function escapeJson(obj) {
        return JSON.stringify(obj).replace(/'/g, "&#39;").replace(/"/g, "&quot;");
    }
</script>
</body>
</html>
