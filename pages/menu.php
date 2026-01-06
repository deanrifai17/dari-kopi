<?php

// Load category configuration
$category_config = require_once __DIR__ . '/../config/category_config.php';

// Get categories in default order
$categories_query = mysqli_query($conn, "SELECT DISTINCT category FROM menus ORDER BY category ASC");
?>

<!-- Menu Page -->
<div class="menu-page-bootstrap">
    
    <!-- Hero Section -->
    <section class="hero-section" style="height: 20vh; background-image: url('assets/img/menu_hero_bg.png'); min-height: 350px;">
        <div class="hero-overlay" style="background: linear-gradient(to bottom, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.85) 100%);"></div>
        <div class="container h-100 ">
            <div class="row h-100 align-items-center justify-content-center">
                <div class="col-lg-8 text-center animate-fade-in" style="z-index: 3;">
                    <h1 class="fw-bold text-white mb-3" style="font-family: 'Outfit', sans-serif; font-size: clamp(2.5rem, 6vw, 4rem); letter-spacing: 3px; text-transform: uppercase;">
                        Our Menu
                    </h1>
                    <p class="text-white mb-0" style="font-size: 1.1rem; font-weight: 300; letter-spacing: 1px; opacity: 0.9;">
                        Crafted with Passion, Served with Excellence
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Categories -->
    <div class="container pb-5 pt-5">
        <?php while ($category_row = mysqli_fetch_assoc($categories_query)): ?>
            <?php
            $category = $category_row['category'];
            $config = $category_config['categories'][$category] ?? [
                'icon' => '📋',
                'image' => 'assets/img/logo.jpg',
                'text' => 'white',
                'custom_bg' => '#1a1a1a'
            ];
            
            // Get menus in this category
            $menus_query = mysqli_query($conn, 
                "SELECT * FROM menus 
                 WHERE category = '" . mysqli_real_escape_string($conn, $category) . "' 
                 ORDER BY price"
            );
            
            $item_count = mysqli_num_rows($menus_query);
            
            if ($item_count > 0):
            
            // Get category ID from config
            $category_id = $config['id'];
            ?>
                <!-- Category Section -->
                <div class="category-section mb-4" data-category="<?= htmlspecialchars($category) ?>">
                    
                    <!-- Category Header -->
                    <div class="category-header-card card shadow border-0 mb-4 overflow-hidden">
                        <div class="card-body p-0 category-header-clickable" 
                             style="position: relative; height: 180px; cursor: pointer;"
                             data-bs-toggle="collapse" 
                             data-bs-target="#<?= $category_id ?>" 
                             aria-expanded="false" 
                             aria-controls="<?= $category_id ?>">
                            
                            <!-- Background Image with Overlay -->
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
                                        background: url('<?= $config['image'] ?>') no-repeat center center; 
                                        background-size: cover; z-index: 1;"></div>
                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; 
                                        background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%); 
                                        z-index: 2;"></div>

                            <!-- Content -->
                            <div class="d-flex align-items-center justify-content-between h-100 px-4" style="position: relative; z-index: 3;">
                                <div class="d-flex flex-column">
                                    <h3 class="mb-0 fw-bold text-white hero-title" style="font-size: 2.2rem; letter-spacing: 2px;">
                                        <?= htmlspecialchars($category) ?>
                                    </h3>
                                    <span class="text-white-50" style="letter-spacing: 1px; font-weight: 300;">
                                        Explore our <?= strtolower(htmlspecialchars($category)) ?> selection
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="badge bg-white text-dark px-4 py-2 shadow-sm" style="font-size: 0.9rem; border-radius: 50px;">
                                        <?= $item_count ?> items
                                    </span>
                                    <span class="collapse-arrow text-white" style="font-size: 1.5rem; transition: transform 0.3s;">▼</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Collapsible Menu Items Grid -->
                    <div class="collapse" id="<?= $category_id ?>">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
                            <?php while ($menu = mysqli_fetch_assoc($menus_query)): ?>
                                <!-- Menu Card -->
                                <div class="col">
                                    <div class="feature-card-premium h-100 border-0 menu-card position-relative shadow-sm rounded-4 overflow-hidden" style="transition: all 0.4s ease;">
                                        <!-- Menu Image -->
                                        <div class="feature-image-wrapper" style="height: 220px; overflow: hidden;">
                                            <?php 
                                            $image_src = '';
                                            if (!empty($menu['image']) && file_exists(__DIR__ . '/../' . $menu['image'])) {
                                                $image_src = $menu['image'];
                                            } else {
                                                $image_src = 'assets/img/logo.jpg';
                                            }
                                            ?>
                                            <img src="<?= $image_src ?>" 
                                                 alt="<?= htmlspecialchars($menu['name']) ?>"
                                                 style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.6s ease;"
                                                 loading="lazy"
                                                 onerror="this.src='assets/img/logo.jpg'">
                                        </div>
                                        
                                        <div class="p-4 d-flex flex-column bg-white">
                                            <h5 class="fw-bold text-dark mb-2" style="font-family: 'Outfit', sans-serif; font-size: 1.25rem; letter-spacing: 0.5px;">
                                                <?= htmlspecialchars($menu['name']) ?>
                                            </h5>
                                            
                                            <?php if (!empty($menu['description'])): ?>
                                                <p class="text-muted mb-4 small" style="line-height: 1.6; flex-grow: 1; font-weight: 300;">
                                                    <?= htmlspecialchars($menu['description']) ?>
                                                </p>
                                            <?php endif; ?>
                                            
                                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                                <span class="fw-bold text-dark" style="font-size: 1.3rem; color: #c5a059 !important;">
                                                    Rp <?= number_format((int)$menu['price'], 0, ',', '.') ?>
                                                </span>
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endwhile; ?>
    </div>
</div>
