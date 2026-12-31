import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    // Header berubah solid saat halaman di-scroll
    const header = document.querySelector('[data-header]');
    const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menu mobile
    const menuBtn = document.querySelector('[data-menu-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    menuBtn?.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        menuBtn.setAttribute('aria-expanded', String(open));
    });
    menu?.querySelectorAll('a').forEach((link) =>
        link.addEventListener('click', () => {
            menu.classList.add('hidden');
            menuBtn.setAttribute('aria-expanded', 'false');
        }),
    );

    // Animasi muncul saat elemen terlihat
    const observer = new IntersectionObserver(
        (entries) => entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        }),
        { threshold: 0.12 },
    );
    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

    // Tab harga mobil / motor
    const tabs = document.querySelectorAll('[data-price-tab]');
    tabs.forEach((tab) =>
        tab.addEventListener('click', () => {
            const target = tab.dataset.priceTab;
            tabs.forEach((t) => t.setAttribute('aria-selected', String(t === tab)));
            document.querySelectorAll('[data-price-panel]').forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.pricePanel !== target);
                panel.querySelectorAll('.reveal').forEach((el) => el.classList.add('is-visible'));
            });
        }),
    );

    // Pilihan paket di form mengikuti jenis kendaraan
    const vehicleSelect = document.querySelector('#vehicle_type');
    const packageSelect = document.querySelector('#package');
    const packageOptions = JSON.parse(packageSelect?.dataset.packages ?? '{}');
    const renderPackages = (vehicle, selected) => {
        if (!packageSelect) return;
        packageSelect.replaceChildren(
            ...(packageOptions[vehicle] ?? []).map(({ value, label }) => new Option(label, value, false, value === selected)),
        );
    };
    vehicleSelect?.addEventListener('change', () => renderPackages(vehicleSelect.value));

    // Tombol "Pilih Paket" mengisi form booking otomatis
    document.querySelectorAll('[data-choose-package]').forEach((btn) =>
        btn.addEventListener('click', () => {
            if (vehicleSelect) vehicleSelect.value = btn.dataset.vehicle;
            renderPackages(btn.dataset.vehicle, btn.dataset.choosePackage);
        }),
    );
});

// Setelah booking tersimpan, buka WhatsApp otomatis dengan detail booking
document.addEventListener('DOMContentLoaded', () => {
    const waLink = document.querySelector('[data-wa-redirect]');
    if (waLink) setTimeout(() => (window.location.href = waLink.href), 1500);
});

// Efek cahaya yang mengikuti kursor pada kartu
document.addEventListener('pointermove', (event) => {
    const card = event.target.closest?.('.spotlight');
    if (!card) return;
    const rect = card.getBoundingClientRect();
    card.style.setProperty('--x', `${event.clientX - rect.left}px`);
    card.style.setProperty('--y', `${event.clientY - rect.top}px`);
});
