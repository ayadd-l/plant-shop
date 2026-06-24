<?php
// Ensure lang.php is loaded (header.php should already load it, but just in case)
if (!function_exists('t')) {
    require_once __DIR__ . '/lang.php';
}
?>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <!-- About -->
                <div class="col-lg-4 col-md-6">
                    <h5><?php echo t('site_name'); ?></h5>
                    <p><?php echo t('footer_about'); ?></p>
                    <div class="footer-social mt-3">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5><?php echo t('quick_links'); ?></h5>
                    <ul class="footer-links">
                        <li><a href="index.php"><?php echo t('nav_home'); ?></a></li>
                        <li><a href="products.php"><?php echo t('nav_shop'); ?></a></li>
                        <li><a href="contact.php"><?php echo t('nav_contact'); ?></a></li>
                        <li><a href="account.php"><?php echo t('nav_account'); ?></a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5><?php echo t('contact_info'); ?></h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i> <?php echo t('address_label'); ?></p>
                    <p><i class="fas fa-phone me-2"></i> <span dir="ltr">+964 770 000 0000</span></p>
                    <p><i class="fas fa-envelope me-2"></i> <span dir="ltr">info@bloombazaar.com</span></p>
                </div>

                <!-- Newsletter -->
                <div class="col-lg-3 col-md-6">
                    <h5><?php echo t('newsletter'); ?></h5>
                    <p><?php echo t('newsletter_text'); ?></p>
                    <form class="footer-newsletter" onsubmit="event.preventDefault(); alert('<?php echo t('subscribe'); ?> ✓');">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="<?php echo t('your_email'); ?>" required>
                            <button class="btn btn-primary" type="submit"><?php echo t('subscribe'); ?></button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo t('site_name'); ?>. <?php echo t('all_rights'); ?></p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>