// Pratinjau foto sebelum diunggah. Dipakai form buat listing dan form tambah foto.
document.addEventListener('change', function (event) {
    const input = event.target.closest('[data-photo-input]');
    if (!input) {
        return;
    }

    const selector = input.getAttribute('data-photo-preview');
    const preview = selector ? document.querySelector(selector) : null;
    if (!preview) {
        return;
    }

    const previousUrl = preview.getAttribute('src');
    if (previousUrl) {
        URL.revokeObjectURL(previousUrl);
    }

    const file = input.files?.[0];
    if (!file || !file.type.startsWith('image/')) {
        preview.hidden = true;
        preview.removeAttribute('src');
        return;
    }

    preview.src = URL.createObjectURL(file);
    preview.hidden = false;
});

// Pemilihan rentang tanggal dari kalender detail barang.
document.addEventListener('DOMContentLoaded', function () {
    const grid = document.querySelector('[data-calendar]');
    if (!grid) {
        return;
    }

    const start = document.querySelector('[data-date-start]');
    const end = document.querySelector('[data-date-end]');
    const summary = document.querySelector('[data-date-summary]');
    const buttons = Array.from(grid.querySelectorAll('button[data-date]'));

    const format = function (iso) {
        if (!iso) {
            return '';
        }
        const parts = iso.split('-');
        return parts[2] + '/' + parts[1] + '/' + parts[0];
    };

    const paint = function () {
        const from = start ? start.value : '';
        const to = end ? end.value : '';

        buttons.forEach(function (button) {
            const date = button.getAttribute('data-date');
            const selected = date === from || date === to;
            const inRange = from && to && date > from && date < to;
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
            button.classList.toggle('is-in-range', Boolean(inRange));
        });

        if (summary) {
            if (from && to) {
                summary.textContent = 'Rentang dipilih: ' + format(from) + ' sampai ' + format(to) + '.';
            } else if (from) {
                summary.textContent = 'Tanggal mulai: ' + format(from) + '. Pilih tanggal selesai.';
            } else {
                summary.textContent = 'Belum ada tanggal dipilih.';
            }
        }
    };

    grid.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-date]');
        if (!button || button.disabled) {
            return;
        }

        const date = button.getAttribute('data-date');
        const from = start ? start.value : '';
        const to = end ? end.value : '';

        if (!from || (from && to)) {
            start.value = date;
            end.value = '';
        } else if (date < from) {
            start.value = date;
            end.value = '';
        } else {
            end.value = date;
        }

        paint();
    });

    if (start) {
        start.addEventListener('change', function () {
            if (start.value && end && end.value && end.value < start.value) {
                end.value = '';
            }
            paint();
        });
    }

    if (end) {
        end.addEventListener('change', function () {
            if (start && start.value && end.value && end.value < start.value) {
                end.value = start.value;
            }
            paint();
        });
    }

    paint();
});

// Pencarian, saring kategori, dan urutan katalog di sisi klien.
document.addEventListener('DOMContentLoaded', function () {
    const grid = document.querySelector('[data-catalog-grid]');
    if (!grid) {
        return;
    }

    const cards = Array.from(grid.children);
    const original = cards.slice();
    const search = document.querySelector('[data-catalog-search]');
    const sort = document.querySelector('[data-catalog-sort]');
    const filters = Array.from(document.querySelectorAll('[data-category-filter]'));
    const count = document.querySelector('[data-catalog-count]');
    const empty = document.querySelector('[data-catalog-empty]');
    let category = 'all';

    const apply = function () {
        const query = (search ? search.value : '').toLowerCase().trim();
        let visible = 0;

        cards.forEach(function (card) {
            const title = card.getAttribute('data-title') || '';
            const cardCategory = card.getAttribute('data-category') || '';
            const location = card.getAttribute('data-location') || '';
            const matchesQuery = !query || title.includes(query) || cardCategory.includes(query) || location.includes(query);
            const matchesCategory = category === 'all' || cardCategory === category;
            const show = matchesQuery && matchesCategory;

            card.hidden = !show;
            if (show) {
                visible += 1;
            }
        });

        if (count) {
            count.textContent = visible + ' barang';
        }

        if (empty) {
            empty.hidden = visible !== 0;
        }
    };

    if (search) {
        search.addEventListener('input', apply);
    }

    filters.forEach(function (button) {
        button.addEventListener('click', function () {
            category = button.getAttribute('data-category-filter');
            filters.forEach(function (other) {
                const current = other === button;
                other.classList.toggle('is-current', current);
                other.setAttribute('aria-pressed', current ? 'true' : 'false');
            });
            apply();
        });
    });

    if (sort) {
        sort.addEventListener('change', function () {
            const value = sort.value;
            const sorted = value === 'default' ? original.slice() : cards.slice().sort(function (a, b) {
                if (value === 'price-asc') {
                    return Number(a.getAttribute('data-price')) - Number(b.getAttribute('data-price'));
                }
                if (value === 'price-desc') {
                    return Number(b.getAttribute('data-price')) - Number(a.getAttribute('data-price'));
                }
                return (a.getAttribute('data-title') || '').localeCompare(b.getAttribute('data-title') || '');
            });

            sorted.forEach(function (card) {
                grid.appendChild(card);
            });
            apply();
        });
    }

    apply();
});

// Ganti foto utama dari thumbnail detail barang.
document.addEventListener('DOMContentLoaded', function () {
    const hero = document.querySelector('#gallery-hero');
    if (!hero) {
        return;
    }

    document.querySelectorAll('[data-gallery-src]').forEach(function (button) {
        button.addEventListener('click', function () {
            hero.src = button.getAttribute('data-gallery-src');
            hero.alt = button.getAttribute('data-gallery-alt') || hero.alt;

            document.querySelectorAll('[data-gallery-src]').forEach(function (other) {
                const current = other === button;
                other.classList.toggle('is-current', current);
                other.setAttribute('aria-pressed', current ? 'true' : 'false');
            });
        });
    });
});

// State loading saat form dikirim: cegah klik ganda dan tampilkan spinner.
document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) {
        return;
    }

    const button = event.submitter || form.querySelector('button[type="submit"]');
    if (!button || button.classList.contains('is-loading')) {
        return;
    }

    button.classList.add('is-loading');
    button.setAttribute('aria-busy', 'true');
    button.disabled = true;
});

// Menu navigasi mobile.
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-nav]');
    if (!toggle || !nav) {
        return;
    }

    const close = function () {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', function () {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) {
            const first = nav.querySelector('a, button');
            if (first) {
                first.focus();
            }
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            close();
            toggle.focus();
        }
    });

    document.addEventListener('click', function (event) {
        if (!nav.classList.contains('is-open')) {
            return;
        }
        if (!nav.contains(event.target) && !toggle.contains(event.target)) {
            close();
        }
    });
});
