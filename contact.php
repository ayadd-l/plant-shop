<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Contact Header -->
<div class="contact-header">
    <h1><i class="fas fa-envelope me-2"></i> <?php echo t('contact_us'); ?></h1>
    <p><?php echo t('contact_subtitle'); ?></p>
</div>

<div class="container my-5">

    <!-- Display success or error message -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($_GET['success']); ?>
        </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($_GET['error']); ?>
        </div>
    <?php endif; ?>

    <div class="row gy-4">

        <!-- Contact Form -->
        <div class="col-lg-6">
            <div class="contact-info-section">
                <h3 style="font-weight: 700; color: var(--text-primary); margin-bottom: 20px;">
                    <i class="fas fa-paper-plane me-2"></i> <?php echo t('send_message'); ?>
                </h3>
                <form action="includes/submit_contact.php" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label"><?php echo t('your_name'); ?></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="<?php echo t('enter_name'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label"><?php echo t('your_email'); ?></label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="<?php echo t('enter_email'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label"><?php echo t('your_message'); ?></label>
                        <textarea id="message" name="message" rows="5" class="form-control" placeholder="<?php echo t('enter_message'); ?>" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-paper-plane me-2"></i> <?php echo t('submit'); ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Map and Contact Details -->
        <div class="col-lg-6">
            <div class="map-container mb-4">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d789.4264065685569!2d45.396174282892964!3d35.54193316076578!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1sen!2siq!4v1747949402152!5m2!1sen!2siq" 
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
            <div class="contact-info-section">
                <h3 style="font-weight: 700; color: var(--text-primary); margin-bottom: 16px;">
                    <i class="fas fa-map-marker-alt me-2"></i> <?php echo t('our_location'); ?>
                </h3>
                <p><i class="fas fa-map-marker-alt me-2" style="color: var(--primary);"></i> <?php echo t('address_label'); ?></p>
                <p><i class="fas fa-phone me-2" style="color: var(--primary);"></i> <span dir="ltr">+964 770 000 0000</span></p>
                <p><i class="fas fa-envelope me-2" style="color: var(--primary);"></i> <span dir="ltr">info@bloombazaar.com</span></p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
