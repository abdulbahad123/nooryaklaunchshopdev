@php
    $wbGuardAgency = $agency ?? ($interior ?? ($evData ?? null));
    $wbGuardCust   = $customer ?? null;
    $wbContactFormAllowed = (!$wbGuardAgency || !method_exists($wbGuardAgency, 'isFeatureEnabled'))
        ? true
        : $wbGuardAgency->isFeatureEnabled('contact_form', $wbGuardCust);
@endphp
<style>
.wb-btn-submitting,
button[disabled].wb-btn-submitting,
input[disabled].wb-btn-submitting {
    background: #9CA3AF !important;
    background-image: none !important;
    border-color: #9CA3AF !important;
    color: #FFFFFF !important;
    opacity: 0.78 !important;
    cursor: not-allowed !important;
    pointer-events: none !important;
    box-shadow: none !important;
    transform: none !important;
}
.wb-form-locked-notice {
    background: #FEF3C7;
    color: #92400E;
    border: 1px solid #FDE68A;
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 12.5px;
    font-weight: 600;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
</style>
<script>
(function () {
    if (window.__wbFormSubmitGuardInit) return;
    window.__wbFormSubmitGuardInit = true;

    var wbContactFormLocked = {{ $wbContactFormAllowed ? 'false' : 'true' }};
    var activeForm = null;
    var activeTimer = null;

    function getSubmitButtons(form) {
        return Array.prototype.slice.call(
            form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]')
        );
    }

    function lockDisabledForms() {
        if (!wbContactFormLocked) return;
        document.querySelectorAll('form').forEach(function (form) {
            if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') return;
            if (form.dataset.wbNoGuard === '1') return;
            form.dataset.wbLocked = '1';
            if (!form.querySelector('.wb-form-locked-notice')) {
                var notice = document.createElement('div');
                notice.className = 'wb-form-locked-notice';
                notice.innerHTML = '<i class="fa-solid fa-lock"></i><span>Form submissions are locked on the current plan.</span>';
                form.insertBefore(notice, form.firstChild);
            }
            form.querySelectorAll('input, textarea, select').forEach(function (el) {
                if (el.type === 'hidden') return;
                el.disabled = true;
                el.style.backgroundColor = '#F3F4F6';
                el.style.cursor = 'not-allowed';
            });
            getSubmitButtons(form).forEach(function (btn) {
                btn.disabled = true;
                btn.classList.add('wb-btn-submitting');
                if (btn.tagName === 'INPUT') {
                    btn.value = 'Form Locked';
                } else {
                    btn.innerHTML = '<i class="fa-solid fa-lock me-1"></i> Form Locked';
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', lockDisabledForms);
    } else {
        lockDisabledForms();
    }

    window.wbResetFormSubmit = function (form) {
        if (!form) return;
        delete form.dataset.wbSubmitting;
        getSubmitButtons(form).forEach(function (btn) {
            btn.disabled = false;
            btn.classList.remove('wb-btn-submitting');
            if (btn.dataset.wbOrigHtml !== undefined) {
                if (btn.tagName === 'INPUT') {
                    btn.value = btn.dataset.wbOrigHtml;
                } else {
                    btn.innerHTML = btn.dataset.wbOrigHtml;
                }
                delete btn.dataset.wbOrigHtml;
            }
        });
    };

    if (typeof window.fetch === 'function') {
        var origFetch = window.fetch;
        window.fetch = function () {
            var boundForm = activeForm;
            var p = origFetch.apply(this, arguments);
            if (boundForm && p && typeof p.finally === 'function') {
                p = p.finally(function () {
                    window.wbResetFormSubmit(boundForm);
                });
            }
            return p;
        };
    }

    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || form.tagName !== 'FORM') return;
        if (form.dataset.wbNoGuard === '1') return;

        if (wbContactFormLocked || form.dataset.wbLocked === '1') {
            e.preventDefault();
            e.stopImmediatePropagation();
            return false;
        }

        if (form.dataset.wbSubmitting === '1') {
            e.preventDefault();
            e.stopImmediatePropagation();
            return false;
        }

        form.dataset.wbSubmitting = '1';
        activeForm = form;
        clearTimeout(activeTimer);
        activeTimer = setTimeout(function () { activeForm = null; }, 50);

        getSubmitButtons(form).forEach(function (btn) {
            if (btn.dataset.wbOrigHtml === undefined) {
                btn.dataset.wbOrigHtml = (btn.tagName === 'INPUT') ? btn.value : btn.innerHTML;
            }
            btn.disabled = true;
            btn.classList.add('wb-btn-submitting');
            if (btn.tagName === 'INPUT') {
                btn.value = 'Submitting...';
            } else {
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Submitting...';
            }
        });
    }, true);

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-wb-submitting="1"]').forEach(function (f) {
            window.wbResetFormSubmit(f);
        });
    });
})();
</script>
