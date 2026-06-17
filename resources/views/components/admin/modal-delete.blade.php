{{--
    Modal konfirmasi soft-delete (pindah ke trash).

    Usage:
        <x-admin.modal-delete />

    Trigger dari JS:
        confirmDelete(url, name)
        confirmDelete(url, name, { title, subtitle, confirmText })  ← opsional override
--}}

@once
@push('modals')
<div id="delete-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-gray-900/50">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-theme-xl mx-4">
        <div class="flex items-center gap-3 mb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-error-50">
                <i class="fa-solid fa-triangle-exclamation text-lg text-error-500"></i>
            </span>
            <div>
                <h3 id="delete-modal-title" class="text-base font-semibold text-gray-800">Hapus Data</h3>
                <p id="delete-modal-subtitle" class="text-sm text-gray-500">Data akan dipindahkan ke trash.</p>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-5">
            Yakin ingin menghapus <strong id="delete-modal-name" class="text-gray-800"></strong>?
        </p>
        <div class="flex gap-3">
            <button type="button" onclick="closeModal('delete-modal')"
                    class="flex-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <form id="delete-modal-form" method="POST" class="flex-1">
                @csrf @method('DELETE')
                <button id="delete-modal-btn" type="submit"
                        class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90 transition-opacity"
                        style="background: #E63946;">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endpush
@endonce

@once
@push('scripts')
<script>
/**
 * confirmDelete(url, name, options?)
 *
 * @param {string} url          - Form action URL
 * @param {string} name         - Nama item yang akan dihapus
 * @param {object} [options]    - Override opsional: { title, subtitle, confirmText }
 */
function confirmDelete(url, name, options = {}) {
    document.getElementById('delete-modal-form').action = url;
    document.getElementById('delete-modal-name').textContent = name;
    document.getElementById('delete-modal-title').textContent   = options.title       ?? 'Hapus Data';
    document.getElementById('delete-modal-subtitle').textContent = options.subtitle   ?? 'Data akan dipindahkan ke trash.';
    document.getElementById('delete-modal-btn').textContent     = options.confirmText ?? 'Hapus';
    openModal('delete-modal');
}

document.getElementById('delete-modal').addEventListener('click', function (e) {
    if (e.target === this) closeModal('delete-modal');
});
</script>
@endpush
@endonce
