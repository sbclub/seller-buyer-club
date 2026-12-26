@props(['tabs', 'validate' => false])

{{--
    When "validate" is on, the surrounding form is checked tab by tab before it is submitted:
    every invalid field gets a message under it, every tab shows a red badge with its number
    of errors, and the first tab with an error is opened. The same happens for server-side
    validation errors after a failed submit.
--}}
<div @if($validate) data-tab-validation @endif>
    <div class="tab-navigation-wrapper mb-4">
        <ul class="nav nav-tabs modern-tabs border-bottom-0" id="formTabs" role="tablist">
            @foreach($tabs as $id => $label)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }} fw-medium px-4 py-3"
                            id="{{ $id }}-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#{{ $id }}"
                            type="button"
                            role="tab"
                            aria-controls="{{ $id }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $label }}
                        @if($validate)
                            <span class="badge rounded-pill bg-danger ms-1 d-none" data-error-badge title="Errors on this tab"></span>
                        @endif
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    @if($validate)
        <div class="alert alert-danger d-none d-flex align-items-start gap-2" data-tab-error-summary role="alert">
            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
            <div data-tab-error-summary-text></div>
        </div>
    @endif

    <div class="tab-content" id="formTabsContent">
        {{ $slot }}
    </div>
</div>

@if($validate)
    @once
        @push('scripts')
            <script src="{{ asset('assets/js/form-validation.js') }}"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    document.querySelectorAll('[data-tab-validation]').forEach(function (root) {
                        var form = root.closest('form');
                        if (!form || !window.SbcFormValidation) return;

                        var V = window.SbcFormValidation;
                        var panes = Array.prototype.slice.call(root.querySelectorAll('#formTabsContent > .tab-pane'));
                        var summary = root.querySelector('[data-tab-error-summary]');
                        var summaryText = root.querySelector('[data-tab-error-summary-text]');

                        var hasServerErrors = false;
                        var hasFileInputs = !!form.querySelector('input[type="file"]');

                        // We validate ourselves so errors on hidden tabs are shown instead of silently blocking submit.
                        form.noValidate = true;

                        function tabButton(pane) {
                            return root.querySelector('[data-bs-target="#' + pane.id + '"]');
                        }

                        function showPane(pane, then) {
                            var button = tabButton(pane);
                            if (!button || button.classList.contains('active')) {
                                if (then) then();
                                return;
                            }
                            if (then) button.addEventListener('shown.bs.tab', then, { once: true });
                            bootstrap.Tab.getOrCreateInstance(button).show();
                        }

                        function refresh() {
                            var total = 0;
                            var tabsWithErrors = [];

                            panes.forEach(function (pane) {
                                var count = V.errorCount(pane);
                                var button = tabButton(pane);
                                var badge = button && button.querySelector('[data-error-badge]');
                                total += count;

                                if (button) button.classList.toggle('has-errors', count > 0);
                                if (badge) {
                                    badge.textContent = count;
                                    badge.classList.toggle('d-none', count === 0);
                                }
                                if (count > 0 && button) {
                                    tabsWithErrors.push(button.textContent.replace(/\d+\s*$/, '').trim());
                                }
                            });

                            if (summary) {
                                summary.classList.toggle('d-none', total === 0);
                                summaryText.textContent = total === 0 ? '' :
                                    'Please fix ' + total + (total === 1 ? ' field' : ' fields') +
                                    ' marked in red. Check these tabs: ' + tabsWithErrors.join(', ') + '.' +
                                    (hasServerErrors && hasFileInputs ? ' Files are not kept after a failed submit, so please attach them again.' : '');
                            }

                            return total;
                        }

                        function firstPaneWithErrors() {
                            return panes.find(function (pane) { return V.errorCount(pane) > 0; });
                        }

                        // After a failed server-side validation, open the first tab that has an error.
                        requestAnimationFrame(function () {
                            hasServerErrors = panes.some(function (pane) { return V.errorCount(pane) > 0; });
                            if (refresh() > 0) {
                                var pane = firstPaneWithErrors();
                                if (pane) showPane(pane);
                            }
                        });

                        V.watch(form, refresh);

                        form.addEventListener('submit', function (event) {
                            hasServerErrors = false;
                            var isDraft = !!(event.submitter && event.submitter.hasAttribute('data-save-draft'));
                            var invalid = V.validate(form, { allowEmpty: isDraft });
                            refresh();

                            if (invalid.length === 0) return;

                            event.preventDefault();
                            var field = invalid[0];
                            var pane = field.closest('.tab-pane');

                            if (pane) {
                                showPane(pane, function () { V.focusField(field); });
                            } else {
                                V.focusField(field);
                            }
                        });
                    });
                });
            </script>
        @endpush
    @endonce
@endif
