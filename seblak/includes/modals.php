<!-- MODAL SLIDE-OVER: KERANJANG BELANJA & CHECKOUT -->
<div id="cart-modal" class="fixed inset-0 z-50 hidden overflow-hidden">
    <div onclick="toggleCartModal(false)" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

    <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
        <div class="w-screen max-w-md bg-white shadow-2xl flex flex-col">
            <div class="p-6 bg-skybrand-50 border-b border-skybrand-100 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-bag-shopping text-skybrand-600 text-xl"></i>
                    <h3 class="text-lg font-bold text-slate-800 font-heading">Keranjang Belanja</h3>
                </div>
                <button onclick="toggleCartModal(false)" class="p-2 text-slate-400 hover:text-slate-600 rounded-xl hover:bg-slate-200/50">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-6 space-y-6">
                <div id="cart-step-items">
                    <div id="cart-items-container" class="space-y-4"></div>
                    <div id="cart-empty-state" class="text-center py-12 text-slate-400 space-y-3">
                        <i class="fa-solid fa-basket-shopping text-5xl text-slate-200"></i>
                        <p class="text-sm">Keranjang Anda masih kosong.</p>
                    </div>
                </div>

                <div id="cart-step-checkout" class="hidden space-y-4">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <h4 class="font-bold text-slate-800 text-sm">Data Pemesan</h4>
                        <button onclick="showCartStep('items')" class="text-xs text-skybrand-600 hover:underline">
                            <i class="fa-solid fa-arrow-left"></i> Kembali ke Item
                        </button>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                        <input type="text" id="cust-name" placeholder="Masukkan nama Anda" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nomor WhatsApp</label>
                        <input type="tel" id="cust-phone" placeholder="081234567890" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe Pesanan</label>
                        <select id="cust-type" onchange="toggleDeliveryAddress()" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm bg-white">
                            <option value="Dine-in">Dine-in (Makan di Tempat)</option>
                            <option value="Takeaway">Takeaway (Bawa Pulang)</option>
                            <option value="Delivery">Delivery (Pengiriman)</option>
                        </select>
                    </div>
                    <div id="delivery-address-wrap" class="hidden space-y-3 p-3.5 rounded-xl bg-skybrand-50/70 border border-skybrand-100">
                        <div class="flex items-center gap-2 text-xs font-bold text-skybrand-600">
                            <i class="fa-solid fa-location-dot"></i> Alamat Pengantaran
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat Lengkap</label>
                            <textarea id="cust-address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm bg-white"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Patokan (Opsional)</label>
                            <input type="text" id="cust-landmark" placeholder="Contoh: Depan masjid, pagar hijau" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Metode Pembayaran</label>
                        <select id="cust-payment" onchange="updatePaymentInfo()" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm bg-white">
                            <option value="QRIS">QRIS (Scan Barcode)</option>
                            <option value="Cash">Cash / Tunai</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                        <p id="payment-delivery-note" class="hidden mt-1.5 text-[11px] text-slate-500">
                            <i class="fa-solid fa-circle-info text-skybrand-600"></i> Pesanan Delivery tidak bisa bayar tunai (Cash), silakan pilih QRIS atau Transfer.
                        </p>
                        <div id="qris-checkout-box" class="mt-3 p-4 rounded-xl bg-skybrand-50/70 border border-skybrand-100 text-center space-y-2">
                            <div class="text-xs font-bold text-skybrand-600"><i class="fa-solid fa-qrcode"></i> Scan QRIS untuk Membayar</div>
                            <img src="images/qris.png" alt="Barcode QRIS" class="w-44 h-44 mx-auto rounded-xl bg-white p-2 border border-slate-200">
                            <p class="text-[11px] text-slate-500">Scan memakai m-banking / e-wallet (GoPay, OVO, DANA, ShopeePay, dll).<br>Nominal: <span id="qris-checkout-total" class="font-bold text-slate-800">Rp 0</span></p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Khusus (Opsional)</label>
                        <textarea id="cust-notes" rows="2" placeholder="Contoh: Pisah kuah, sendok tambahkan" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus:border-skybrand-500 text-sm"></textarea>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-slate-50 border-t border-slate-100 space-y-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-slate-500 font-medium">Subtotal</span>
                    <span id="cart-total-price" class="text-xl font-extrabold text-slate-900">Rp 0</span>
                </div>
                <div id="cart-footer-items-btn">
                    <button onclick="showCartStep('checkout')" id="btn-to-checkout" disabled class="w-full py-3.5 rounded-xl bg-skybrand-500 hover:bg-skybrand-600 disabled:bg-slate-200 text-white font-bold text-sm shadow-md transition-all">
                        Lanjut ke Pemesanan
                    </button>
                </div>
                <div id="cart-footer-checkout-btn" class="hidden">
                    <button onclick="processCheckout()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-spicy-600 to-chili hover:opacity-95 text-white font-bold text-sm shadow-lg shadow-spicy-500/20 transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Pesanan (Checkout)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL RECEIPT / NOTA DIGITAL -->
<div id="receipt-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl space-y-6 relative border border-slate-100">
        <button onclick="closeReceiptModal()" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-slate-600">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
        <div class="text-center space-y-2">
            <div class="w-16 h-16 bg-green-100 text-green-500 rounded-full flex items-center justify-center text-3xl mx-auto">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h3 class="text-2xl font-bold font-heading text-slate-900">Pesanan Berhasil!</h3>
            <p class="text-xs text-slate-500">Nota digital resmi Seblak & Bakso Aci Juara</p>
        </div>
        <div class="bg-slate-50 p-5 rounded-2xl border border-dashed border-slate-200 text-xs space-y-3 font-mono">
            <div class="flex justify-between border-b border-slate-200 pb-2">
                <span class="text-slate-400">ID Pesanan:</span>
                <span id="rec-id" class="font-bold text-skybrand-600">SBK-00000</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Pemesan:</span>
                <span id="rec-name" class="text-slate-700">Nama</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Tipe / Bayar:</span>
                <span id="rec-type-pay" class="text-slate-700">Dine-in / QRIS</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Waktu:</span>
                <span id="rec-time" class="text-slate-700">Date</span>
            </div>
            <div id="rec-address-row" class="hidden">
                <span class="text-slate-400 block">Alamat Antar:</span>
                <span id="rec-address" class="text-slate-700 break-words"></span>
            </div>
            <div id="rec-qris-row" class="hidden text-center space-y-2 py-1">
                <span class="text-slate-400 block">Scan QRIS untuk membayar:</span>
                <img src="images/qris.png" alt="Barcode QRIS" class="w-40 h-40 mx-auto rounded-xl bg-white p-2 border border-slate-200">
            </div>
            <div class="border-b border-slate-200"></div>
            <div class="py-2 space-y-1" id="rec-items-list"></div>
            <div class="flex justify-between border-t border-slate-200 pt-2 font-bold text-sm text-slate-900">
                <span>TOTAL:</span>
                <span id="rec-total" class="text-spicy-600">Rp 0</span>
            </div>
        </div>
        <div class="space-y-2">
            <button onclick="copyOrderIdAndTrack()" class="w-full py-3 rounded-xl bg-skybrand-500 hover:bg-skybrand-600 text-white font-bold text-xs uppercase tracking-wider transition-all">
                Lacak Status Pesanan Ini
            </button>
            <button onclick="closeReceiptModal()" class="w-full py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs uppercase tracking-wider transition-all">
                Tutup & Kembali
            </button>
        </div>
    </div>
</div>

<!-- MODAL DETAIL MENU -->
<div id="menu-detail-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target===this) closeMenuDetail()">
    <div class="modal-pop bg-white rounded-3xl max-w-3xl w-full shadow-2xl relative border border-slate-100 my-auto">
        <button onclick="closeMenuDetail()" class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/90 text-slate-500 hover:text-slate-800 shadow flex items-center justify-center">
            <i class="fa-solid fa-xmark text-lg"></i>
        </button>
        <div id="menu-detail-content"></div>
    </div>
</div>
