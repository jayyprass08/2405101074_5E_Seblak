// Panel admin -> semua data lewat api/admin.php (PostgreSQL), login pakai session PHP
const ADMIN_API = 'api/admin.php';
let adminOrders = [];
let adminMenu = [];
let currentAdminTab = 'orders';
let pendingMenuImage = '';

const adminCall  = (action, payload) => apiPost(`${ADMIN_API}?action=${action}`, payload);
const adminFetch = (action) => apiFetch(`${ADMIN_API}?action=${action}`);

// ---------------- AUTH ----------------
async function initAdmin() {
    try {
        const me = await adminFetch('me');
        if (me.loggedIn) return showAdminApp();
    } catch (e) { console.error(e); }
    document.getElementById('admin-login-screen').classList.remove('hidden');
}

async function submitAdminLogin() {
    const username = document.getElementById('admin-username').value.trim();
    const password = document.getElementById('admin-password').value;
    const err = document.getElementById('admin-login-error');
    err.classList.add('hidden');
    try {
        await adminCall('login', { username, password });
        document.getElementById('admin-password').value = '';
        showAdminApp();
    } catch (e) {
        err.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> ${escapeHtml(e.message)}`;
        err.classList.remove('hidden');
    }
}

async function adminLogout() {
    try { await adminCall('logout'); } catch (e) {}
    location.reload();
}

async function showAdminApp() {
    document.getElementById('admin-login-screen').classList.add('hidden');
    document.getElementById('admin-app').classList.remove('hidden');
    switchAdminTab(currentAdminTab);
    await reloadAdminData();
}

async function reloadAdminData() {
    try {
        const [o, m] = await Promise.all([adminFetch('orders'), adminFetch('menu_list')]);
        adminOrders = o.orders;
        adminMenu = m.menu;
        renderAdminAll();
    } catch (e) {
        if (e.status === 401) return location.reload();
        alert(e.message);
    }
}

function renderAdminAll() {
    renderSummary();
    renderTransactionTable();
    renderAdminMenuTable();
    renderStockTable();
}

// ---------------- TAB ----------------
function switchAdminTab(tab) {
    currentAdminTab = tab;
    ['orders', 'menu', 'stock'].forEach(t => {
        document.getElementById('admin-sub-' + t).classList.toggle('hidden', t !== tab);
        document.getElementById('admin-sub-btn-' + t).classList.toggle('active', t === tab);
    });
}

// ---------------- RINGKASAN ----------------
function renderSummary() {
    const count = s => adminOrders.filter(o => o.statusStep === s).length;
    const revenue = adminOrders.reduce((a, o) => a + o.total, 0);
    const cards = [
        { label: 'Total Transaksi', value: adminOrders.length, icon: 'fa-receipt', color: 'text-skybrand-600' },
        { label: 'Total Pendapatan', value: formatRupiah(revenue), icon: 'fa-sack-dollar', color: 'text-green-600' },
        { label: 'Diterima', value: count(1), icon: 'fa-file-invoice', color: 'text-skybrand-500' },
        { label: 'Diproses', value: count(2), icon: 'fa-fire-burner', color: 'text-chili' },
        { label: 'Siap / Diantar', value: count(3), icon: 'fa-circle-check', color: 'text-green-600' }
    ];
    document.getElementById('admin-summary').innerHTML = cards.map(c => `
        <div class="stat-card">
            <p class="text-xs text-slate-400 font-semibold flex items-center gap-1.5"><i class="fa-solid ${c.icon} ${c.color}"></i> ${c.label}</p>
            <p class="text-xl font-extrabold text-slate-800 mt-1">${c.value}</p>
        </div>`).join('');
}

// ---------------- TRANSAKSI ----------------
function renderTransactionTable() {
    const q = document.getElementById('tx-search').value.trim().toLowerCase();
    const st = document.getElementById('tx-filter-status').value;
    const rows = adminOrders.filter(o =>
        (st === 'all' || String(o.statusStep) === st) &&
        (!q || o.id.toLowerCase().includes(q) || o.name.toLowerCase().includes(q) || (o.phone || '').toLowerCase().includes(q))
    );
    const body = document.getElementById('tx-table-body');
    if (!rows.length) {
        body.innerHTML = `<tr><td colspan="9" class="text-center text-slate-400 py-10">Belum ada transaksi.</td></tr>`;
        return;
    }
    body.innerHTML = rows.map((o, i) => `
        <tr>
            <td>${i + 1}</td>
            <td class="font-mono font-bold text-skybrand-600">${escapeHtml(o.id)}</td>
            <td class="whitespace-nowrap text-xs">${escapeHtml(o.time)}</td>
            <td><div class="font-semibold">${escapeHtml(o.name)}</div><div class="text-xs text-slate-400">${escapeHtml(o.phone)}</div></td>
            <td class="text-xs">${escapeHtml(o.type)} / ${escapeHtml(o.payment)}</td>
            <td class="text-center">${o.items.reduce((a, x) => a + x.qty, 0)}</td>
            <td class="text-right font-bold">${formatRupiah(o.total)}</td>
            <td>
                <select class="status-select" onchange="changeOrderStatus('${o.id}', this.value)">
                    ${[1, 2, 3].map(s => `<option value="${s}" ${o.statusStep === s ? 'selected' : ''}>${ORDER_STATUS[s].label}</option>`).join('')}
                </select>
            </td>
            <td class="text-center whitespace-nowrap">
                <button class="icon-btn" title="Detail" onclick="openOrderDetail('${o.id}')"><i class="fa-solid fa-eye"></i></button>
                <button class="icon-btn danger" title="Hapus" onclick="deleteOrder('${o.id}')"><i class="fa-solid fa-trash-can"></i></button>
            </td>
        </tr>`).join('');
}

async function changeOrderStatus(id, step) {
    try {
        await adminCall('set_status', { id, step: Number(step) });
        const o = adminOrders.find(x => x.id === id);
        if (o) o.statusStep = Number(step);
        renderSummary();
    } catch (e) { alert(e.message); reloadAdminData(); }
}

async function deleteOrder(id) {
    if (!confirm(`Hapus transaksi ${id}? Tindakan ini tidak bisa dibatalkan.`)) return;
    try { await adminCall('delete_order', { id }); await reloadAdminData(); }
    catch (e) { alert(e.message); }
}

function openOrderDetail(id) {
    const o = adminOrders.find(x => x.id === id);
    if (!o) return;
    document.getElementById('order-detail-content').innerHTML = `
        <h3 class="text-xl font-bold font-heading text-slate-900 mb-1">Detail Transaksi</h3>
        <p class="font-mono font-bold text-skybrand-600 mb-4">${escapeHtml(o.id)}</p>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-400">Pemesan</span><span class="font-semibold">${escapeHtml(o.name)}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">WhatsApp</span><span>${escapeHtml(o.phone)}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Tipe / Bayar</span><span>${escapeHtml(o.type)} / ${escapeHtml(o.payment)}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Waktu</span><span>${escapeHtml(o.time)}</span></div>
            <div class="flex justify-between"><span class="text-slate-400">Status</span><span class="status-badge status-${o.statusStep}">${ORDER_STATUS[o.statusStep].label}</span></div>
            ${o.address ? `<div><span class="text-slate-400 block">Alamat</span><span>${escapeHtml(o.address)}${o.landmark ? ` (Patokan: ${escapeHtml(o.landmark)})` : ''}</span></div>` : ''}
            ${o.notes ? `<div><span class="text-slate-400 block">Catatan</span><span>${escapeHtml(o.notes)}</span></div>` : ''}
        </div>
        <div class="mt-4 pt-3 border-t border-slate-100 space-y-1 text-sm">
            ${o.items.map(i => `<div class="flex justify-between"><span>${i.qty}x ${escapeHtml(i.name)}</span><span>${formatRupiah(i.price * i.qty)}</span></div>`).join('')}
        </div>
        <div class="mt-3 pt-3 border-t border-slate-200 flex justify-between font-bold">
            <span>Total</span><span class="text-spicy-600">${formatRupiah(o.total)}</span>
        </div>`;
    document.getElementById('order-detail-modal').classList.remove('hidden');
}
function closeOrderDetail() { document.getElementById('order-detail-modal').classList.add('hidden'); }

// ---------------- KELOLA MENU ----------------
function renderAdminMenuTable() {
    const body = document.getElementById('admin-menu-body');
    if (!adminMenu.length) {
        body.innerHTML = `<tr><td colspan="6" class="text-center text-slate-400 py-10">Belum ada menu.</td></tr>`;
        return;
    }
    body.innerHTML = adminMenu.map(m => `
        <tr>
            <td><div class="flex items-center gap-3">
                <img src="${escapeHtml(m.image)}" class="w-12 h-12 rounded-xl object-cover border border-slate-100" alt="">
                <span class="font-semibold">${escapeHtml(m.name)}</span></div></td>
            <td>${escapeHtml((categoryInfo[m.category] || {}).label || m.category)}</td>
            <td class="text-right font-bold">${formatRupiah(m.price)}</td>
            <td class="text-center">${stockBadge(m.stock)}</td>
            <td class="text-center">${m.isBestSeller ? '<i class="fa-solid fa-fire text-spicy-500"></i>' : '-'}</td>
            <td class="text-center whitespace-nowrap">
                <button class="icon-btn" title="Edit" onclick="openMenuForm('${m.id}')"><i class="fa-solid fa-pen"></i></button>
                <button class="icon-btn danger" title="Hapus" onclick="deleteMenu('${m.id}')"><i class="fa-solid fa-trash-can"></i></button>
            </td>
        </tr>`).join('');
}

function openMenuForm(id) {
    const m = id ? adminMenu.find(x => x.id === id) : null;
    document.getElementById('menu-form-title').innerText = m ? 'Edit Menu' : 'Tambah Menu';
    document.getElementById('mf-id').value = m ? m.id : '';
    document.getElementById('mf-name').value = m ? m.name : '';
    document.getElementById('mf-category').value = m ? m.category : 'seblak';
    document.getElementById('mf-price').value = m ? m.price : '';
    document.getElementById('mf-stock').value = m ? m.stock : 10;
    document.getElementById('mf-desc').value = m ? (m.desc || '') : '';
    document.getElementById('mf-ingredients').value = m ? m.ingredients.join(', ') : '';
    document.getElementById('mf-portion').value = m ? (m.portion || '') : '';
    document.getElementById('mf-prep').value = m ? (m.prepTime || '') : '';
    document.getElementById('mf-bestseller').checked = m ? m.isBestSeller : false;
    document.getElementById('mf-spicy').checked = m ? m.allowSpicy : true;
    document.getElementById('mf-image-file').value = '';
    pendingMenuImage = m ? m.image : '';
    document.getElementById('mf-image-url').value = pendingMenuImage;
    document.getElementById('mf-image-preview').src = pendingMenuImage || 'images/logo.jpg';
    document.getElementById('menu-form-modal').classList.remove('hidden');
}
function closeMenuForm() { document.getElementById('menu-form-modal').classList.add('hidden'); }

function previewMenuImageUrl(v) {
    pendingMenuImage = v.trim();
    document.getElementById('mf-image-preview').src = pendingMenuImage || 'images/logo.jpg';
}

async function handleMenuImageFile(input) {
    const file = input.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('file', file);
    try {
        const res = await apiFetch(`${ADMIN_API}?action=upload_image`, { method: 'POST', body: fd });
        pendingMenuImage = res.path;
        document.getElementById('mf-image-url').value = res.path;
        document.getElementById('mf-image-preview').src = res.path;
    } catch (e) { alert(e.message); input.value = ''; }
}

async function saveMenuForm() {
    const payload = {
        id: document.getElementById('mf-id').value,
        name: document.getElementById('mf-name').value.trim(),
        category: document.getElementById('mf-category').value,
        price: parseInt(document.getElementById('mf-price').value, 10),
        stock: parseInt(document.getElementById('mf-stock').value, 10),
        desc: document.getElementById('mf-desc').value.trim(),
        ingredients: document.getElementById('mf-ingredients').value.split(',').map(s => s.trim()).filter(Boolean),
        portion: document.getElementById('mf-portion').value.trim(),
        prepTime: document.getElementById('mf-prep').value.trim(),
        image: document.getElementById('mf-image-url').value.trim() || pendingMenuImage,
        isBestSeller: document.getElementById('mf-bestseller').checked,
        allowSpicy: document.getElementById('mf-spicy').checked
    };
    if (!payload.name || isNaN(payload.price) || payload.price < 0 || isNaN(payload.stock) || payload.stock < 0) {
        alert('Nama, harga, dan stok wajib diisi dengan benar.');
        return;
    }
    try { await adminCall('menu_save', payload); closeMenuForm(); await reloadAdminData(); }
    catch (e) { alert(e.message); }
}

async function deleteMenu(id) {
    const m = adminMenu.find(x => x.id === id);
    if (!m || !confirm(`Hapus menu "${m.name}"?`)) return;
    try { await adminCall('menu_delete', { id }); await reloadAdminData(); }
    catch (e) { alert(e.message); }
}

// ---------------- STOK ----------------
function renderStockTable() {
    document.getElementById('stock-table-body').innerHTML = adminMenu.map(m => `
        <tr>
            <td class="font-semibold">${escapeHtml(m.name)}</td>
            <td>${escapeHtml((categoryInfo[m.category] || {}).label || m.category)}</td>
            <td>${stockBadge(m.stock)}</td>
            <td class="text-right whitespace-nowrap">
                <button class="icon-btn" onclick="adjustStock('${m.id}', -1)">-</button>
                <input type="number" min="0" value="${m.stock}" onchange="setStock('${m.id}', this.value)" class="w-16 text-center px-2 py-1 rounded-lg border border-slate-200 text-sm mx-1">
                <button class="icon-btn" onclick="adjustStock('${m.id}', 1)">+</button>
            </td>
        </tr>`).join('');
}

async function setStock(id, value) {
    const stock = Math.max(0, parseInt(value, 10) || 0);
    try { await adminCall('set_stock', { id, stock }); await reloadAdminData(); }
    catch (e) { alert(e.message); }
}
function adjustStock(id, d) {
    const m = adminMenu.find(x => x.id === id);
    if (m) setStock(id, Math.max(0, m.stock + d));
}
async function resetStock() {
    if (!confirm('Reset semua stok ke jumlah awal?')) return;
    try { await adminCall('reset_stock'); await reloadAdminData(); }
    catch (e) { alert(e.message); }
}

document.addEventListener('DOMContentLoaded', initAdmin);
