<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Wingenics Admin</title>
    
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
            <li class="menu-item">
                <a href="index.html"><i class="fas fa-chart-line"></i> Dashboard</a>
            </li>
            <li class="menu-item active">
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
            &copy; 2026 Wingenics Pharma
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
                    <a href="products.html">Products</a>
                    <i class="fas fa-chevron-right" style="font-size: 0.75rem;"></i>
                    <span>Edit Product</span>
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

        <!-- Content -->
        <main class="admin-content">
            <div class="page-header">
                <div>
                    <h1 class="page-title" id="pageHeadingTitle">Edit Medicine</h1>
                    <p class="page-subtitle">Update product information, pricing, stock availability, or packaging image.</p>
                </div>
                <div>
                    <a href="products.html" class="btn-admin btn-admin-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
            </div>

            <form id="editProductForm" class="card-admin">
                <input type="hidden" id="productId" name="id">

                <div class="form-grid">
                    <!-- Medicine Image -->
                    <div class="form-group full-width">
                        <label class="form-label">Medicine Image <span>*</span></label>
                        <div class="image-upload-box" onclick="document.getElementById('productImageInput').click()">
                            <img id="imagePreview" src="" alt="Preview" class="image-preview">
                            <div>
                                <i class="fas fa-cloud-arrow-up" style="font-size: 1.5rem; color: var(--admin-primary); margin-bottom: 0.5rem;"></i>
                                <div style="font-weight: 600; color: var(--admin-text-dark);">Click to change medicine packaging image</div>
                                <div style="font-size: 0.78rem; color: var(--admin-text-muted);">Leave empty to keep existing image (JPG, PNG, WEBP max 2MB)</div>
                            </div>
                            <input type="file" id="productImageInput" accept="image/jpeg,image/png,image/webp" style="display: none;">
                        </div>
                    </div>

                    <!-- Medicine Name -->
                    <div class="form-group">
                        <label class="form-label" for="name">Medicine Name <span>*</span></label>
                        <input type="text" id="name" name="name" class="form-control" required>
                    </div>

                    <!-- Company Name -->
                    <div class="form-group">
                        <label class="form-label" for="company">Company Name <span>*</span></label>
                        <input type="text" id="company" name="company" class="form-control" value="Wingenics Pharmaceuticals LLP" required>
                    </div>

                    <!-- Product details -->
                    <div class="form-group full-width">
                        <label class="form-label" for="description">Product details <span>*</span></label>
                        <textarea id="description" name="description" class="form-control" rows="3" required></textarea>
                    </div>

                    <!-- Key ingredients -->
                    <div class="form-group full-width">
                        <label class="form-label" for="composition">Key ingredients <span>*</span></label>
                        <textarea id="composition" name="composition" class="form-control" rows="2" required></textarea>
                    </div>

                    <!-- Benefits & Indications -->
                    <div class="form-group full-width">
                        <label class="form-label" for="benefits">Benefits &amp; Indications <span>*</span></label>
                        <textarea id="benefits" name="benefits" class="form-control" rows="3" required></textarea>
                    </div>

                    <!-- Recommended Usage & Storage -->
                    <div class="form-group full-width">
                        <label class="form-label" for="storage">Recommended Usage &amp; Storage <span>*</span></label>
                        <textarea id="storage" name="storage" class="form-control" rows="2" required></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="products.html" class="btn-admin btn-admin-secondary">Cancel</a>
                    <button type="submit" class="btn-admin btn-admin-primary">
                        <i class="fas fa-floppy-disk"></i> Update Product
                    </button>
                </div>
            </form>
        </main>
    </div>

</div>

<script src="assets/js/admin-data.js"></script>
<script src="assets/js/admin.js"></script>
<script>
    let currentImage = '';
    let newUploadedImage = null;

    document.addEventListener('DOMContentLoaded', async () => {
        const urlParams = new URLSearchParams(window.location.search);
        const id = urlParams.get('id');

        if (!id) {
            window.location.href = 'products.html';
            return;
        }

        const product = await AdminStore.getProductById(id);
        if (!product) {
            alert('Product not found!');
            window.location.href = 'products.html';
            return;
        }

        document.getElementById('pageHeadingTitle').textContent = `Edit Medicine: ${product.name}`;
        document.getElementById('productId').value = product.id;
        document.getElementById('name').value = product.name || '';
        document.getElementById('company').value = product.company || 'Wingenics Pharmaceuticals LLP';
        document.getElementById('category').value = product.category || 'Analgesic & Antipyretic';
        document.getElementById('composition').value = product.composition || '';
        document.getElementById('short_desc').value = product.short_desc || '';
        document.getElementById('description').value = product.description || '';
        document.getElementById('uses').value = product.uses || '';
        document.getElementById('benefits').value = product.benefits || '';
        document.getElementById('storage').value = product.storage || '';
        document.getElementById('packing').value = product.packing || '';
        document.getElementById('mrp').value = product.mrp || '0.00';
        document.getElementById('availability').value = product.availability || 'In Stock';
        document.getElementById('whatsapp').value = product.whatsapp || '919007039744';

        currentImage = product.image || 'assets/images/paracetamol.png';
        const imgElement = document.getElementById('imagePreview');
        imgElement.src = currentImage.startsWith('data:') ? currentImage : `../${currentImage}`;
    });

    document.getElementById('productImageInput')?.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                newUploadedImage = e.target.result;
                document.getElementById('imagePreview').src = newUploadedImage;
            };
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('editProductForm')?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('productId').value;
        const formData = new FormData(e.target);
        const data = Object.fromEntries(formData.entries());

        if (newUploadedImage) {
            data.image = newUploadedImage;
        } else {
            data.image = currentImage;
        }

        await AdminStore.updateProduct(id, data);
        window.location.href = 'products.html?msg=updated';
    });
</script>
</body>
</html>
