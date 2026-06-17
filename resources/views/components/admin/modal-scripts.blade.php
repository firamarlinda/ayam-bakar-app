{{--
    Helper JS global untuk buka/tutup modal.
    Harus di-include SEKALI per halaman — gunakan @once otomatis via komponen ini.

    Usage (cukup include salah satu modal, sudah otomatis include ini):
        Atau include manual: <x-admin.modal-scripts />

    Fungsi yang tersedia:
        openModal(id)   - Tampilkan modal berdasarkan ID
        closeModal(id)  - Sembunyikan modal berdasarkan ID
--}}

@once
@push('scripts')
<script>
function openModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.remove('hidden');
    el.style.display = 'flex';
    el.style.alignItems = 'center';
    el.style.justifyContent = 'center';
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.display = 'none';
    el.classList.add('hidden');
}
</script>
@endpush
@endonce
