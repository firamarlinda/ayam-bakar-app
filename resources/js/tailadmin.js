// TailAdmin — Alpine.js + Simple Datatables bootstrap
import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';
import { DataTable, exportCSV, exportJSON } from 'simple-datatables';

Alpine.plugin(persist);
window.Alpine = Alpine;
Alpine.start();

// ─── Simple Datatables ───────────────────────────────────────────────────────
window.DataTable   = DataTable;
window.exportCSV   = exportCSV;
window.exportJSON  = exportJSON;

/**
 * Inisialisasi semua tabel yang punya attribute [data-datatable].
 */
function initDatatables() {
    document.querySelectorAll('[data-datatable]').forEach((el) => {
        if (el.closest('.datatable-wrapper')) return;

        let extraOptions = {};
        try {
            const raw = el.getAttribute('data-datatable-options');
            if (raw) extraOptions = JSON.parse(raw);
        } catch (_) {}

        new DataTable(el, {
            searchable: true,
            paging: true,
            perPage: 10,
            perPageSelect: [5, 10, 25, 50],
            sortable: true,
            ...extraOptions,
            labels: {
                placeholder: 'Cari...',
                perPage:     '{select} baris per halaman',
                noRows:      'Tidak ada data ditemukan',
                info:        'Menampilkan {start}–{end} dari {rows} data',
                loading:     'Memuat...',
            },
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDatatables);
} else {
    initDatatables();
}

window.initDatatables = initDatatables;
