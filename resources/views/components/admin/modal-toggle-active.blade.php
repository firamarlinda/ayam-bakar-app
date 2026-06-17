{{--
    Modal konfirmasi toggle status aktif/nonaktif user.

    Usage:
        <x-admin.modal-toggle-active />

    Trigger dari JS:
        confirmToggleActive(url, name, isActive)

    @param {string}  url      - Form action (route toggle-active)
    @param {string}  name     - Nama user
    @param {boolean} isActive - true = sedang aktif (akan dinonaktifkan), false = sedang nonaktif (akan diaktifkan)
--}}

@once
@push('modals')
<div id="toggle-active-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-gray-900/50">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-theme-xl mx-4">
        <div class="flex items-center gap-3 mb-4">
            <span id="toggle-active-modal-icon" class="flex h-10 w-10 items-center justify-center rounded-full"></span>
            <div>
                <h3 id="toggle-active-modal-title" class="text-base font-semibold text-gray-800"></h3>
                <p id="toggle-active-modal-subtitle" class="text-sm font-medium"></p>
            </div>
        </div>
        <p class="text-sm text-gray-600 mb-5">
            Yakin ingin <span id="toggle-active-modal-action" class="font-semibold"></span>
            akun <strong id="toggle-active-modal-name" class="text-gray-800"></strong>?
        </p>
        <div class="flex gap-3">
            <button type="button" onclick="closeModal('toggle-active-modal')"
                    class="flex-1 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Batal
            </button>
            <form id="toggle-active-modal-form" method="POST" class="flex-1">
                @csrf @method('PATCH')
                <button id="toggle-active-modal-btn" type="submit"
                        class="w-full rounded-xl px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90 transition-opacity">
                    Konfirmasi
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
 * confirmToggleActive(url, name, isActive)
 *
 * @param {string}  url      - Form action URL
 * @param {string}  name     - Nama user
 * @param {boolean} isActive - Status aktif saat ini (true = akan dinonaktifkan)
 */
function confirmToggleActive(url, name, isActive) {
    document.getElementById('toggle-active-modal-form').action = url;
    document.getElementById('toggle-active-modal-name').textContent = name;

    const icon     = document.getElementById('toggle-active-modal-icon');
    const title    = document.getElementById('toggle-active-modal-title');
    const subtitle = document.getElementById('toggle-active-modal-subtitle');
    const action   = document.getElementById('toggle-active-modal-action');
    const btn      = document.getElementById('toggle-active-modal-btn');

    if (isActive) {
        icon.className       = 'flex h-10 w-10 items-center justify-center rounded-full bg-yellow-50';
        icon.innerHTML       = '<i class="fa-solid fa-ban text-lg text-yellow-500"></i>';
        title.textContent    = 'Nonaktifkan User';
        subtitle.textContent = 'User tidak akan bisa login setelah dinonaktifkan.';
        subtitle.className   = 'text-sm text-yellow-600 font-medium';
        action.textContent   = 'menonaktifkan';
        action.className     = 'font-semibold text-yellow-600';
        btn.style.background = '#ca8a04';
    } else {
        icon.className       = 'flex h-10 w-10 items-center justify-center rounded-full bg-blue-50';
        icon.innerHTML       = '<i class="fa-solid fa-circle-check text-lg text-blue-500"></i>';
        title.textContent    = 'Aktifkan User';
        subtitle.textContent = 'User akan bisa login kembali setelah diaktifkan.';
        subtitle.className   = 'text-sm text-blue-600 font-medium';
        action.textContent   = 'mengaktifkan';
        action.className     = 'font-semibold text-blue-600';
        btn.style.background = '#2563eb';
    }

    openModal('toggle-active-modal');
}

document.getElementById('toggle-active-modal').addEventListener('click', function (e) {
    if (e.target === this) closeModal('toggle-active-modal');
});
</script>
@endpush
@endonce
