<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Load translations
require_once __DIR__ . '/lang.php';

// Ensure the cart session is an array
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Cart count
$cart_items = $_SESSION['cart'];
$cart_count = count($cart_items);

// Current page for active nav
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="<?php echo getHtmlLang(); ?>" dir="<?php echo getDir(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo t('site_description'); ?>">
    <title><?php echo t('site_name'); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Noto+Naskh+Arabic:wght@400;600;700&family=Noto+Sans+Arabic:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Theme Script (runs before render to prevent flash) -->
    <script>
        (function() {
            var theme = localStorage.getItem('bb_theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><?php echo t('site_name'); ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i class="fas fa-home me-1"></i> <?php echo t('nav_home'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'products.php' ? 'active' : ''; ?>" href="products.php">
                            <i class="fas fa-store me-1"></i> <?php echo t('nav_shop'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'contact.php' ? 'active' : ''; ?>" href="contact.php">
                            <i class="fas fa-envelope me-1"></i> <?php echo t('nav_contact'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'account.php' ? 'active' : ''; ?>" href="account.php">
                            <i class="fas fa-user me-1"></i> <?php echo t('nav_account'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'cart.php' ? 'active' : ''; ?>" href="cart.php">
                            <i class="fas fa-shopping-cart me-1"></i> <?php echo t('nav_cart'); ?>
                            <span id="cart-badge-container">
                                <?php if ($cart_count > 0): ?>
                                    <span class="cart-badge"><?php echo $cart_count; ?></span>
                                <?php endif; ?>
                            </span>
                        </a>
                    </li>

                    <!-- Language Dropdown -->
                    <li class="nav-item dropdown lang-dropdown ms-2">
                        <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="langDropdown">
                            <i class="fas fa-globe me-1"></i>
                            <?php
                            $langLabels = ['en' => 'EN', 'ar' => 'عربي', 'ku' => 'کوردی'];
                            echo $langLabels[getLang()];
                            ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                            <?php
                            $currentUrl = strtok($_SERVER['REQUEST_URI'], '?');
                            $queryParams = $_GET;
                            foreach (['en' => 'English', 'ar' => 'عربي', 'ku' => 'کوردی'] as $code => $label):
                                $queryParams['lang'] = $code;
                                $url = $currentUrl . '?' . http_build_query($queryParams);
                            ?>
                                <li>
                                    <a class="dropdown-item <?php echo getLang() === $code ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($url); ?>">
                                        <?php echo $label; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>

                    <!-- Dark Mode Toggle -->
                    <li class="nav-item ms-2">
                        <button class="theme-toggle" onclick="toggleTheme()" id="themeToggle" title="<?php echo t('dark_mode'); ?>">
                            <i class="fas fa-moon" id="themeIcon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Toast notification container -->
    <div aria-live="polite" aria-atomic="true" class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div id="toast-notification" class="toast align-items-center border-0 bounce-in" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <?php echo t('product_added'); ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <!-- Theme Toggle Script -->
    <script>
        function toggleTheme() {
            var html = document.documentElement;
            var current = html.getAttribute('data-theme');
            var next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('bb_theme', next);
            updateThemeIcon(next);
        }

        function updateThemeIcon(theme) {
            var icon = document.getElementById('themeIcon');
            if (icon) {
                icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
            }
        }

        // Initialize icon on load
        document.addEventListener('DOMContentLoaded', function() {
            var theme = localStorage.getItem('bb_theme') || 'light';
            updateThemeIcon(theme);
        });
    </script>