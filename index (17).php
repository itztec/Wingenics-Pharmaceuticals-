<?php
require_once 'products-data.php';

// Get Product ID from Query Param
$id = isset($_GET['id']) ? trim($_GET['id']) : 'med1';
if (!isset($products[$id])) {
    $id = 'med1'; // Default fallback
}
$product = $products[$id];

// Get related products (excluding current)
$relatedProducts = array_filter($products, function($p) use ($id) {
    return $p['id'] !== $id;
});
$relatedProducts = array_slice($relatedProducts, 0, 3);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($product['name'] . ' - ' . $product['composition'] . ' by ' . $companyName); ?>">
    <title><?php echo htmlspecialchars($product['name']); ?> | <?php echo $companyName; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/logo.png">
    
    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="style.css">
    <style>
        .breadcrumb-container {
            background-color: var(--bg-light);
            padding: 1.25rem 0;
            border-bottom: 1px solid var(--border-color);
        }
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-muted);
        }
        .breadcrumb a {
            color: var(--text-dark);
            font-weight: 500;
        }
        .breadcrumb a:hover {
            color: var(--primary-green);
        }
        .product-detail-wrapper {
            padding: 4rem 0;
            background: #ffffff;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 0.9fr 1.1fr;
            gap: 3.5rem;
            align-items: start;
        }
        .detail-img-box {
            background: var(--bg-light);
            border-radius: var(--radius-lg);
            padding: 2.5rem;
            text-align: center;
            border: 1px solid var(--border-color);
            position: relative;
        }
        .detail-img-box img {
            max-height: 380px;
            margin: 0 auto;
            object-fit: contain;
        }
        .detail-info-header {
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .detail-company {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-green);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .detail-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0.25rem 0 0.75rem;
        }
        .detail-comp-tag {
            display: inline-block;
            background: rgba(13, 110, 253, 0.08);
            color: var(--secondary-blue);
            font-weight: 600;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-sm);
        }
        .detail-block-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin: 1.5rem 0 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .detail-block-title i {
            color: var(--primary-green);
        }
        .detail-text {
            color: var(--text-muted);
            line-height: 1.7;
            font-size: 0.95rem;
        }
        .spec-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin: 2rem 0;
            background: var(--bg-light);
            padding: 1.5rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
        }
        .spec-item-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
        }
        .spec-item-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-top: 0.25rem;
        }
        .detail-cta-bar {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        .related-section {
            background: var(--bg-light);
            padding: 4rem 0;
        }

        @media (max-width: 992px) {
            .detail-grid {
                grid-template-columns: 1fr;
                gap: 2.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <header class="header">
        <div class="container navbar">
            <a href="index.php" class="nav-brand">
                <img src="assets/logo.png" alt="Wingenics Pharmaceuticals LLP Logo" class="nav-logo">
                <div class="brand-text">
                    <span class="brand-name">Wingenics</span>
                    <span class="brand-tagline-sub">Pharmaceuticals LLP</span>
                </div>
            </a>
            
            <nav class="nav-menu" id="navMenu">
                <ul>
                    <li><a href="index.php#home" class="nav-link">Home</a></li>
                    <li><a href="index.php#about" class="nav-link">About</a></li>
                    <li><a href="products.php" class="nav-link active">Products</a></li>
                    <li><a href="index.php#why-us" class="nav-link">Why Us</a></li>
                    <li><a href="index.php#contact" class="nav-link">Contact</a></li>
                </ul>
            </nav>
            
            <div class="nav-actions">
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Switch to Dark Mode">
                    <i class="fas fa-moon"></i>
                </button>
                <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Breadcrumb Bar -->
    <div class="breadcrumb-container">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Home</a>
                <i class="fas fa-chevron-right" style="font-size: 0.75rem;"></i>
                <a href="products.php">Products</a>
                <i class="fas fa-chevron-right" style="font-size: 0.75rem;"></i>
                <span><?php echo htmlspecialchars($product['name']); ?></span>
            </div>
        </div>
    </div>

    <!-- Main Product Detail -->
    <main class="product-detail-wrapper">
        <div class="container">
            <div class="detail-grid">
                <!-- Left Image & Quick CTA -->
                <div>
                    <div class="detail-img-box">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                </div>

                <!-- Right Information Column -->
                <div>
                    <div class="detail-info-header">
                        <span class="detail-company"><?php echo htmlspecialchars($product['company']); ?></span>
                        <h1 class="detail-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                        <div class="detail-comp-tag">
                            <i class="fas fa-flask"></i> Composition: <?php echo htmlspecialchars($product['composition']); ?>
                        </div>
                    </div>

                    <div class="accordion-wrapper" id="productAccordion">
                        <!-- 1. Product details -->
                        <div class="accordion-item active">
                            <button class="accordion-header">
                                <div class="accordion-header-left">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Product details</span>
                                </div>
                                <i class="fas fa-chevron-down chevron-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <div class="accordion-content-text">
                                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                                    <div style="margin-top: 0.85rem; font-size: 0.9rem;">
                                        <strong>Packaging:</strong> <?php echo htmlspecialchars($product['packing']); ?><br>
                                        <strong>Availability:</strong> <span style="color: var(--primary-green); font-weight: 600;"><?php echo htmlspecialchars($product['availability']); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Key ingredients -->
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <div class="accordion-header-left">
                                    <i class="fas fa-flask"></i>
                                    <span>Key ingredients</span>
                                </div>
                                <i class="fas fa-chevron-down chevron-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <div class="accordion-content-text">
                                    <ul>
                                        <li><strong>Active Composition:</strong> <?php echo htmlspecialchars($product['composition']); ?></li>
                                        <li><strong>Quality Standards:</strong> WHO-GMP &amp; IP/BP/USP Pharmacopoeial Standards</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Benefits & Indications -->
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <div class="accordion-header-left">
                                    <i class="fas fa-heart-pulse"></i>
                                    <span>Benefits &amp; Indications</span>
                                </div>
                                <i class="fas fa-chevron-down chevron-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <div class="accordion-content-text">
                                    <ul>
                                        <li><strong>Indications:</strong> <?php echo htmlspecialchars($product['uses']); ?></li>
                                        <li><strong>Key Benefits:</strong> <?php echo htmlspecialchars($product['benefits']); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Recommended Usage -->
                        <div class="accordion-item">
                            <button class="accordion-header">
                                <div class="accordion-header-left">
                                    <i class="fas fa-clock"></i>
                                    <span>Recommended Usage &amp; Storage</span>
                                </div>
                                <i class="fas fa-chevron-down chevron-icon"></i>
                            </button>
                            <div class="accordion-body">
                                <div class="accordion-content-text">
                                    <ul>
                                        <li><strong>Recommended Usage:</strong> As Directed by a Physician or Healthcare Professional.</li>
                                        <li><strong>Storage Instructions:</strong> <?php echo htmlspecialchars($product['storage']); ?></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-cta-bar">
                        <a href="products.php" class="btn btn-primary" style="width: 100%; text-align: center;">
                            <i class="fas fa-arrow-left"></i> Back to Products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Related Products -->
    <section class="related-section">
        <div class="container">
            <div class="section-title-wrapper" style="margin-bottom: 2rem;">
                <span class="section-subtitle">Discover More</span>
                <h2 class="section-title">Related <span>Formulations</span></h2>
            </div>
            
            <div class="products-grid">
                <?php foreach ($relatedProducts as $rel): ?>
                <div class="product-card">
                    <div class="product-img-box">
                        <img src="<?php echo htmlspecialchars($rel['image']); ?>" alt="<?php echo htmlspecialchars($rel['name']); ?>" class="product-img">
                        <span class="product-badge"><?php echo htmlspecialchars($rel['category']); ?></span>
                    </div>
                    <div class="product-content">
                        <span class="product-company"><?php echo htmlspecialchars($rel['company']); ?></span>
                        <h3 class="product-name"><?php echo htmlspecialchars($rel['name']); ?></h3>
                        <p class="product-short-desc"><?php echo htmlspecialchars($rel['short_desc']); ?></p>
                        
                        <div class="product-actions">
                            <a href="product-detail.php?id=<?php echo $rel['id']; ?>" class="btn btn-outline-purple btn-sm" style="width: 100%; text-align: center;">
                                <i class="fas fa-circle-info"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <img src="assets/logo.png" alt="Wingenics Logo" class="footer-logo">
                    <div class="footer-brand-name"><?php echo $companyName; ?></div>
                    <p class="footer-desc">
                        Dedicated to advancing pharmaceutical excellence, delivering safe formulations, and fostering healthier communities worldwide.
                    </p>
                </div>
                
                <div>
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="index.php#about">About Us</a></li>
                        <li><a href="products.php">Medicine Range</a></li>
                        <li><a href="index.php#why-us">Why Choose Us</a></li>
                        <li><a href="index.php#contact">Contact Us</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="footer-title">Contact Info</h3>
                    <div class="footer-contact-list">
                        <div class="footer-contact-item">
                            <i class="fas fa-location-dot"></i>
                            <span><?php echo $address; ?></span>
                        </div>
                        <div class="footer-contact-item">
                            <i class="fas fa-phone"></i>
                            <a href="tel:+<?php echo $phoneRaw; ?>" style="color: inherit;"><?php echo $phoneDisplay; ?></a>
                        </div>
                        <div class="footer-contact-item">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:<?php echo $email; ?>" style="color: inherit;"><?php echo $email; ?></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 <?php echo $companyName; ?>. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
