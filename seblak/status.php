<?php
$pageTitle  = 'Cek Status Pesanan - Seblak & Bakso Aci Bang Jayy';
$activePage = 'status';

// Jika dibuka dari nota: status.php?id=SBK-123456 -> otomatis dicari
$extraScript = <<<'JS'
<script>
document.addEventListener('DOMContentLoaded', function () {
    const id = new URLSearchParams(window.location.search).get('id');
    const input = document.getElementById('track-order-id');
    if (id && input && typeof trackOrder === 'function') {
        input.value = id;
        trackOrder();
    }
});
</script>
JS;

include __DIR__ . '/includes/header.php';
?>

<!-- SECTION: STATUS PESANAN / ORDER TRACKING -->
<section id="tab-status" class="tab-content py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-xl mx-auto mb-8">
        <h2 class="text-3xl font-extrabold text-slate-900 font-heading">Lacak Status Pesanan</h2>
        <p class="text-slate-600 mt-2">Masukkan ID Pesanan Anda untuk melihat proses pengerjaan ditiap tahap.</p>
    </div>

    <!-- Search Form -->
    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200 max-w-md mx-auto mb-8 flex gap-2">
        <input type="text" id="track-order-id" placeholder="Contoh: SBK-849201" class="flex-grow px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 font-mono text-sm uppercase">
        <button onclick="trackOrder()" class="px-5 py-2.5 rounded-xl bg-skybrand-500 hover:bg-skybrand-600 text-white font-bold text-sm transition-all flex items-center gap-1.5">
            <i class="fa-solid fa-magnifying-glass"></i> Cari
        </button>
    </div>

    <!-- Tracking Result Container -->
    <div id="tracking-result-container" class="hidden space-y-6">
        <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-md border border-skybrand-100">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center pb-6 border-b border-slate-100 gap-2">
                <div>
                    <span class="text-xs text-slate-400 uppercase tracking-wider font-semibold">Nomor Resi / ID</span>
                    <h3 id="res-order-id" class="text-xl font-bold font-mono text-skybrand-600">SBK-000000</h3>
                </div>
                <div class="text-left sm:text-right">
                    <span class="text-xs text-slate-400 block">Waktu Pemesanan</span>
                    <span id="res-order-time" class="text-xs font-semibold text-slate-700">26 Oct 2026, 08:30</span>
                </div>
            </div>

            <!-- Progress Bar Steps -->
            <div class="py-8">
                <div class="grid grid-cols-3 gap-2 text-center relative">
                    <div class="absolute top-5 left-[16%] right-[16%] h-1 bg-slate-200 -z-0">
                        <div id="timeline-progress-bar" class="h-full bg-skybrand-500 transition-all duration-500 w-0"></div>
                    </div>

                    <div class="status-step relative z-10 flex flex-col items-center">
                        <div id="step-1-icon" class="w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm mb-2 transition-all">
                            <i class="fa-solid fa-file-invoice"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Diterima</span>
                        <span class="text-[10px] text-slate-400">Masuk Antrean</span>
                    </div>

                    <div class="status-step relative z-10 flex flex-col items-center">
                        <div id="step-2-icon" class="w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm mb-2 transition-all">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Diproses</span>
                        <span class="text-[10px] text-slate-400">Dapur Memasak</span>
                    </div>

                    <div class="status-step relative z-10 flex flex-col items-center">
                        <div id="step-3-icon" class="w-10 h-10 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm mb-2 transition-all">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-700">Siap / Diantar</span>
                        <span class="text-[10px] text-slate-400">Selesai</span>
                    </div>
                </div>
            </div>

            <div id="res-address-box" class="hidden mb-4 p-4 rounded-xl bg-white border border-slate-100 text-xs text-slate-600">
                <span class="font-bold text-slate-800 block mb-1"><i class="fa-solid fa-location-dot text-spicy-500"></i> Alamat Pengantaran</span>
                <span id="res-address" class="break-words"></span>
            </div>

            <div class="bg-skybrand-50/50 rounded-xl p-4 border border-skybrand-100">
                <h4 class="font-bold text-slate-800 text-sm mb-3">Rincian Pesanan:</h4>
                <ul id="res-items-list" class="space-y-2 text-xs text-slate-600 divide-y divide-slate-100"></ul>
                <div class="mt-4 pt-3 border-t border-skybrand-200 flex justify-between font-bold text-sm text-slate-800">
                    <span>Total Pembayaran</span>
                    <span id="res-total-price" class="text-skybrand-600">Rp 0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    <div id="tracking-empty" class="text-center py-12 bg-white rounded-2xl border border-dashed border-slate-200">
        <i class="fa-solid fa-search-location text-4xl text-slate-300 mb-3"></i>
        <p class="text-slate-500 text-sm">Belum ada ID pesanan yang dicari atau tidak ditemukan.</p>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
