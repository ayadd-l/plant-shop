<?php 
include __DIR__ . '/includes/db.php';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

    <!-- Hero Banner -->
    <div class="hero-banner mb-5" style="background-image: url('img/banner.webp');">
        <h1><?php echo t('hero_title'); ?></h1>
        <p><?php echo t('hero_subtitle'); ?></p>
        <a href="products.php" class="btn btn-outline-light btn-lg px-5"><?php echo t('shop_now'); ?></a>
    </div>

    <!-- Best Selling Section -->
    <div class="container my-5">
        <h2 class="section-title"><?php echo t('our'); ?> <span class="text-highlight"><?php echo t('best_sellers'); ?></span></h2>
        <div class="row g-4">
            <?php
            $bestSellingQuery = "
                SELECT 
                    p.product_id,
                    p.name,
                    p.price,
                    p.image,
                    SUM(oi.quantity) AS total_sold
                FROM 
                    products p
                JOIN 
                    order_items oi ON p.product_id = oi.product_id
                GROUP BY 
                    p.product_id, p.name, p.price, p.image
                ORDER BY 
                    total_sold DESC
                LIMIT 4;
            ";
            $bestSellingResult = $conn->query($bestSellingQuery);

            $idx = 0;
            while ($product = $bestSellingResult->fetch_assoc()):
                $idx++;
            ?>
                <div class="col-md-3 col-sm-6 fade-in-up delay-<?php echo $idx; ?>">
                    <div class="product-card card">
                        <a href="product-detail.php?id=<?php echo $product['product_id']; ?>">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>" style="height: 280px; object-fit: cover;">
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                            <p class="text-muted small"><?php echo sprintf(t('sold_units'), $product['total_sold']); ?></p>
                            <a href="product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm mt-2"><?php echo t('details'); ?></a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="py-5" style="background: var(--bg-card-hover);">
        <div class="container">
            <h2 class="section-title"><?php echo t('testimonials_title'); ?></h2>
            <div class="row g-4">
                <div class="col-md-4 fade-in-up delay-1">
                    <div class="testimonial-card">
                        <p>"<?php echo t('testimonial_1'); ?>"</p>
                        <div class="author">
                            <i class="fas fa-user-circle me-2 text-muted"></i> Sara Ahmed
                        </div>
                    </div>
                </div>
                <div class="col-md-4 fade-in-up delay-2">
                    <div class="testimonial-card">
                        <p>"<?php echo t('testimonial_2'); ?>"</p>
                        <div class="author">
                            <i class="fas fa-user-circle me-2 text-muted"></i> Karwan Ali
                        </div>
                    </div>
                </div>
                <div class="col-md-4 fade-in-up delay-3">
                    <div class="testimonial-card">
                        <p>"<?php echo t('testimonial_3'); ?>"</p>
                        <div class="author">
                            <i class="fas fa-user-circle me-2 text-muted"></i> Noor Hassan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <div class="container my-5">
        <h2 class="section-title"><?php echo t('about_us'); ?></h2>
        <div class="row align-items-center g-4">
            <div class="col-md-6 fade-in-up delay-1">
                <img src="img/about.jpg" class="img-fluid" style="border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);" alt="<?php echo t('about_us'); ?>">
            </div>
            <div class="col-md-6 fade-in-up delay-2">
                <p style="font-size: 1.1rem; line-height: 1.8; color: var(--text-secondary);">
                    <?php echo t('about_text'); ?>
                </p>
                <a href="products.php" class="btn btn-success mt-3"><?php echo t('shop_now'); ?></a>
            </div>
        </div>
    </div>

<?php include __DIR__ . '/includes/footer.php'; ?>
