<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_NAME ?> - Premium Mattress, AC, Cooler, Fan & Blanket Rental Services in Chandigarh, Mohali & Panchkula.">
    <title><?= isset($page_title) ? $page_title . ' | ' : '' ?><?= SITE_NAME ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800;900&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= isset($admin_page) ? '../' : '' ?>style.css" rel="stylesheet">

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏠</text></svg>">
</head>
<body>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="me-3"><i class="bi bi-geo-alt-fill"></i> <?= SITE_ADDRESS ?></span>
            </div>
            <div class="col-md-4 text-end">
                <a href="tel:<?= SITE_PHONE ?>" class="me-3 text-white text-decoration-none"><i class="bi bi-telephone-fill"></i> <?= SITE_PHONE ?></a>
                <a href="https://wa.me/<?= SITE_WHATSAPP ?>" class="text-white text-decoration-none" target="_blank"><i class="bi bi-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= isset($admin_page) ? '../index.php' : 'index.php' ?>">
            <div class="brand-logo me-2">🏠</div>
            <div>
                <div class="brand-name">Shree Balaji</div>
                <div class="brand-sub">Bister House</div>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="<?= isset($admin_page)?'../':'' ?>index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='service.php'?'active':'' ?>" href="<?= isset($admin_page)?'../':'' ?>service.php">Services</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='gallery.php'?'active':'' ?>" href="<?= isset($admin_page)?'../':'' ?>gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='contact.php'?'active':'' ?>" href="<?= isset($admin_page)?'../':'' ?>contact.php">Contact</a></li>
                <li class="nav-item ms-lg-2">
                    <a href="https://wa.me/<?= SITE_WHATSAPP ?>?text=Hi! I want to enquire about rental services." class="btn btn-whatsapp" target="_blank">
                        <i class="bi bi-whatsapp"></i> Book Now
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
