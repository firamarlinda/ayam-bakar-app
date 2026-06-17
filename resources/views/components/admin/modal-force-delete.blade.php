{{--
    Modal konfirmasi force-delete (hapus permanen, tidak bisa dipulihkan).

    Usage:
        <x-admin.modal-force-delete />

    Trigger dari JS:
        confirmForceDelete(url, name)
        confirmForceDelete(url, name, { title, confirmText })  ← opsional override
--}}

@once
@push('modals')
<div id="force-delete-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-gray-900/50">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-theme-xl mx-4">
        <div class="flex items-center gap-3 mb-4">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-error-50">
                <i class="fa-solid fa-trash text-lg text-error-500"></i>
            </span>
            <div>
                <h3 id="force-delete-modal-title" class="text-base font-semibold text-gray-800">Hapus Permanen</h3>
                <p class="text-sm text-error-600 font-medium">Tidak dapat dipulihkan kembali!</p>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-5">
            Yakin ingin menghapus permanen <strong id="force-delete-modal-name" class="text-gray-800"></strong>?
            Data akan hilang selamanya.
        </p>
        <div class="flex gap-3">
            <button type="button" onclick="closeModal('force-delete-modal')"
                    class="flex-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <form id="force-delete-modal-form" method="POST" class="flex-1">
                @csrf @method('DELETE')
                <button id="force-delete-modal-btn" type="submit"
                        class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90 transition-opacity"
                        style="background: #E63946;">
                    Hapus Permanen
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
 * confirmForceDelete(url, name, options?)
 *
 * @param {string} url          - Form action URL
 * @param {string} name         - Nama item yang akan dihapus permanen
 * @param {object} [options]    - Override opsional: { title, confirmText }
 */
function confirmForceDelete(url, name, options = {}) {
    document.getElementById('force-delete-modal-form').action = url;
    document.getElementById('force-delete-modal-name').textContent = name;
    document.getElementById('force-delete-modal-title').textContent = options.title       ?? 'Hapus Permanen';
    document.getElementById('force-delete-modal-btn').textContent   = options.confirmText ?? 'Hapus Permanen';
    openModal('force-delete-modal');
}

document.getElementById('force-delete-modal').addEventListener('click', function (e) {
    if (e.target === this) closeModal('force-delete-modal');
});
</script>
@endpush
@endonce
