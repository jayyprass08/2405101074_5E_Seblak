<?php
require 'config.php';

$pageTitle  = 'Seblak & Bakso Aci Bang Jayy - Pedas Bikin Nagih!';
$activePage = 'home';
include __DIR__ . '/includes/header.php';
?>


<!-- SECTION: HOME / HERO -->
<section id="tab-home" class="tab-content transition-opacity duration-300">
    <!-- Hero Banner -->
    <div class="hero-bg py-12 lg:py-20 border-b border-skybrand-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-skybrand-200 shadow-sm text-xs font-semibold text-spicy-600">
                        <span class="flex h-2 w-2 rounded-full bg-spicy-500 animate-ping"></span>
                        Sensasi Pedas Rempah Asli Kencur dan Kuah kaldu Sapi!
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-tight">
                        Nikmati Kerenyahan <span class="bg-gradient-to-r from-spicy-600 to-chili bg-clip-text text-transparent">Seblak & Bakso Aci</span> Bang Jayy
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                        Bebas kreasi topping favoritmu di Seblak Bang Jayy atau nikmati kenyalnya Bakso Aci kuah kaldu sapi melimpah. Segar, gurih, dan pedasnya mantap!
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start pt-2">
                        <a href="prasmanan.php" class="px-8 py-4 rounded-2xl bg-gradient-to-r from-spicy-600 to-chili text-white font-bold text-base shadow-lg shadow-spicy-500/30 hover:shadow-xl hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-pepper-hot"></i> Buat Seblak Custom
                        </a>
                        <a href="menu.php" class="px-8 py-4 rounded-2xl bg-white text-slate-700 font-bold text-base border-2 border-skybrand-200 hover:border-skybrand-400 hover:bg-skybrand-50 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-book-open"></i> Lihat Semua Menu
                        </a>
                    </div>

                    <div class="pt-8 grid grid-cols-3 gap-4 border-t border-skybrand-200/60 max-w-lg mx-auto lg:mx-0">
                        <div>
                            <h4 class="font-bold text-slate-800 text-lg">100%</h4>
                            <p class="text-xs text-slate-500">Bumbu Rempah Asli</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative w-full max-w-md">
                        <div class="absolute inset-0 bg-gradient-to-tr from-skybrand-300 to-spicy-400 rounded-3xl rotate-6 blur-lg opacity-40"></div>
                        <div class="relative bg-white p-4 rounded-3xl shadow-2xl border border-skybrand-100">
                            <img src="images/seblak-cuanki.jpeg" alt="Seblak & Bakso" class="rounded-2xl w-full h-80 object-cover shadow-md">
                            <div class="absolute -bottom-4 -left-4 bg-white p-3.5 rounded-2xl shadow-xl flex items-center space-x-3 border border-slate-100">
                                <div class="w-10 h-10 rounded-xl bg-green-100 text-green-600 flex items-center justify-center font-bold text-lg">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-slate-400">Layanan</p>
                                    <p class="text-xs font-bold text-slate-800">Dine-in, Takeaway & Delivery</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Favorites Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex justify-between items-end mb-8">
            <div>
                <span class="text-xs font-bold text-skybrand-600 tracking-wider uppercase">Pilihan Favorit</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 font-heading">Menu Best Seller Hari Ini</h2>
            </div>
            <a href="menu.php" class="text-skybrand-600 hover:text-skybrand-700 font-semibold text-sm flex items-center gap-1">
                Lihat Lainnya <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="home-bestsellers">
            <!-- Dynamic rendering via JS -->
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
