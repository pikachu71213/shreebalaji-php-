<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'balaji_bister');

// Site Configuration
define('SITE_NAME', 'Shree Balaji Bister House');
define('SITE_TAGLINE', 'Premium Rental Solutions for Your Home Comfort');
define('SITE_PHONE', '+91 98765 43210');
define('SITE_WHATSAPP', '919876543210');
define('SITE_EMAIL', 'info@balajibister.com');
define('SITE_ADDRESS', 'Shop No. 12, Main Market, Sector 22, Chandigarh - 160022');
define('SITE_URL', 'http://localhost/balaji');

// Admin Credentials (change in production!)
define('ADMIN_USER', 'admin');
define('ADMIN_PASS_HASH', password_hash('Admin@1234', PASSWORD_DEFAULT));

session_start();

function db_connect() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        // For demo: return null and use dummy data
        return null;
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}

function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Dummy data for demo (used when DB is not available)
$SERVICES = [
    ['id'=>1,'name'=>'Mattress Rental','icon'=>'🛏️','image'=>'mattress.jpg','price_monthly'=>'₹299','price_weekly'=>'₹99','desc'=>'Premium quality foam & spring mattresses in all sizes. Single, Double & Queen size available.','features'=>['All Sizes Available','Premium Foam Quality','Clean & Sanitized','Free Delivery'],'color'=>'#FF6B2B'],
    ['id'=>2,'name'=>'Rajai / Blanket Rental','icon'=>'🧣','image'=>'blanket.jpg','price_monthly'=>'₹149','price_weekly'=>'₹49','desc'=>'Warm and cozy Rajai & blankets for winter season. Perfect for guests and travel stays.','features'=>['Winter Grade Warmth','Multiple Designs','Fresh & Clean','Available in Sets'],'color'=>'#1A3A6C'],
    ['id'=>3,'name'=>'Cooler Rental','icon'=>'💨','image'=>'cooler.jpg','price_monthly'=>'₹799','price_weekly'=>'₹249','desc'=>'Desert and personal coolers for summer comfort. Beat the heat with our efficient cooling solutions.','features'=>['Desert & Personal','Energy Efficient','Regular Maintenance','Quick Setup'],'color'=>'#00B4D8'],
    ['id'=>4,'name'=>'AC Rental','icon'=>'❄️','image'=>'ac.jpg','price_monthly'=>'₹1999','price_weekly'=>'₹599','desc'=>'Window & Split AC units for powerful cooling. Ideal for homes, PGs, and offices.','features'=>['1 & 1.5 Ton Available','Window & Split','Installation Included','AMC Option'],'color'=>'#0077B6'],
    ['id'=>5,'name'=>'Fan Rental','icon'=>'🌀','image'=>'fan.jpg','price_monthly'=>'₹199','price_weekly'=>'₹69','desc'=>'Ceiling, table and pedestal fans. Energy-efficient fans for all room sizes.','features'=>['Ceiling & Table Fans','Energy Efficient','Multiple Speeds','Easy Installation'],'color'=>'#FF6B2B'],
];

$REVIEWS = [
    ['name'=>'Rajesh Kumar','city'=>'Chandigarh','rating'=>5,'review'=>'Excellent service! Got AC on rent within 2 hours. Very professional team and reasonable prices. Highly recommended!','avatar'=>'R'],
    ['name'=>'Priya Sharma','city'=>'Mohali','rating'=>5,'review'=>'Rented mattress and blankets for my PG room. Super clean and good quality. Will rent again next season.','avatar'=>'P'],
    ['name'=>'Amit Singh','city'=>'Panchkula','rating'=>5,'review'=>'Best cooler rental service in the area. On-time delivery and pickup. Very cooperative staff.','avatar'=>'A'],
    ['name'=>'Sunita Devi','city'=>'Chandigarh','rating'=>5,'review'=>'Affordable prices and premium quality products. The WhatsApp booking process is very convenient!','avatar'=>'S'],
    ['name'=>'Vikram Joshi','city'=>'Zirakpur','rating'=>4,'review'=>'Good fan rental service. Clean products and prompt delivery. Customer support was helpful too.','avatar'=>'V'],
    ['name'=>'Meena Gupta','city'=>'Mohali','rating'=>5,'review'=>'Shree Balaji is our go-to rental shop every summer. Trust them completely for quality and service.','avatar'=>'M'],
];

$FAQS = [
    ['q'=>'What is the minimum rental duration?','a'=>'Our minimum rental duration is 1 week. We offer weekly and monthly rental plans for your convenience.'],
    ['q'=>'Is delivery and pickup included in the price?','a'=>'Yes! Free delivery and pickup is included within Chandigarh, Mohali, and Panchkula. Nominal charges apply for farther locations.'],
    ['q'=>'How do I book a product on rent?','a'=>'You can book via WhatsApp, call us directly, or fill the inquiry form on our website. We respond within 1 hour.'],
    ['q'=>'Are the products cleaned before delivery?','a'=>'Absolutely! All products are thoroughly cleaned, sanitized, and quality-checked before delivery to every customer.'],
    ['q'=>'What is the security deposit policy?','a'=>'A refundable security deposit is collected at the time of delivery. It is fully returned when the product is picked up in good condition.'],
    ['q'=>'Can I extend my rental period?','a'=>'Yes, you can easily extend your rental by contacting us before the rental period ends. We offer flexible extension options.'],
];
?>