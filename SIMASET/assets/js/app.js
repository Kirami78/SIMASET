/**
 * SIMASET - Frontend JavaScript (SweetAlert2, Filter Pencarian & View Switcher)
 * Memenuhi FR-C.1, FR-C.2, NFR-I.4, NFR-I.8, dan Skenario 8.D.1..8.D.3
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Notifikasi Flash SweetAlert2 dari PHP Session
    if (window.SIMASET_FLASH && typeof Swal !== 'undefined') {
        Swal.fire({
            icon: window.SIMASET_FLASH.icon || 'info',
            title: window.SIMASET_FLASH.title || 'Informasi',
            text: window.SIMASET_FLASH.text || '',
            confirmButtonText: 'OK',
            confirmButtonColor: '#0f766e',
            background: '#ffffff',
            color: '#182321'
        });
    }

    // 2. Notifikasi Error Validasi Formulir (SweetAlert2)
    if (window.SIMASET_FORM_ERROR && typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
            html: window.SIMASET_FORM_ERROR,
            confirmButtonText: 'Perbaiki',
            confirmButtonColor: '#b91c1c',
            background: '#ffffff',
            color: '#182321'
        });
    }

    // 3. Konfirmasi Hapus SweetAlert2 (FR-C.2, Skenario 8.D.1 - 8.D.3)
    document.querySelectorAll('.btn-delete').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();

            const deleteUrl = button.getAttribute('data-url');
            const itemName  = button.getAttribute('data-name') || 'data ini';
            const entity    = button.getAttribute('data-entity') || 'Data';

            if (!deleteUrl) {
                return;
            }

            Swal.fire({
                title: `Hapus ${entity}?`,
                html: `Anda akan menghapus <strong>${escapeHtml(itemName)}</strong> secara permanen.<br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b91c1c',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                focusCancel: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });

    // 4. Filter pencarian instan per tabel
    document.querySelectorAll('[data-table-search]').forEach((input) => {
        const targetId = input.getAttribute('data-table-search');
        const tbody = document.getElementById(targetId);
        if (!tbody) {
            return;
        }

        input.addEventListener('input', () => {
            const keyword = input.value.trim().toLowerCase();
            const rows = tbody.querySelectorAll('tr[data-searchable="true"]');
            let visibleCount = 0;

            rows.forEach((row) => {
                const match = row.textContent.toLowerCase().includes(keyword);
                row.style.display = match ? '' : 'none';
                if (match) {
                    visibleCount++;
                }
            });

            const emptySearchRow = tbody.querySelector('tr.no-search-results');
            if (emptySearchRow) {
                emptySearchRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
            }
        });
    });

    // 5. Switcher tampilan entitas di Dashboard (Semua / Pengguna / Produk)
    const switchButtons = document.querySelectorAll('[data-view-filter]');
    const panelPengguna = document.getElementById('panel-pengguna');
    const panelProduk   = document.getElementById('panel-produk');

    if (switchButtons.length > 0 && panelPengguna && panelProduk) {
        switchButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-view-filter');
                switchButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');

                if (mode === 'pengguna') {
                    panelPengguna.classList.remove('d-none');
                    panelProduk.classList.add('d-none');
                } else if (mode === 'produk') {
                    panelPengguna.classList.add('d-none');
                    panelProduk.classList.remove('d-none');
                } else {
                    panelPengguna.classList.remove('d-none');
                    panelProduk.classList.remove('d-none');
                }
            });
        });
    }
});

/**
 * Escape HTML untuk keamanan teks pada modal SweetAlert2.
 */
function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}
