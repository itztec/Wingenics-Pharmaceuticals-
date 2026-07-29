<?php
require_once 'products-data.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore the full range of high quality WHO-GMP certified medicines manufactured and distributed by Wingenics Pharmaceuticals LLP.">
    <title>All Products | Wingenics Pharmaceuticals LLP</title>
    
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
        .page-banner {
            background: linear-gradient(135deg, #1B4D2E 0%, #2E7D32 100%);
            color: #ffffff;
            padding: 4rem 0 3.5rem;
            text-align: center;
        }
        .page-banner-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .page-banner-sub {
            font-size: 1.1rem;
            color: #E2E8F0;
            max-width: 600px;
            margin: 0 auto;
        }
        .filter-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.25rem;
            margin-bottom: 2.5rem;
            background: #ffffff;
            padding: 1.25rem 1.5rem;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
        }
        .search-box {
            position: relative;
            flex-grow: 1;
            max-width: 380px;
        }
        .search-box input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-sm);
            font-size: 0.95rem;
            outline: none;
            transition: var(--transition);
        }
        .search-box input:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.15);
        }
        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }
        .category-pills {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .cat-pill {
            background: var(--bg-light);
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            padding: 0.45rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }
        .cat-pill:hover, .cat-pill.active {
            background-color: var(--primary-green);
            color: #ffffff;
            border-color: var(--primary-green);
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

    <!-- Page Banner -->
    <section class="page-banner">
        <div class="container">
            <h1 class="page-banner-title">Our Pharmaceutical Products</h1>
            <p class="page-banner-sub">Explore our extensive range of WHO-GMP certified high quality formulations.</p>
        </div>
    </section>

    <!-- Main Products Listing -->
    <main class="section products">
        <div class="container">
            <!-- Filter & Search Controls -->
            <div class="filter-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Search medicine by name or composition...">
                </div>
                
                <div class="category-pills" id="categoryPills">
                    <button class="cat-pill active" data-cat="all">All Medicines</button>
                    <button class="cat-pill" data-cat="Antibiotic">Antibiotics</button>
                    <button class="cat-pill" data-cat="Analgesic">Analgesics</button>
                    <button class="cat-pill" data-cat="Anti-Ulcerative">Anti-Ulcerative</button>
                    <button class="cat-pill" data-cat="Supplement">Supplements</button>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="products-grid" id="productsContainer">
                <?php foreach ($products as $prod): ?>
                <div class="product-card" data-name="<?php echo strtolower($prod['name'] . ' ' . $prod['composition'] . ' ' . $prod['category']); ?>" data-category="<?php echo htmlspecialchars($prod['category']); ?>">
                    <div class="product-img-box">
                        <img src="<?php echo htmlspecialchars($prod['image']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-img">
                        <span class="product-badge"><?php echo htmlspecialchars($prod['category']); ?></span>
                    </div>
                    <div class="product-content">
                        <span class="product-company"><?php echo htmlspecialchars($prod['company']); ?></span>
                        <h3 class="product-name"><?php echo htmlspecialchars($prod['name']); ?></h3>
                        <p class="product-short-desc"><?php echo htmlspecialchars($prod['short_desc']); ?></p>
                        
                        <div class="product-actions">
                            <a href="product-detail.php?id=<?php echo $prod['id']; ?>" class="btn btn-outline-purple btn-sm" style="width: 100%; text-align: center;">
                                <i class="fas fa-circle-info"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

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
    <script>
        // Live Filter & Search Logic
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('searchInput');
            const catPills = document.querySelectorAll('.cat-pill');
            const productCards = document.querySelectorAll('.product-card');

            let activeCat = 'all';

            function filterProducts() {
                const query = searchInput.value.toLowerCase().trim();
                
                productCards.forEach(card => {
                    const cardData = card.dataset.name || '';
                    const cardCat = card.dataset.category || '';
                    
                    const matchesSearch = query === '' || cardData.includes(query);
                    const matchesCat = activeCat === 'all' || cardCat.toLowerCase().includes(activeCat.toLowerCase());

                    if (matchesSearch && matchesCat) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterProducts);
            }

            catPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    catPills.forEach(p => p.classList.remove('active'));
                    pill.classList.add('active');
                    activeCat = pill.dataset.cat;
                    filterProducts();
                });
            });
        });
    </script>
</body>
</html>
