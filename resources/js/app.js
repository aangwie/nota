import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

const root = document.documentElement;

function applyTheme(theme) {
    root.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-label', theme === 'dark' ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        button.setAttribute('title', theme === 'dark' ? 'Mode terang' : 'Mode gelap');
    });
}

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        applyTheme(root.classList.contains('dark') ? 'light' : 'dark');
    });
});

applyTheme(root.classList.contains('dark') ? 'dark' : 'light');

const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebar-overlay');

function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('-translate-x-full');
    sidebarOverlay?.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('-translate-x-full');
    sidebarOverlay?.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

document.querySelectorAll('[data-sidebar-open]').forEach((button) => {
    button.addEventListener('click', openSidebar);
});

document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
    button.addEventListener('click', closeSidebar);
});

sidebarOverlay?.addEventListener('click', closeSidebar);

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        input.focus({ preventScroll: true });

        button.querySelector('[data-eye-open]')?.classList.toggle('hidden', show);
        button.querySelector('[data-eye-off]')?.classList.toggle('hidden', !show);
    });
});

document.querySelectorAll('[data-sidebar-link]').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.innerWidth < 1024) {
            closeSidebar();
        }
    });
});

document.querySelectorAll('[data-row-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.rowToggle)?.classList.toggle('hidden');
    });
});

document.querySelectorAll('[data-row-cancel]').forEach((button) => {
    button.addEventListener('click', () => {
        document.getElementById(button.dataset.rowCancel)?.classList.add('hidden');
    });
});

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

document.querySelectorAll('[data-datatable]').forEach((root) => {
    const body = root.querySelector('[data-dt-body]');
    if (!body) return;

    const allRows = Array.from(body.querySelectorAll('tr[data-dt-row]'));
    const editRows = Array.from(body.querySelectorAll('tr[data-dt-edit]'));
    const searchInput = root.querySelector('[data-dt-search]');
    const perPageSelect = root.querySelector('[data-dt-per-page]');
    const info = root.querySelector('[data-dt-info]');
    const pagination = root.querySelector('[data-dt-pagination]');
    const emptyState = root.querySelector('[data-dt-empty]');
    const tableWrap = root.querySelector('[data-dt-table]');

    let perPage = parseInt(perPageSelect?.value || root.dataset.perPage || '10', 10);
    let page = 1;
    let sortCol = null;
    let sortType = 'text';
    let sortDir = 'asc';
    let filtered = allRows.slice();

    const cellValue = (row, col, type) => {
        const cell = row.children[col];
        if (!cell) return '';

        const raw = cell.dataset.sortValue ?? cell.textContent.trim();

        if (type === 'number') {
            return parseFloat(raw.replace(/[^\d.-]/g, '')) || 0;
        }

        if (type === 'date') {
            return parseFloat(raw) || 0;
        }

        return raw.toLowerCase();
    };

    const render = () => {
        const total = filtered.length;
        const pages = Math.max(1, Math.ceil(total / perPage));

        if (page > pages) page = pages;
        if (page < 1) page = 1;

        const start = (page - 1) * perPage;
        const visible = filtered.slice(start, start + perPage);

        allRows.forEach((row) => row.classList.add('hidden'));
        editRows.forEach((row) => row.classList.add('hidden'));
        visible.forEach((row) => row.classList.remove('hidden'));

        emptyState?.classList.toggle('hidden', total !== 0);
        tableWrap?.classList.toggle('hidden', total === 0);

        if (info) {
            info.textContent = total === 0
                ? 'Tidak ada data'
                : `Menampilkan ${start + 1}–${Math.min(start + perPage, total)} dari ${total} data`;
        }

        if (pagination) {
            pagination.innerHTML = '';

            const makeButton = (label, targetPage, disabled, active = false) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = label;
                button.disabled = disabled;
                button.className = 'inline-flex h-8 min-w-8 items-center justify-center rounded-lg px-2.5 text-sm font-semibold transition '
                    + (active
                        ? 'bg-brand-600 text-white'
                        : 'text-neutral-600 hover:bg-neutral-100 dark:text-neutral-300 dark:hover:bg-neutral-800')
                    + (disabled ? ' cursor-not-allowed opacity-40' : '');
                button.addEventListener('click', () => {
                    if (disabled) return;
                    page = targetPage;
                    render();
                });

                return button;
            };

            pagination.appendChild(makeButton('‹', page - 1, page === 1));

            for (let p = 1; p <= pages; p++) {
                if (pages > 7 && p !== 1 && p !== pages && Math.abs(p - page) > 1) {
                    if (p === 2 || p === pages - 1) {
                        const ellipsis = document.createElement('span');
                        ellipsis.textContent = '…';
                        ellipsis.className = 'px-1 text-neutral-400';
                        pagination.appendChild(ellipsis);
                    }
                    continue;
                }

                pagination.appendChild(makeButton(String(p), p, false, p === page));
            }

            pagination.appendChild(makeButton('›', page + 1, page === pages));
        }
    };

    const apply = () => {
        const query = (searchInput?.value || '').toLowerCase().trim();

        filtered = allRows.filter((row) => !query || row.textContent.toLowerCase().includes(query));

        if (sortCol !== null) {
            filtered.sort((a, b) => {
                const left = cellValue(a, sortCol, sortType);
                const right = cellValue(b, sortCol, sortType);
                let result = 0;

                if (left < right) result = -1;
                else if (left > right) result = 1;

                return sortDir === 'asc' ? result : -result;
            });
        }

        render();
    };

    searchInput?.addEventListener('input', () => {
        page = 1;
        apply();
    });

    perPageSelect?.addEventListener('change', () => {
        perPage = parseInt(perPageSelect.value, 10) || 10;
        page = 1;
        render();
    });

    root.querySelectorAll('[data-dt-sort]').forEach((button) => {
        button.addEventListener('click', () => {
            const col = parseInt(button.dataset.col, 10);
            const type = button.dataset.type || 'text';

            if (sortCol === col) {
                sortDir = sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                sortCol = col;
                sortType = type;
                sortDir = 'asc';
            }

            root.querySelectorAll('[data-dt-sort]').forEach((other) => {
                other.classList.remove('text-brand-600', 'dark:text-brand-400');
                other.querySelector('[data-dt-sort-icon]')?.classList.remove('rotate-180');
            });

            button.classList.add('text-brand-600', 'dark:text-brand-400');

            if (sortDir === 'desc') {
                button.querySelector('[data-dt-sort-icon]')?.classList.add('rotate-180');
            }

            apply();
        });
    });

    apply();
});

const printModels = [
    { value: '1', label: 'Model 1', name: 'Klasik', description: 'Kartu nota bersih dan rapi' },
    { value: '2', label: 'Model 2', name: 'Struk', description: 'Tampilan struk kasir monospace' },
    { value: '3', label: 'Model 3', name: 'Modern', description: 'Header tebal dengan ringkasan kontras' },
];

const printModelOption = (model, checked) => `
    <div class="print-model-choice">
        <input type="radio" id="print-model-${model.value}" name="print-model" value="${model.value}" class="peer sr-only" ${checked ? 'checked' : ''}>
        <label for="print-model-${model.value}"
            class="flex cursor-pointer items-center gap-3 rounded-xl border-2 border-neutral-200 bg-white p-3 transition hover:border-brand-300 peer-checked:border-brand-500 peer-checked:bg-brand-50 dark:border-neutral-700 dark:bg-neutral-800 dark:peer-checked:border-brand-400 dark:peer-checked:bg-brand-950/40">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-brand-500 to-accent-600 text-sm font-extrabold text-white">
                ${model.value}
            </span>
            <span class="min-w-0 flex-1 text-left">
                <span class="block text-sm font-bold text-neutral-900 dark:text-neutral-100">${model.label} &mdash; ${model.name}</span>
                <span class="block text-xs text-neutral-500 dark:text-neutral-400">${model.description}</span>
            </span>
            <span class="print-model-dot h-5 w-5 shrink-0 rounded-full border-2 border-neutral-300 bg-white transition dark:border-neutral-600 dark:bg-neutral-800"></span>
        </label>
    </div>
`;

document.querySelectorAll('[data-print-select]').forEach((link) => {
    link.addEventListener('click', async (event) => {
        event.preventDefault();

        const isDark = root.classList.contains('dark');
        const { value } = await Swal.fire({
            title: 'Pilih Model Nota',
            icon: 'question',
            html: `
                <p class="mb-3 text-sm text-neutral-500 dark:text-neutral-400">${link.dataset.printTitle}</p>
                <div class="space-y-2">
                    ${printModels.map((model, index) => printModelOption(model, index === 0)).join('')}
                </div>
            `,
            width: '28rem',
            showCancelButton: true,
            confirmButtonText: 'Buka Cetak',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ea580c',
            cancelButtonColor: isDark ? '#404040' : '#737373',
            background: isDark ? '#171717' : '#ffffff',
            color: isDark ? '#f5f5f5' : '#171717',
            focusConfirm: false,
            customClass: {
                popup: 'rounded-2xl',
                title: 'text-lg font-bold',
                htmlContainer: 'text-left',
            },
            preConfirm: () => {
                const selected = Swal.getHtmlContainer()?.querySelector('input[name="print-model"]:checked');

                if (!selected) {
                    Swal.showValidationMessage('Pilih salah satu model nota.');
                    return false;
                }

                return selected.value;
            },
        });

        if (value) {
            const url = new URL(link.dataset.printUrl, window.location.origin);
            url.searchParams.set('model', value);
            window.open(url.toString(), '_blank', 'noopener');
        }
    });
});
