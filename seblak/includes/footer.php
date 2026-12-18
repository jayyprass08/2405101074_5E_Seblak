    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-10 mt-auto border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center space-x-2 text-white font-bold text-lg mb-3">
                    <i class="fa-solid fa-fire-burner text-spicy-500"></i>
                    <span>Seblak & Bakso Aci Juara</span>
                </div>
                <p class="text-xs leading-relaxed text-slate-400">
                    Aplikasi Web Pemesanan Kuliner Interaktif dibangun sebagai Project UTS Mata Kuliah Pemrograman Web.
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-sm">Jam Operasional</h4>
                <p class="text-xs text-slate-400">Senin - kamis: 11:00 - 21:00 WIB</p>
                <p class="text-xs text-slate-400">Jumat- Minggu: 11:00 - 21:30 WIB</p>
                <p class="text-xs text-slate-400 mt-1">Alamat: Jl. husni thamrin kec.taman</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3 text-sm">Metode Pembayaran</h4>
                <div class="flex gap-2">
                    <span class="px-2.5 py-1 bg-slate-800 rounded text-xs font-mono text-slate-300">QRIS</span>
                    <span class="px-2.5 py-1 bg-slate-800 rounded text-xs font-mono text-slate-300">CASH</span>
                    <span class="px-2.5 py-1 bg-slate-800 rounded text-xs font-mono text-slate-300">TRANSFER</span>
                </div>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-6 border-t border-slate-800 text-center text-xs text-slate-500">
            &copy; 2026 Seblak & Bakso Aci Juara. Made with <i class="fa-solid fa-heart text-spicy-500 mx-0.5"></i> for Web Development UTS.
            <span class="mx-1">•</span> <a href="admin.php" class="hover:text-skybrand-400 transition-colors"><i class="fa-solid fa-user-shield"></i> Login Admin</a>
        </div>
    </footer>

    <?php include __DIR__ . '/modals.php'; ?>

    <script src="js/data.js?v=<?= @filemtime(__DIR__ . '/../js/data.js') ?>"></script>
    <script src="js/script.js?v=<?= @filemtime(__DIR__ . '/../js/script.js') ?>"></script>
    <?php if (!empty($extraScript)) echo $extraScript; ?>
</body>
</html>
