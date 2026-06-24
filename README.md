# 🌸 Bloom Bazaar | بازاڕی خونچە | سوق بلوم

> A modern, multilingual, production-ready e-commerce web application for flower shops — built with PHP, MySQL, Bootstrap 5, and vanilla CSS.

[![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?logo=mysql&logoColor=white)](https://mysql.com)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

---

## ✨ Features

### 🌍 Multilingual Support
- **English** — Full interface in clear, natural English
- **العربية (Arabic)** — Complete Arabic translation with RTL layout
- **کوردی (Kurdish Sorani)** — Full Kurdish translation with RTL layout and Noto Naskh Arabic font
- Language switcher accessible from the navbar on every page

### 🌙 Dark Mode
- Beautiful dark theme with smooth transitions
- Persistent across page navigation (saved in `localStorage`)
- Covers every component: navbar, cards, tables, modals, forms, footer, alerts, maps, and more

### 🛒 E-Commerce Core
- **Product catalog** with search, sort, and grid view
- **Product detail pages** with related products carousel
- **Shopping cart** with quantity tracking and real-time updates
- **Checkout system** with shipping details and payment processing

### 💳 Payment Method Details
When selecting a payment method at checkout, users must provide:
- **Credit Card**: Card number (with formatting), cardholder name, expiry date, CVV
- **PayPal**: PayPal email address
- **Cash on Delivery**: Phone number and preferred delivery time

### 👤 User System
- Registration and login with **secure password hashing** (`password_hash` / `password_verify`)
- Automatic migration from legacy MD5 passwords to bcrypt on login
- User account page with order history
- Role-based access (user / admin)

### 🔧 Admin Dashboard
- Statistics overview (revenue, orders, users, out-of-stock products)
- Order management with status updates (Pending, Processing, Shipped, Completed, Cancelled)
- User management (edit, delete)
- Product management (add, edit, delete)
- Contact messages viewer

### 🎨 Modern Premium Design
- Custom CSS design system with CSS variables
- Glassmorphism-inspired cards and navbar
- Smooth micro-animations and hover effects
- Google Fonts (Inter for English, Noto Naskh Arabic for Arabic/Kurdish)
- Fully responsive for mobile, tablet, and desktop

### 🔒 Security & Configuration
- Database and site configuration variables stored in a secure `.env` file (gitignored)
- Prepared statements for all database queries (PDO & MySQLi)
- Input sanitization with `htmlspecialchars` throughout
- No sensitive data committed to version control

---

## 📁 Project Structure

```
E-commerce-shop/
├── css/
│   └── style.css              # Main stylesheet (dark mode, RTL, design system)
├── img/                        # Product and banner images
├── sql/
│   └── myshop.sql             # Database schema and sample data
├── config.php                  # Database credentials (gitignored)
├── config.example.php          # Template config for setup
├── db.php                      # MySQLi connection
├── db_pdo.php                  # PDO connection
├── lang.php                    # Translation engine (EN/AR/KU)
├── header.php                  # Shared header (navbar, language, dark mode)
├── footer.php                  # Shared footer
├── index.php                   # Home page
├── products.php                # Product listing
├── product-detail.php          # Single product view
├── cart.php                    # Cart and checkout
├── confirm_checkout.php        # Order processing
├── order_confirmation.php      # Order confirmation
├── login.php                   # Login and registration
├── account.php                 # User account and orders
├── admin_dashboard.php         # Admin panel
├── contact.php                 # Contact page
├── submit_contact.php          # Contact form handler
├── process.php                 # Cart AJAX handler
├── .gitignore                  # Git ignore rules
└── README.md                   # This file
```

---

## 🚀 Installation

### Prerequisites
- **PHP 8.0+** with MySQLi and PDO extensions
- **MySQL 5.7+** or **MariaDB 10.3+**
- **Apache** with `mod_rewrite` (XAMPP, WAMP, MAMP, or similar)

### Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/bloom-bazaar.git
   cd bloom-bazaar
   ```

2. **Set up the database**
   - Open phpMyAdmin or MySQL CLI
   - Import `sql/myshop.sql`
   ```bash
   mysql -u root -p < sql/myshop.sql
   ```

3. **Configure environment variables**
   ```bash
   cp .env.example .env
   ```
   Edit `.env` with your database credentials and website settings:
   ```ini
   DB_HOST=localhost
   DB_NAME=myshop
   DB_USER=root
   DB_PASS=your_password_here
   ```


4. **Place in web server directory**
   - For XAMPP: `C:\xampp\htdocs\bloom-bazaar\`
   - For WAMP: `C:\wamp64\www\bloom-bazaar\`

5. **Open in browser**
   ```
   http://localhost/bloom-bazaar/
   ```

### Default Accounts

| Role  | Username | Password   |
|-------|----------|------------|
| Admin | admin    | admin123   |
| User  | user     | user123    |

> **Note**: After first login, passwords are automatically upgraded from MD5 to bcrypt.

---

## 🛠️ Technologies

| Technology     | Purpose                          |
|---------------|----------------------------------|
| PHP 8.x       | Server-side logic                |
| MySQL / MariaDB | Database                       |
| Bootstrap 5.3 | Responsive UI framework          |
| Vanilla CSS   | Custom design system             |
| jQuery 3.6    | AJAX cart operations             |
| Font Awesome 6 | Icons                           |
| Google Fonts  | Typography (Inter, Noto Naskh Arabic) |

---

## 🌐 Language Support

The translation system in `lang.php` supports three languages with a simple `t('key')` function:

```php
// Usage in any PHP file
echo t('shop_now');  // Outputs based on current language:
// EN: "Shop Now"
// AR: "تسوّق الآن"
// KU: "ئێستا بکڕە"
```

To add a new language, add a new key to each translation array in `lang.php`.

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

<p align="center">
  Made with ❤️ for <strong>Bloom Bazaar | بازاڕی خونچە | سوق بلوم</strong>
</p>
