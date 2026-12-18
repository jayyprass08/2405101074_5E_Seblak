<?php
$pageTitle  = 'Custom Prasmanan - Seblak & Bakso Aci Bang Jayy';
$activePage = 'custom';
include __DIR__ . '/includes/header.php';
?>

<!-- SECTION: CUSTOM PRASMANAN GENERATOR -->
<section id="tab-custom" class="tab-content py-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="rounded-3xl p-6 sm:p-10 text-white shadow-xl mb-8 relative overflow-hidden bg-cover bg-center"
         style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('images/background.jpg');">
        <div class="relative z-10 max-w-xl">
            <span class="px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-semibold uppercase tracking-wider">Seblak Prasmanan</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold font-heading mt-2">Racik Seblak Impianmu!</h2>
            <p class="text-skybrand-100 text-sm sm:text-base mt-2">Bebas kombinasikan jenis kuah, level pedas, dan berbagai topping lezat pilihanmu.</p>
        </div>
        <i class="fa-solid fa-bowl-rice absolute -right-6 -bottom-8 text-9xl text-white/10 transform -rotate-12"></i>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. Pilih Kuah -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-skybrand-100 text-skybrand-600 flex items-center justify-center text-xs font-extrabold">1</span>
                    Pilih Kuah Spesial
                </h3>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="soup-options"></div>
            </div>

            <!-- 2. Pilih Level Pedas -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <h3 class="font-bold text-slate-800 text-lg mb-4 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-skybrand-100 text-skybrand-600 flex items-center justify-center text-xs font-extrabold">2</span>
                    Tingkat Kepedasan
                </h3>
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2" id="spicy-options"></div>
            </div>

            <!-- 3. Pilih Topping / Isian -->
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-slate-800 text-lg flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-skybrand-100 text-skybrand-600 flex items-center justify-center text-xs font-extrabold">3</span>
                        Pilih Topping / Isian (Bebas Pilih)
                    </h3>
                    <span class="text-xs text-slate-400">Harga per item</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="topping-options"></div>
            </div>
        </div>

        <!-- Live Summary Sidebar -->
        <div class="lg:col-span-4">
            <div class="bg-white p-6 rounded-2xl shadow-md border border-skybrand-100 sticky top-28 space-y-5">
                <h3 class="font-bold text-slate-900 text-xl border-b border-slate-100 pb-3 flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-skybrand-500"></i> Ringkasan Racikan
                </h3>

                <div class="space-y-3 text-sm">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Jenis Kuah:</span>
                        <span id="summary-soup" class="font-semibold text-slate-800">Original</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Level Pedas:</span>
                        <span id="summary-spicy" class="font-semibold text-spicy-600">Level 1</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block mb-1">Topping Dipilih:</span>
                        <div id="summary-toppings" class="flex flex-wrap gap-1 min-h-[40px] p-2 bg-slate-50 rounded-xl">
                            <span class="text-xs text-slate-400 italic">Belum ada topping dipilih</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <div class="flex justify-between items-end mb-4">
                        <div>
                            <span class="text-xs text-slate-400 font-medium">Total Harga</span>
                            <p id="custom-total-price" class="text-2xl font-extrabold text-skybrand-600">Rp 0</p>
                        </div>
                    </div>
                    <button onclick="addCustomToCart()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-spicy-600 to-chili text-white font-bold text-sm shadow-lg shadow-spicy-500/20 hover:scale-[1.01] transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-cart-plus"></i> Tambahkan ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
