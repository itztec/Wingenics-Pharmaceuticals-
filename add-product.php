<?php
require_once __DIR__ . '/data/db-helper.php';

$toastMsg = null;
$toastType = 'success';

// Handle Delete Request
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $delId = trim($_GET['id']);
    $res = delete_product($delId);
    if ($res['success']) {
        header('Location: products.php?msg=deleted');
        exit;
    } else {
        $toastMsg = $res['message'];
        $toastType = 'danger';
    }
}

// Check Toast Message Params
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'added') {
        $toastMsg = 'Product added successfully!';
    } elseif ($_GET['msg'] === 'updated') {
        $toastMsg = 'Product updated successfully!';
    } elseif ($_GET['msg'] === 'deleted') {
        $toastMsg = 'Product deleted successfully!';
    }
}

$products = get_all_products();

// Get unique categories for dropdown
$categories = [];
foreach ($products as $p) {
    if (isset($p['category']) && !in_array($p['category'], $categories)) {
        $categories[] = $p['category'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products | Wingenics Admin</title>
    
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
                <a href="index.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            </li>
            <li class="menu-item active">
                <a href="products.php"><i class="fas fa-pills"></i> Products</a>
            </li>
            <li class="menu-item">
                <a href="add-product.php"><i class="fas fa-plus-circle"></i> Add Product</a>
            </li>
            
            <li class="menu-label">System</li>
            <li class="menu-item">
                <a href="../index.php" target="_blank"><i class="fas fa-globe"></i> View Website</a>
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
                    <a href="index.php">Dashboard</a>
                    <i class="fas fa-chevron-right" style="font-size: 0.75rem;"></i>
                    <span>Products</span>
                </div>
            </div>

            <div class="header-right">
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
            <?php if ($toastMsg): ?>
            <div class="toast-alert toast-<?php echo $toastType; ?>">
                <span><i class="fas fa-circle-check"></i> <?php echo htmlspecialchars($toastMsg); ?></span>
                <button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; cursor:pointer; color:inherit;"><i class="fas fa-times"></i></button>
            </div>
            <?php endif; ?>

            <div class="page-header">
                <div>
                    <h1 class="page-title">Medicines Catalog</h1>
                    <p class="page-subtitle">Manage, edit, search, and update all pharmaceutical products.</p>
                </div>
                <div>
                    <a href="add-product.php" class="btn-admin btn-admin-primary">
                        <i class="fas fa-plus"></i> Add Product
                    </a>
                </div>
            </div>

            <div class="card-admin">
                <!-- Toolbar: Instant Search & Category Filter -->
                <div class="card-admin-header">
                    <div class="toolbar-admin" style="width: 100%; justify-content: space-between;">
                        <div class="search-admin">
                            <i class="fas fa-search"></i>
                            <input type="text" class="form-control" id="adminSearchInput" placeholder="Search by name, composition, or category...">
                        </div>

                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <select class="form-control" id="adminCategorySelect" style="min-width: 180px;">
                                <option value="all">All Categories</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>"><?php echo htmlspecialchars($cat); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Product Image</th>
                                <th>Medicine Name</th>
                                <th>Category</th>
                                <th>Composition</th>
                                <th>Packing</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="adminTableBody">
                            <?php foreach ($products as $prod): ?>
                            <tr class="product-row" data-search="<?php echo htmlspecialchars(strtolower($prod['name'] . ' ' . $prod['company'] . ' ' . $prod['category'] . ' ' . $prod['composition'])); ?>" data-category="<?php echo htmlspecialchars(strtolower($prod['category'])); ?>">
                                <td>
                                    <img src="../<?php echo htmlspecialchars($prod['image']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="table-img">
                                </td>
                                <td>
                                    <div class="table-title"><?php echo htmlspecialchars($prod['name']); ?></div>
                                    <div class="table-sub"><?php echo htmlspecialchars($prod['company']); ?></div>
                                </td>
                                <td><span class="badge-admin badge-purple"><?php echo htmlspecialchars($prod['category']); ?></span></td>
                                <td><?php echo htmlspecialchars($prod['composition']); ?></td>
                                <td><?php echo htmlspecialchars($prod['packing']); ?></td>
                                <td>
                                    <?php if (isset($prod['availability']) && $prod['availability'] === 'Out of Stock'): ?>
                                    <span class="badge-admin badge-danger"><i class="fas fa-circle-xmark"></i> Out of Stock</span>
                                    <?php else: ?>
                                    <span class="badge-admin badge-success"><i class="fas fa-circle-check"></i> In Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <div style="display: inline-flex; gap: 0.35rem;">
                                        <button type="button" class="btn-admin btn-admin-secondary btn-icon-only" title="View Details" onclick="openViewModal(<?php echo htmlspecialchars(json_encode($prod), ENT_QUOTES, 'UTF-8'); ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <a href="edit-product.php?id=<?php echo $prod['id']; ?>" class="btn-admin btn-admin-secondary btn-icon-only" title="Edit Product">
                                            <i class="fas fa-pen-to-square"></i>
                                        </a>
                                        <button type="button" class="btn-admin btn-admin-danger btn-icon-only" title="Delete Product" onclick="openDeleteModal('<?php echo $prod['id']; ?>', '<?php echo htmlspecialchars($prod['name'], ENT_QUOTES); ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State Container -->
                <div id="emptyStateContainer" style="display: <?php echo empty($products) ? 'block' : 'none'; ?>;">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <h3 class="empty-state-title">No products found</h3>
                        <p class="empty-state-desc">No medicines match your search criteria or catalog is empty. Click "Add Product" to create your first medicine.</p>
                        <a href="add-product.php" class="btn-admin btn-admin-primary">
                            <i class="fas fa-plus"></i> Add Product
                        </a>
                    </div>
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

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteConfirmModal" role="dialog" aria-modal="true">
    <div class="modal-container" style="max-width: 460px; text-align: center; padding: 2.5rem;">
        <div style="width: 60px; height: 60px; border-radius: 50%; background: #F8D7DA; color: #DC3545; display: inline-flex; align-items: center; justify-content: center; font-size: 1.75rem; margin-bottom: 1.25rem;">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--admin-text-dark); margin-bottom: 0.5rem;">Confirm Deletion</h3>
        <p style="color: var(--admin-text-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
            Are you sure you want to delete <strong id="deleteItemName">this product</strong>?<br>This action cannot be undone.
        </p>

        <div style="display: flex; gap: 0.75rem; justify-content: center;">
            <button type="button" class="btn-admin btn-admin-secondary" id="cancelDeleteBtn" style="padding: 0.6rem 1.5rem;">Cancel</button>
            <a href="#" class="btn-admin btn-admin-danger" id="confirmDeleteLink" style="padding: 0.6rem 1.5rem;">Delete</a>
        </div>
    </div>
</div>

<script src="assets/js/admin.js"></script>
</body>
</html>
