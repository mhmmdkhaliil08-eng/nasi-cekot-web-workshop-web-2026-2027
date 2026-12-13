/**
 * Nasi Cekot — Cart & Ordering Engine (Single JS File for Cart)
 * - Syncs "+ Tambah" & "- qty +" steppers across both PILIH floating cards and menu grid
 * - Category chip filtering, sold-out / stock-limit guards, closed-store guard
 * - Number roll on prices, cart badge bounce, localStorage persistence
 * - Submits strictly via POST to route('katalog.pesan') with CSRF + honeypot
 */

export function initKatalogCart() {
    const configEl = document.getElementById('nc-cart-config');
    if (!configEl) return;

    let cfg;
    try {
        cfg = JSON.parse(configEl.textContent || '{}');
    } catch {
        return;
    }

    const STORAGE_KEY = 'nc_katalog_cart';
    const items = Array.isArray(cfg.items) ? cfg.items : [];
    const brandName = cfg.brandName || 'Nasi Cekot';
    const waNumber = String(cfg.waNumber || '6281360393271').replace(/\D+/g, '') || '6281360393271';
    const storeOpen = Boolean(cfg.storeOpen);
    const storeCloseMsg = cfg.storeCloseMsg || 'Toko saat ini sedang tutup.';
    const minOrder = Number(cfg.minOrder) || 0;
    const freeShipMin = Number(cfg.freeShipMin) || 0;
    const defaultShipping = Number(cfg.defaultShipping) || 0;
    const hasServerErrors = Boolean(cfg.hasServerErrors);
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const itemMap = new Map();
    items.forEach((m) => itemMap.set(String(m.id), m));

    // DOM elements
    const navCartCount = document.getElementById('nc-nav-cart-count');
    const floatingBar = document.getElementById('nc-floating-cart-bar');
    const barCount = document.getElementById('nc-bar-count');
    const barTotal = document.getElementById('nc-bar-total');
    const drawerOverlay = document.getElementById('nc-cart-drawer');
    const drawerList = document.getElementById('nc-cart-items-list');
    const hiddenQtyWrap = document.getElementById('nc-hidden-qty-inputs');
    const subtotalEl = document.getElementById('nc-summary-subtotal');
    const shippingEl = document.getElementById('nc-summary-shipping');
    const grandTotalEl = document.getElementById('nc-summary-grand-total');
    const noticeEl = document.getElementById('nc-cart-notice');
    const submitBtn = document.getElementById('nc-submit-order-btn');
    const waOrderBtn = document.getElementById('nc-wa-order-btn');
    const orderForm = document.getElementById('nc-order-form');
    const deliveryFields = document.getElementById('nc-delivery-fields');
    const zoneSelect = document.getElementById('nc-zone-select');
    const addressInput = document.getElementById('nc-cust-address');
    const nameInput = document.getElementById('nc-cust-name');
    const phoneInput = document.getElementById('nc-cust-phone');
    const notesInput = document.getElementById('nc-cust-notes');

    // Quick-View menu detail modal elements
    const detailModal = document.getElementById('nc-menu-detail-modal');
    const detailImg = document.getElementById('nc-detail-img');
    const detailFallback = document.getElementById('nc-detail-fallback');
    const detailFallbackChar = document.getElementById('nc-detail-fallback-char');
    const detailStock = document.getElementById('nc-detail-stock');
    const detailCat = document.getElementById('nc-detail-cat');
    const detailTitle = document.getElementById('nc-detail-title');
    const detailPrice = document.getElementById('nc-detail-price');
    const detailDesc = document.getElementById('nc-detail-desc');
    const detailCartControl = document.getElementById('nc-detail-cart-control');

    // Cart state: { [id]: qty }
    let cart = {};
    const rolledValues = new WeakMap();

    function formatRp(num) {
        return 'Rp ' + Math.round(Number(num) || 0).toLocaleString('id-ID');
    }

    function animatePrice(el, targetValue) {
        if (!el) return;
        const target = Math.round(Number(targetValue) || 0);
        const start = rolledValues.has(el) ? rolledValues.get(el) : target;
        rolledValues.set(el, target);

        if (prefersReducedMotion || start === target) {
            el.textContent = formatRp(target);
            return;
        }

        const duration = 260;
        const t0 = performance.now();
        function step(now) {
            const p = Math.min(1, (now - t0) / duration);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = formatRp(start + (target - start) * eased);
            if (p < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = formatRp(target);
            }
        }
        window.requestAnimationFrame(step);
    }

    function bounceBadge(el) {
        if (!el || prefersReducedMotion) return;
        el.classList.remove('nc-badge-bounce');
        void el.offsetWidth;
        el.classList.add('nc-badge-bounce');
    }

    function loadCart() {
        try {
            const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
            Object.entries(raw).forEach(([id, qty]) => {
                const m = itemMap.get(String(id));
                const n = parseInt(qty, 10);
                if (!m || !Number.isFinite(n) || n <= 0) return;
                if (m.sisa !== null && m.sisa !== undefined) {
                    if (m.sisa <= 0) return;
                    cart[String(id)] = Math.min(n, Number(m.sisa), 99);
                } else {
                    cart[String(id)] = Math.min(n, 99);
                }
            });
        } catch {
            cart = {};
        }
    }

    function saveCart() {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        } catch {
            // Ignore storage errors (private browsing)
        }
    }

    function getServiceType() {
        const checked = document.querySelector('input[name="jenis_layanan"]:checked');
        return checked ? checked.value : 'antar';
    }

    function getShippingCost(subtotal) {
        if (getServiceType() === 'ambil') return 0;
        if (subtotal <= 0) return 0;
        if (freeShipMin > 0 && subtotal >= freeShipMin) return 0;
        if (zoneSelect && zoneSelect.options.length > 0) {
            const selected = zoneSelect.options[zoneSelect.selectedIndex];
            const cost = Number(selected?.dataset?.cost);
            if (Number.isFinite(cost) && cost >= 0) return cost;
        }
        return defaultShipping;
    }

    function updateQty(id, delta, triggerBounce = false) {
        if (!storeOpen) return;
        const key = String(id);
        const m = itemMap.get(key);
        if (!m) return;

        const maxStock = m.sisa !== null && m.sisa !== undefined ? Number(m.sisa) : 99;
        if (maxStock <= 0) return;

        const current = cart[key] || 0;
        const next = Math.max(0, Math.min(maxStock, 99, current + delta));

        if (next <= 0) {
            delete cart[key];
        } else {
            cart[key] = next;
        }

        saveCart();
        syncUI(triggerBounce && delta > 0);
    }

    function syncMenuControls() {
        document.querySelectorAll('[data-cart-control]').forEach((wrap) => {
            const id = wrap.dataset.cartControl;
            const qty = cart[String(id)] || 0;
            const m = itemMap.get(String(id));
            const maxStock = m && m.sisa !== null && m.sisa !== undefined ? Number(m.sisa) : 99;
            const soldOut = maxStock <= 0;

            const addBtn = wrap.querySelector('[data-cart-add]');
            const stepper = wrap.querySelector('[data-cart-stepper]');
            const qtySpan = wrap.querySelector('[data-cart-qty]');
            const incBtn = wrap.querySelector('[data-cart-inc]');

            if (!storeOpen || soldOut) {
                if (addBtn) {
                    addBtn.classList.remove('hidden');
                    addBtn.classList.add('inline-flex');
                    addBtn.hidden = false;
                    addBtn.disabled = true;
                }
                if (stepper) {
                    stepper.classList.add('hidden');
                    stepper.classList.remove('inline-flex');
                    stepper.hidden = true;
                }
                return;
            }

            if (qty > 0) {
                if (addBtn) {
                    addBtn.classList.add('hidden');
                    addBtn.classList.remove('inline-flex');
                    addBtn.hidden = true;
                }
                if (stepper) {
                    stepper.classList.remove('hidden');
                    stepper.classList.add('inline-flex');
                    stepper.hidden = false;
                }
                if (qtySpan) qtySpan.textContent = String(qty);
                if (incBtn) incBtn.disabled = qty >= maxStock || qty >= 99;
            } else {
                if (addBtn) {
                    addBtn.classList.remove('hidden');
                    addBtn.classList.add('inline-flex');
                    addBtn.hidden = false;
                    addBtn.disabled = false;
                }
                if (stepper) {
                    stepper.classList.add('hidden');
                    stepper.classList.remove('inline-flex');
                    stepper.hidden = true;
                }
            }
        });
    }

    function syncDrawerList() {
        if (!drawerList || !hiddenQtyWrap) return;
        const entries = Object.entries(cart);

        if (entries.length === 0) {
            drawerList.innerHTML =
                '<p class="py-4 text-center text-xs text-white/50">Keranjang masih kosong. Pilih menu terlebih dahulu.</p>';
            hiddenQtyWrap.innerHTML = '';
            return;
        }

        const listFrag = document.createDocumentFragment();
        const hiddenFrag = document.createDocumentFragment();

        entries.forEach(([id, qty]) => {
            const m = itemMap.get(String(id));
            if (!m) return;

            const row = document.createElement('div');
            row.className = 'flex items-center justify-between gap-3 py-3';

            const info = document.createElement('div');
            info.className = 'min-w-0 flex-1';

            const title = document.createElement('div');
            title.className = 'truncate text-sm font-semibold text-white';
            title.textContent = m.nama;

            const price = document.createElement('div');
            price.className = 'text-xs text-[#F59E0B] mt-0.5';
            price.textContent = `${formatRp(m.harga)} × ${qty}`;

            info.appendChild(title);
            info.appendChild(price);

            const controls = document.createElement('div');
            controls.className = 'inline-flex items-center gap-1.5 rounded-full bg-[#0F0A07] border border-white/10 p-1';

            const dec = document.createElement('button');
            dec.type = 'button';
            dec.className = 'min-w-[36px] min-h-[36px] rounded-full bg-[#17100B] hover:bg-[#C2570C] text-white text-sm font-bold flex items-center justify-center nc-pressable';
            dec.setAttribute('aria-label', `Kurangi ${m.nama}`);
            dec.textContent = '−';
            dec.addEventListener('click', () => updateQty(id, -1));

            const val = document.createElement('span');
            val.className = 'min-w-[20px] text-center text-xs font-bold text-white';
            val.textContent = String(qty);

            const inc = document.createElement('button');
            inc.type = 'button';
            inc.className = 'min-w-[36px] min-h-[36px] rounded-full bg-[#17100B] hover:bg-[#C2570C] text-white text-sm font-bold flex items-center justify-center nc-pressable';
            inc.setAttribute('aria-label', `Tambah ${m.nama}`);
            inc.textContent = '+';
            const maxStock = m.sisa !== null && m.sisa !== undefined ? Number(m.sisa) : 99;
            inc.disabled = qty >= maxStock || qty >= 99;
            inc.addEventListener('click', () => updateQty(id, 1));

            controls.appendChild(dec);
            controls.appendChild(val);
            controls.appendChild(inc);

            row.appendChild(info);
            row.appendChild(controls);
            listFrag.appendChild(row);

            // Hidden input qty[id_menu]
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = `qty[${m.id}]`;
            input.value = String(qty);
            hiddenFrag.appendChild(input);
        });

        drawerList.innerHTML = '';
        drawerList.appendChild(listFrag);
        hiddenQtyWrap.innerHTML = '';
        hiddenQtyWrap.appendChild(hiddenFrag);
    }

    function syncUI(triggerBounce = false) {
        let totalQty = 0;
        let subtotal = 0;

        Object.entries(cart).forEach(([id, qty]) => {
            const m = itemMap.get(String(id));
            if (!m) return;
            totalQty += qty;
            subtotal += Number(m.harga) * qty;
        });

        const service = getServiceType();
        const shipping = getShippingCost(subtotal);
        const grandTotal = subtotal + shipping;

        // Navbar badge
        if (navCartCount) {
            navCartCount.textContent = String(totalQty);
            if (triggerBounce) bounceBadge(navCartCount);
        }

        // Floating cart bottom bar
        if (floatingBar) {
            const showBar = totalQty > 0 && storeOpen;
            floatingBar.classList.toggle('translate-y-full', !showBar);
            floatingBar.classList.toggle('opacity-0', !showBar);
            floatingBar.classList.toggle('pointer-events-none', !showBar);
        }
        if (barCount) {
            barCount.textContent = String(totalQty);
            if (triggerBounce) bounceBadge(barCount);
        }
        animatePrice(barTotal, subtotal);

        // Drawer summaries
        animatePrice(subtotalEl, subtotal);
        if (shippingEl) {
            if (service === 'ambil') {
                shippingEl.textContent = 'Gratis (Ambil sendiri)';
            } else if (subtotal > 0 && freeShipMin > 0 && subtotal >= freeShipMin) {
                shippingEl.textContent = 'Gratis';
            } else {
                animatePrice(shippingEl, shipping);
            }
        }
        animatePrice(grandTotalEl, grandTotal);

        // Notices & submit button gating
        let blockReason = '';
        if (!storeOpen) {
            blockReason = storeCloseMsg;
        } else if (totalQty === 0) {
            blockReason = 'Pilih minimal 1 menu untuk melanjutkan pesanan.';
        } else if (service === 'antar' && minOrder > 0 && subtotal < minOrder) {
            blockReason = `Minimum pesanan antar ${formatRp(minOrder)} (kurang ${formatRp(minOrder - subtotal)}).`;
        } else if (service === 'antar' && freeShipMin > 0 && subtotal < freeShipMin) {
            blockReason = `Tambah ${formatRp(freeShipMin - subtotal)} lagi untuk gratis ongkir.`;
        }

        if (noticeEl) {
            noticeEl.textContent = blockReason;
            noticeEl.classList.toggle('hidden', blockReason === '');
        }

        const isHardBlocked =
            !storeOpen || totalQty === 0 || (service === 'antar' && minOrder > 0 && subtotal < minOrder);
        if (submitBtn) {
            submitBtn.disabled = isHardBlocked;
            submitBtn.classList.toggle('opacity-50', isHardBlocked);
            submitBtn.classList.toggle('cursor-not-allowed', isHardBlocked);
        }
        if (waOrderBtn) {
            waOrderBtn.disabled = isHardBlocked;
            waOrderBtn.classList.toggle('opacity-45', isHardBlocked);
            waOrderBtn.classList.toggle('cursor-not-allowed', isHardBlocked);
        }

        syncMenuControls();
        syncDrawerList();
    }

    function sendOrderViaWhatsApp() {
        const entries = Object.entries(cart);
        if (!storeOpen || entries.length === 0) {
            syncUI(false);
            return;
        }

        let subtotal = 0;
        const itemLines = [];
        entries.forEach(([id, qty]) => {
            const m = itemMap.get(String(id));
            if (!m) return;
            const lineTotal = Number(m.harga) * qty;
            subtotal += lineTotal;
            itemLines.push(`- ${m.nama} x${qty} = ${formatRp(lineTotal)}`);
        });

        if (itemLines.length === 0) return;

        const service = getServiceType();
        const isDelivery = service === 'antar';
        const shipping = getShippingCost(subtotal);
        const grandTotal = subtotal + shipping;

        const custName = (nameInput?.value || '').trim() || '-';
        const custPhone = (phoneInput?.value || '').trim() || '-';
        const custAddress = (addressInput?.value || '').trim() || (isDelivery ? '-' : 'Ambil sendiri');
        const custNotes = (notesInput?.value || '').trim();
        const zoneLabel = isDelivery && zoneSelect && zoneSelect.options.length > 0
            ? zoneSelect.options[zoneSelect.selectedIndex]?.textContent?.trim() || ''
            : '';

        const lines = [
            `Halo ${brandName}, saya mau pesan:`,
            '',
            '*Daftar Menu:*',
            ...itemLines,
            '',
            `Subtotal: ${formatRp(subtotal)}`,
            isDelivery
                ? `Ongkir${zoneLabel ? ` (${zoneLabel})` : ''}: ${shipping > 0 ? formatRp(shipping) : 'Gratis'}`
                : 'Ongkir: Gratis (Ambil sendiri)',
            `*Total: ${formatRp(grandTotal)}*`,
            '',
            '*Data Pemesan:*',
            `Nama: ${custName}`,
            `No. HP/WA: ${custPhone}`,
            `Layanan: ${isDelivery ? 'Diantar' : 'Ambil Sendiri'}`,
        ];

        if (isDelivery) {
            lines.push(`Alamat: ${custAddress}`);
        }
        if (custNotes !== '') {
            lines.push(`Catatan: ${custNotes}`);
        }

        lines.push('', 'Mohon konfirmasi pesanannya ya kak. Terima kasih!');

        const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(lines.join('\n'))}`;
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    function toggleServiceFields() {
        const isDelivery = getServiceType() === 'antar';
        if (deliveryFields) {
            deliveryFields.classList.toggle('hidden', !isDelivery);
        }
        if (addressInput) {
            addressInput.required = isDelivery;
        }
        syncUI(false);
    }

    function openDrawer() {
        if (!drawerOverlay) return;
        drawerOverlay.classList.add('is-open');
        drawerOverlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        syncUI(false);
    }

    function closeDrawer() {
        if (!drawerOverlay) return;
        drawerOverlay.classList.remove('is-open');
        drawerOverlay.setAttribute('aria-hidden', 'true');
        if (!detailModal?.classList.contains('is-open')) {
            document.body.style.overflow = '';
        }
    }

    function openMenuDetail(id) {
        if (!detailModal) return;
        const m = itemMap.get(String(id));
        if (!m) return;

        if (detailImg && detailFallback) {
            if (m.foto) {
                detailImg.src = m.foto;
                detailImg.alt = m.nama || '';
                detailImg.classList.remove('hidden');
                detailFallback.classList.add('hidden');
                detailFallback.classList.remove('flex');
            } else {
                detailImg.src = '';
                detailImg.classList.add('hidden');
                if (detailFallbackChar) {
                    detailFallbackChar.textContent = (m.nama || 'N').trim().charAt(0).toUpperCase();
                }
                detailFallback.classList.remove('hidden');
                detailFallback.classList.add('flex');
            }
        }

        if (detailStock) {
            const hasStock = m.sisa !== null && m.sisa !== undefined;
            const soldOut = hasStock && Number(m.sisa) <= 0;
            if (soldOut) {
                detailStock.textContent = 'Habis hari ini';
                detailStock.className = 'absolute bottom-3 left-3 rounded-full bg-rose-600/90 px-3 py-1 text-xs font-bold text-white backdrop-blur-sm whitespace-nowrap';
            } else if (hasStock) {
                detailStock.textContent = `Sisa ${m.sisa} porsi`;
                detailStock.className = 'absolute bottom-3 left-3 rounded-full border border-[#F59E0B]/35 bg-[#0F0A07]/85 px-3 py-1 text-xs font-bold text-[#F59E0B] backdrop-blur-sm whitespace-nowrap';
            } else {
                detailStock.textContent = '';
                detailStock.className = 'hidden';
            }
        }

        if (detailCat) detailCat.textContent = m.kategori || 'Menu Pilihan';
        if (detailTitle) detailTitle.textContent = m.nama || '';
        if (detailPrice) detailPrice.textContent = formatRp(m.harga);
        if (detailDesc) {
            detailDesc.textContent = (m.deskripsi || '').trim() || `Sajian hangat ${m.nama || brandName} siap dipesan sekarang.`;
        }

        if (detailCartControl) {
            detailCartControl.dataset.cartControl = String(m.id);
            const addBtn = detailCartControl.querySelector('[data-cart-add]');
            if (addBtn) {
                const soldOut = m.sisa !== null && m.sisa !== undefined && Number(m.sisa) <= 0;
                addBtn.textContent = soldOut ? 'Habis' : '+ Tambah ke Keranjang';
            }
            syncMenuControls();
        }

        detailModal.classList.add('is-open');
        detailModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeMenuDetail() {
        if (!detailModal) return;
        detailModal.classList.remove('is-open');
        detailModal.setAttribute('aria-hidden', 'true');
        if (!drawerOverlay?.classList.contains('is-open')) {
            document.body.style.overflow = '';
        }
    }

    // Event Delegation for + Tambah / - / + across both PILIH cards & Menu Grid
    document.addEventListener('click', (e) => {
        const addBtn = e.target.closest('[data-cart-add]');
        if (addBtn) {
            const wrap = addBtn.closest('[data-cart-control]');
            if (wrap) updateQty(wrap.dataset.cartControl, 1, true);
            return;
        }

        const incBtn = e.target.closest('[data-cart-inc]');
        if (incBtn) {
            const wrap = incBtn.closest('[data-cart-control]');
            if (wrap) updateQty(wrap.dataset.cartControl, 1, true);
            return;
        }

        const decBtn = e.target.closest('[data-cart-dec]');
        if (decBtn) {
            const wrap = decBtn.closest('[data-cart-control]');
            if (wrap) updateQty(wrap.dataset.cartControl, -1, false);
            return;
        }

        const detailTrigger = e.target.closest('[data-open-menu-detail]');
        if (detailTrigger) {
            openMenuDetail(detailTrigger.dataset.openMenuDetail);
            return;
        }

        if (e.target.closest('[data-close-menu-detail]')) {
            closeMenuDetail();
            return;
        }

        if (e.target.closest('[data-open-cart]')) {
            closeMenuDetail();
            openDrawer();
            return;
        }

        if (e.target.closest('[data-close-cart]')) {
            closeDrawer();
            return;
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (drawerOverlay?.classList.contains('is-open')) {
                closeDrawer();
            }
            if (detailModal?.classList.contains('is-open')) {
                closeMenuDetail();
            }
        }
    });

    // Category Chips Filtering
    const catChips = document.querySelectorAll('[data-cat-chip]');
    const menuCards = document.querySelectorAll('[data-menu-card]');
    catChips.forEach((chip) => {
        chip.addEventListener('click', () => {
            const selected = chip.dataset.catChip;
            catChips.forEach((c) => {
                const active = c === chip;
                c.setAttribute('aria-pressed', active ? 'true' : 'false');
                c.classList.toggle('nc-btn-gradient', active);
                c.classList.toggle('border-transparent', active);
                c.classList.toggle('bg-[#17100B]', !active);
                c.classList.toggle('text-white/70', !active);
                c.classList.toggle('border-white/10', !active);
            });

            menuCards.forEach((card) => {
                const cat = card.dataset.category;
                const match = selected === 'semua' || cat === selected;
                card.classList.toggle('hidden', !match);
            });
        });
    });

    // Service type radios & zone select
    document.querySelectorAll('input[name="jenis_layanan"]').forEach((radio) => {
        radio.addEventListener('change', toggleServiceFields);
    });
    if (zoneSelect) {
        zoneSelect.addEventListener('change', () => syncUI(false));
    }
    if (waOrderBtn) {
        waOrderBtn.addEventListener('click', sendOrderViaWhatsApp);
    }

    // Form submit guard
    if (orderForm) {
        orderForm.addEventListener('submit', (e) => {
            if (!storeOpen || Object.keys(cart).length === 0) {
                e.preventDefault();
                syncUI(false);
                return;
            }
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Mengirim pesanan...';
            }
        });
    }

    // Init
    loadCart();
    toggleServiceFields();
    if (hasServerErrors) {
        openDrawer();
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKatalogCart);
} else {
    initKatalogCart();
}
