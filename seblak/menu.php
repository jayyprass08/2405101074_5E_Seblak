<?php
$pageTitle  = 'Katalog Menu - Seblak & Bakso Aci Bang Jayy';
$activePage = 'menu';
include __DIR__ . '/includes/header.php';
?>

<!-- SECTION: KATALOG MENU -->
<section id="tab-menu" class="tab-content py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <h2 class="text-3xl font-extrabold text-slate-900 font-heading">Katalog Menu Spesial</h2>
        <p class="text-slate-600 mt-2">Pilih varian Seblak, Bakso Aci, atau Minuman segar favoritmu!</p>
    </div>

    <!-- Category Filters -->
    <div class="flex flex-wrap items-center justify-center gap-2 mb-8">
        <button onclick="filterCategory('all')" id="filter-all" class="category-btn px-5 py-2.5 rounded-xl font-semibold text-sm transition-all bg-skybrand-500 text-white shadow-md shadow-skybrand-300/50">
            <i class="fa-solid fa-border-all mr-1.5"></i> Semua Menu
        </button>
        <button onclick="filterCategory('seblak')" id="filter-seblak" class="category-btn px-5 py-2.5 rounded-xl font-semibold text-sm transition-all bg-white text-slate-600 hover:bg-skybrand-50 border border-slate-200">
            <i class="fa-solid fa-fire text-spicy-500 mr-1.5"></i> Seblak
        </button>
        <button onclick="filterCategory('baci')" id="filter-baci" class="category-btn px-5 py-2.5 rounded-xl font-semibold text-sm transition-all bg-white text-slate-600 hover:bg-skybrand-50 border border-slate-200">
            <i class="fa-solid fa-circle-dot text-amber-500 mr-1.5"></i> Bakso Aci
        </button>
        <button onclick="filterCategory('minuman')" id="filter-minuman" class="category-btn px-5 py-2.5 rounded-xl font-semibold text-sm transition-all bg-white text-slate-600 hover:bg-skybrand-50 border border-slate-200">
            <i class="fa-solid fa-glass-water text-cyan-500 mr-1.5"></i> Minuman / Sampingan
        </button>
    </div>

    <!-- Menu Grid Container -->
    <div id="menu-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- JS dynamically injects menu cards here -->
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
