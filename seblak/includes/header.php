<?php
// Variabel yang diset di tiap halaman sebelum include header:
// $pageTitle  -> judul tab browser
// $activePage -> home | menu | custom | status
$pageTitle  = $pageTitle  ?? 'Seblak & Bakso Aci Bang Jayy - Pedas Bikin Nagih!';
$activePage = $activePage ?? 'home';

function navClass($key, $active) {
    return $key === $active
        ? 'text-skybrand-600 bg-skybrand-50'
        : 'text-slate-600 hover:text-skybrand-600 hover:bg-skybrand-50';
}
function mobClass($key, $active) {
    return $key === $active
        ? 'bg-skybrand-50 text-skybrand-600'
        : 'text-slate-700 hover:bg-skybrand-50 hover:text-skybrand-600';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        skybrand: {
                            50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc',
                            400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7'
                        },
                        spicy: { 500: '#ef4444', 600: '#dc2626', 700: '#b91c1c' },
                        chili: '#f97316'
                    },
                    fontFamily: {
                        poppins: ['Poppins', 'sans-serif'],
                        inter: ['Inter', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link rel="stylesheet" href="css/style.css">
</head>
<body class="text-slate-800 flex flex-col min-h-screen" data-page="<?= htmlspecialchars($activePage) ?>">

    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-skybrand-100 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand Logo -->
                <a href="index.php" class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-skybrand-400 to-spicy-500 flex items-center justify-center text-white text-2xl shadow-lg shadow-skybrand-300/40">
                        <img src="images/logo.jpg" alt="Logo Bang Jayy" class="w-full h-full object-cover rounded-2xl">
                    </div>
                    <div>
                        <span class="text-xl font-extrabold font-heading text-slate-800 tracking-tight block leading-none">
                            SEBLAK <span class="text-spicy-600">&</span> BAKSO ACI
                        </span>
                        <span class="text-xs font-semibold text-skybrand-600 tracking-widest uppercase">Bang Jayy</span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <a href="index.php" id="nav-home" class="nav-btn px-4 py-2 rounded-xl text-sm font-semibold transition-all <?= navClass('home', $activePage) ?>">
                        <i class="fa-solid fa-house mr-1.5"></i> Beranda
                    </a>
                    <a href="menu.php" id="nav-menu" class="nav-btn px-4 py-2 rounded-xl text-sm font-semibold transition-all <?= navClass('menu', $activePage) ?>">
                        <i class="fa-solid fa-utensils mr-1.5"></i> Katalog Menu
                    </a>
                    <a href="prasmanan.php" id="nav-custom" class="nav-btn px-4 py-2 rounded-xl text-sm font-semibold transition-all <?= navClass('custom', $activePage) ?>">
                        <i class="fa-solid fa-bowl-food mr-1.5 text-chili"></i> Custom Prasmanan
                    </a>
                    <a href="status.php" id="nav-status" class="nav-btn px-4 py-2 rounded-xl text-sm font-semibold transition-all <?= navClass('status', $activePage) ?>">
                        <i class="fa-solid fa-receipt mr-1.5"></i> Cek Status
                    </a>
                </nav>

                <!-- Cart Button & Mobile Menu Toggle -->
                <div class="flex items-center space-x-3">
                    <button onclick="toggleCartModal(true)" class="relative p-3 rounded-2xl bg-skybrand-100 text-skybrand-600 hover:bg-skybrand-200 transition-all shadow-sm focus:outline-none">
                        <i class="fa-solid fa-basket-shopping text-xl"></i>
                        <span id="cart-badge" class="hidden absolute -top-1.5 -right-1.5 bg-spicy-600 text-white text-xs font-bold rounded-full h-5 w-5 items-center justify-center badge-pulse">0</span>
                    </button>

                    <button onclick="toggleMobileMenu()" class="md:hidden p-2.5 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl" id="menu-icon"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-100 space-y-1">
                <a href="index.php" class="block w-full text-left px-4 py-2.5 rounded-xl font-medium <?= mobClass('home', $activePage) ?>">
                    <i class="fa-solid fa-house w-6 text-skybrand-500"></i> Beranda
                </a>
                <a href="menu.php" class="block w-full text-left px-4 py-2.5 rounded-xl font-medium <?= mobClass('menu', $activePage) ?>">
                    <i class="fa-solid fa-utensils w-6 text-skybrand-500"></i> Katalog Menu
                </a>
                <a href="prasmanan.php" class="block w-full text-left px-4 py-2.5 rounded-xl font-medium <?= mobClass('custom', $activePage) ?>">
                    <i class="fa-solid fa-bowl-food w-6 text-chili"></i> Custom Prasmanan
                </a>
                <a href="status.php" class="block w-full text-left px-4 py-2.5 rounded-xl font-medium <?= mobClass('status', $activePage) ?>">
                    <i class="fa-solid fa-receipt w-6 text-skybrand-500"></i> Cek Status Pesanan
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT AREA -->
    <main class="flex-grow">
