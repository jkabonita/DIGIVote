<x-app-layout>
    <div class="py-4">
        <div class="container">
            @if (!($hideHeader ?? false))
                <div class="digivo-admin-header mb-3">
                    @if (!empty($breadcrumbs ?? null))
                        <div class="digivo-admin-breadcrumbs">
                            {{ $breadcrumbs }}
                        </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h1 class="h4 mb-0">{{ $title ?? 'Admin' }}</h1>
                            @if (!empty($subtitle ?? null))
                                <div class="text-muted small mt-1">{{ $subtitle }}</div>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            {{ $actions ?? '' }}
                        </div>
                    </div>

                    @if (!empty($toolbar ?? null))
                        <div class="digivo-admin-toolbar mt-3">
                            {{ $toolbar }}
                        </div>
                    @endif
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-semibold mb-1">Please fix the following:</div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>

    <div class="modal fade" id="adminSecureActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content digivo-admin-modal">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminSecureActionTitle">Confirm admin action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3" id="adminSecureActionMessage">
                        Enter your admin password or killcode to continue.
                    </p>
                    <input
                        type="password"
                        class="form-control"
                        id="adminSecureActionInput"
                        placeholder="Admin password or killcode"
                        autocomplete="current-password"
                    >
                    <div class="form-text">Your input is hidden while typing.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="adminSecureActionConfirm">Continue</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('adminSecureActionModal');
        if (!modalEl || typeof bootstrap === 'undefined') {
            return;
        }

        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        var titleEl = document.getElementById('adminSecureActionTitle');
        var messageEl = document.getElementById('adminSecureActionMessage');
        var inputEl = document.getElementById('adminSecureActionInput');
        var confirmEl = document.getElementById('adminSecureActionConfirm');
        var activeForm = null;

        document.querySelectorAll('form[data-secure-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (form.dataset.secureConfirmed === '1') {
                    form.dataset.secureConfirmed = '0';
                    return;
                }

                event.preventDefault();
                activeForm = form;
                if (titleEl) {
                    titleEl.textContent = form.getAttribute('data-secure-title') || 'Confirm admin action';
                }
                if (messageEl) {
                    messageEl.textContent = form.getAttribute('data-secure-message') || 'Enter your admin password or killcode to continue.';
                }
                if (inputEl) {
                    inputEl.value = '';
                }
                modal.show();
                setTimeout(function () {
                    inputEl && inputEl.focus();
                }, 150);
            });
        });

        confirmEl && confirmEl.addEventListener('click', function () {
            if (!activeForm || !inputEl) {
                return;
            }

            var value = (inputEl.value || '').trim();
            if (!value) {
                inputEl.focus();
                return;
            }

            var targetName = activeForm.getAttribute('data-secure-target') || 'killcode';
            var hiddenInput = activeForm.querySelector('input[name="' + targetName + '"]');
            if (!hiddenInput) {
                hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = targetName;
                activeForm.appendChild(hiddenInput);
            }
            hiddenInput.value = value;
            activeForm.dataset.secureConfirmed = '1';
            modal.hide();
            activeForm.submit();
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            if (inputEl) {
                inputEl.value = '';
            }
        });

        // Lightweight admin table filtering (client-side)
        document.querySelectorAll('[data-table-filter]').forEach(function (input) {
            input.addEventListener('input', function () {
                var targetSelector = input.getAttribute('data-table-filter');
                if (!targetSelector) return;
                var root = document.querySelector(targetSelector);
                if (!root) return;

                var q = (input.value || '').trim().toLowerCase();
                var rows = root.querySelectorAll('tbody tr');
                rows.forEach(function (row) {
                    var text = (row.textContent || '').toLowerCase();
                    row.style.display = !q || text.indexOf(q) !== -1 ? '' : 'none';
                });
            });
        });

        // Copy-to-clipboard helper
        document.querySelectorAll('[data-copy]').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                var text = btn.getAttribute('data-copy') || '';
                if (!text) return;
                try {
                    await navigator.clipboard.writeText(text);
                    var original = btn.textContent;
                    btn.textContent = 'Copied';
                    setTimeout(function () { btn.textContent = original; }, 900);
                } catch (e) {
                    // no-op
                }
            });
        });
    });
</script>

