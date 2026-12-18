// Data menu diambil dari database PostgreSQL lewat api/menu.php
let menuItems = [];

const categoryInfo = {
    seblak:  { label: 'Seblak',               icon: 'fa-fire',         color: 'text-spicy-500' },
    baci:    { label: 'Bakso Aci',            icon: 'fa-circle-dot',   color: 'text-amber-500' },
    minuman: { label: 'Minuman / Sampingan',  icon: 'fa-glass-water',  color: 'text-cyan-500' }
};

const spicyLabels = ['Tanpa pedas', 'Sedikit', 'Sedang', 'Pedas', 'Sangat pedas', 'Extra pedas'];

// Status transaksi (statusStep pada order)
const ORDER_STATUS = {
    1: { label: 'Diterima',       icon: 'fa-file-invoice' },
    2: { label: 'Diproses',       icon: 'fa-fire-burner' },
    3: { label: 'Siap / Diantar', icon: 'fa-circle-check' }
};

// --- UTILS ---
function escapeHtml(str) {
    return String(str ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));
}

function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
}

// --- API HELPER ---
async function apiFetch(url, options = {}) {
    let res;
    try {
        res = await fetch(url, options);
    } catch (e) {
        throw new Error('Tidak dapat terhubung ke server.');
    }
    let data = null;
    try { data = await res.json(); } catch (e) {}
    if (!data || data.ok === false) {
        const err = new Error((data && data.error) || 'Terjadi kesalahan server.');
        err.status = res.status;
        throw err;
    }
    return data;
}

function apiPost(url, payload) {
    return apiFetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload || {})
    });
}

async function loadMenuFromServer() {
    const data = await apiFetch('api/menu.php');
    menuItems = data.menu;
    if (typeof customOptions !== 'undefined' && data.custom) {
        customOptions.soups = data.custom.soups;
        customOptions.toppings = data.custom.toppings;
    }
    return data;
}

function stockBadge(stock) {
    if (stock === 0) return '<span class="px-2 py-1 rounded-lg bg-red-100 text-red-600 text-xs font-bold">Habis</span>';
    if (stock <= 5) return `<span class="px-2 py-1 rounded-lg bg-amber-100 text-amber-700 text-xs font-bold">Menipis (${stock})</span>`;
    return `<span class="px-2 py-1 rounded-lg bg-green-100 text-green-700 text-xs font-bold">Tersedia (${stock})</span>`;
}
