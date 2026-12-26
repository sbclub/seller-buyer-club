/**
 * SBC form validation helper.
 *
 * Validates fields that sit inside tabs or wizard steps. Native browser validation
 * cannot do this: when a required field is on a hidden tab the browser blocks the
 * submit without showing any message. This helper shows a clear message under each
 * invalid field and lets the page highlight the tab or step that holds the error.
 *
 * Optional data attributes on a field:
 *   data-label        Name used in messages (defaults to the field's <label> text)
 *   data-msg-required / data-msg-pattern / data-msg-min / data-msg-max   Custom messages
 *   data-match="password" + data-msg-match   Must equal the field with that name
 *   data-required="true"                    Required file input (hidden upload widgets)
 *   data-max-size="2097152" + data-msg-max-size   Max size per selected file, in bytes
 * Wrap a field (or a radio group) in [data-field-group] to say where its message goes.
 */
(function (window, document) {
    'use strict';

    var FEEDBACK = '.invalid-feedback, .client-feedback, .server-feedback';
    var SKIP_TYPES = ['hidden', 'submit', 'button', 'reset', 'image'];

    function isCheckable(field) {
        return field.type === 'radio' || field.type === 'checkbox';
    }

    function wrapperOf(field) {
        return field.closest('[data-field-group]')
            || field.closest('.form-group')
            || (isCheckable(field) && field.closest('.form-check') ? field.closest('.form-check').parentElement : null)
            || field.parentElement;
    }

    function groupMembers(field) {
        if (field.type === 'radio' && field.form) {
            return Array.prototype.slice.call(
                field.form.querySelectorAll('input[type="radio"][name="' + cssEscape(field.name) + '"]')
            );
        }

        return [field];
    }

    function cssEscape(value) {
        return window.CSS && window.CSS.escape ? window.CSS.escape(value) : value.replace(/(["\\\[\]])/g, '\\$1');
    }

    function cleanLabel(text) {
        return (text || '')
            .replace(/\*/g, '')
            .replace(/\((optional|if applicable)\)/ig, '')
            .replace(/\s+/g, ' ')
            .trim()
            .replace(/[?:]$/, '');
    }

    function labelOf(field) {
        if (field.dataset.label) {
            return cleanLabel(field.dataset.label);
        }

        var wrapper = wrapperOf(field);
        var label = null;

        if (field.type !== 'radio' && field.id) {
            label = document.querySelector('label[for="' + cssEscape(field.id) + '"]');
        }

        if (!label && wrapper) {
            label = wrapper.querySelector('.form-label');
        }

        return cleanLabel(label ? label.textContent : (field.placeholder || field.name));
    }

    function formatBytes(bytes) {
        return bytes >= 1048576 ? Math.round(bytes / 1048576) + ' MB' : Math.round(bytes / 1024) + ' KB';
    }

    /** Run custom checks that the browser does not know about, then the native ones. */
    function check(field) {
        var form = field.form;

        if (field.dataset.match && form) {
            var other = form.elements[field.dataset.match];
            var mismatch = other && field.value !== '' && field.value !== other.value;
            field.setCustomValidity(mismatch ? (field.dataset.msgMatch || 'The values do not match.') : '');
        }

        if (field.type === 'file') {
            var message = '';
            var files = field.files ? Array.prototype.slice.call(field.files) : [];

            if (field.dataset.required === 'true' && files.length === 0) {
                message = field.dataset.msgRequired || ('Please upload the ' + labelOf(field) + '.');
            } else if (field.dataset.maxSize) {
                var max = parseInt(field.dataset.maxSize, 10);
                files.forEach(function (file) {
                    if (!message && file.size > max) {
                        message = field.dataset.msgMaxSize || ('"' + file.name + '" is larger than ' + formatBytes(max) + '. Please choose a smaller file.');
                    }
                });
            }

            field.setCustomValidity(message);
        }

        return field.checkValidity();
    }

    function messageFor(field) {
        var v = field.validity;
        var d = field.dataset;
        var label = labelOf(field);

        if (v.customError) {
            return field.validationMessage;
        }

        if (v.valueMissing) {
            if (d.msgRequired) return d.msgRequired;
            if (field.type === 'checkbox') return 'Please tick this box to continue.';
            if (field.type === 'radio') return 'Please choose an option for "' + label + '".';
            if (field.tagName === 'SELECT') return 'Please select the ' + label + '.';
            return label + ' is required.';
        }

        if (v.typeMismatch) {
            if (field.type === 'email') return 'Enter a valid email address, e.g. name@company.com.';
            if (field.type === 'url') return 'Enter a full URL starting with http:// or https://.';
            return 'Enter a valid ' + label + '.';
        }

        if (v.patternMismatch) return d.msgPattern || field.title || (label + ' format is invalid.');
        if (v.tooShort) return label + ' must be at least ' + field.minLength + ' characters.';
        if (v.tooLong) return label + ' must not be longer than ' + field.maxLength + ' characters.';
        if (v.rangeUnderflow) return d.msgMin || (label + ' must be at least ' + field.min + '.');
        if (v.rangeOverflow) return d.msgMax || (label + ' must not be greater than ' + field.max + '.');
        if (v.badInput) return 'Enter a valid number for ' + label + '.';
        if (v.stepMismatch) return 'Enter a valid value for ' + label + '.';

        return field.validationMessage || (label + ' is invalid.');
    }

    function showError(field, message) {
        var wrapper = wrapperOf(field);
        if (!wrapper) return;

        groupMembers(field).forEach(function (el) { el.classList.add('is-invalid'); });
        wrapper.querySelectorAll(FEEDBACK).forEach(function (el) { el.remove(); });

        var feedback = document.createElement('div');
        feedback.className = 'invalid-feedback d-block client-feedback';
        feedback.setAttribute('role', 'alert');
        feedback.textContent = message;
        wrapper.appendChild(feedback);

        var dropzone = field.closest('.upload-dropzone');
        if (dropzone) dropzone.classList.add('border', 'border-danger');
    }

    /**
     * Remove a field's error. Server errors (e.g. "email already registered") are kept
     * unless includeServer is true, which happens once the person edits the field.
     */
    function clearError(field, includeServer) {
        var wrapper = wrapperOf(field);
        if (!wrapper) return;

        var serverFeedback = wrapper.querySelector('.invalid-feedback:not(.client-feedback), .server-feedback');
        if (!includeServer && serverFeedback) {
            return;
        }

        wrapper.querySelectorAll(includeServer ? FEEDBACK : '.client-feedback').forEach(function (el) { el.remove(); });
        groupMembers(field).forEach(function (el) { el.classList.remove('is-invalid'); });

        var dropzone = field.closest('.upload-dropzone');
        if (dropzone) dropzone.classList.remove('border', 'border-danger');
    }

    function fieldsIn(container) {
        return Array.prototype.slice.call(container.querySelectorAll('input, select, textarea')).filter(function (field) {
            return field.name && !field.disabled && SKIP_TYPES.indexOf(field.type) === -1;
        });
    }

    function onlyMissing(field) {
        var v = field.validity;
        return v.valueMissing || (field.type === 'file' && field.dataset.required === 'true' && !(field.files && field.files.length));
    }

    /**
     * Validate every field in a container (a form, tab pane or wizard step). Returns the invalid fields.
     * With { allowEmpty: true } (saving a draft) empty required fields are accepted; wrong formats are not.
     */
    function validate(container, options) {
        var allowEmpty = !!(options && options.allowEmpty);
        var invalid = [];
        var seenRadioGroups = {};

        fieldsIn(container).forEach(function (field) {
            if (field.type === 'radio') {
                if (seenRadioGroups[field.name]) return;
                seenRadioGroups[field.name] = true;
            }

            if (check(field) || (allowEmpty && field.dataset.requiredForDraft === undefined && onlyMissing(field))) {
                clearError(field, field.dataset.dirty === '1');
            } else {
                showError(field, messageFor(field));
                invalid.push(field);
            }
        });

        return invalid;
    }

    /** Number of fields currently showing an error (client or server) inside a container. */
    function errorCount(container) {
        return container.querySelectorAll(FEEDBACK).length;
    }

    /** Re-check a field as soon as the person fixes it, and tell the page to refresh its counters. */
    function watch(form, onChange) {
        function handler(event) {
            var field = event.target;
            if (!field.name || field.form !== form) return;

            field.dataset.dirty = '1';
            var wrapper = wrapperOf(field);
            var hasError = field.classList.contains('is-invalid') || (wrapper && wrapper.querySelector(FEEDBACK));
            if (!hasError) return;

            if (check(field)) {
                clearError(field, true);
            } else if (event.type === 'change') {
                showError(field, messageFor(field));
            }

            if (onChange) onChange(field);
        }

        form.addEventListener('input', handler);
        form.addEventListener('change', handler);
    }

    function focusField(field) {
        var wrapper = wrapperOf(field) || field;
        wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });

        if (field.offsetParent !== null) {
            field.focus({ preventScroll: true });
        }
    }

    window.SbcFormValidation = {
        validate: validate,
        errorCount: errorCount,
        watch: watch,
        focusField: focusField,
        showError: showError,
        clearError: clearError,
    };
})(window, document);
