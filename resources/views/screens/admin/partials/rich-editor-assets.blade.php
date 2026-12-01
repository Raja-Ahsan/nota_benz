{{-- Shared Quill rich text (no font / size / color / background / maximize) --}}
@once
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet" />
<style>
    .nb-rich-editor-wrap .ql-toolbar {
        border: 1px solid rgba(0, 0, 0, 0.12);
        border-bottom: none;
        border-radius: 0.25rem 0.25rem 0 0;
        background: #1f2937;
    }
    .nb-rich-editor-wrap .ql-toolbar .ql-stroke {
        stroke: #e5e7eb;
    }
    .nb-rich-editor-wrap .ql-toolbar .ql-fill {
        fill: #e5e7eb;
    }
    .nb-rich-editor-wrap .ql-toolbar .ql-picker {
        color: #e5e7eb;
    }
    .nb-rich-editor-wrap .ql-toolbar .ql-picker-options {
        background: #111827;
        color: #e5e7eb;
        border-color: #374151;
    }
    .nb-rich-editor-wrap .ql-toolbar button:hover .ql-stroke,
    .nb-rich-editor-wrap .ql-toolbar button.ql-active .ql-stroke {
        stroke: #fff;
    }
    .nb-rich-editor-wrap .ql-toolbar button:hover .ql-fill,
    .nb-rich-editor-wrap .ql-toolbar button.ql-active .ql-fill {
        fill: #fff;
    }
    .nb-rich-editor-wrap .ql-container {
        border: 1px solid rgba(0, 0, 0, 0.12);
        border-radius: 0 0 0.25rem 0.25rem;
        font-size: 1rem;
        min-height: 180px;
        background: #fff !important;
        color: #1a1a1a !important;
    }
    .nb-rich-editor-wrap .ql-editor {
        min-height: 160px;
        background: #fff !important;
        color: #1a1a1a !important;
    }
    .nb-rich-editor-wrap .ql-editor p,
    .nb-rich-editor-wrap .ql-editor li,
    .nb-rich-editor-wrap .ql-editor h1,
    .nb-rich-editor-wrap .ql-editor h2,
    .nb-rich-editor-wrap .ql-editor h3,
    .nb-rich-editor-wrap .ql-editor blockquote,
    .nb-rich-editor-wrap .ql-editor span,
    .nb-rich-editor-wrap .ql-editor a {
        color: inherit;
    }
    .nb-rich-editor-wrap .ql-editor.ql-blank::before {
        color: #6b7280 !important;
        font-style: normal;
        opacity: 1;
    }
    .nb-rich-editor-wrap .ql-editor img {
        max-width: 100%;
        height: auto;
    }
    /* Dark admin theme: keep editor surface light so typed text stays readable */
    body.dark-only .nb-rich-editor-wrap .ql-container,
    body.dark-only .nb-rich-editor-wrap .ql-editor {
        background: #fff !important;
        color: #111827 !important;
        border-color: #374558;
    }
    body.dark-only .nb-rich-editor-wrap .ql-editor.ql-blank::before {
        color: #6b7280 !important;
    }
    body.dark-only .nb-rich-editor-wrap .ql-toolbar {
        border-color: #374558;
    }
    body.dark-only .nb-rich-editor-wrap .ql-editor a {
        color: #1d4ed8 !important;
    }
    .nb-rich-editor-wrap .ql-source {
        width: auto !important;
        padding: 0 8px !important;
        color: #e5e7eb !important;
        font-size: 12px;
        font-weight: 600;
        line-height: 24px;
    }
    .nb-rich-editor-wrap .ql-source::before {
        content: '<> ';
        font-family: monospace;
    }
    .nb-rich-editor-wrap .ql-source.ql-active {
        color: #fff !important;
        background: rgba(255, 255, 255, 0.12);
    }
    .nb-rich-editor-wrap .nb-source-view {
        display: none;
        width: 100%;
        min-height: 180px;
        border: 1px solid rgba(0, 0, 0, 0.12);
        border-top: none;
        border-radius: 0 0 0.25rem 0.25rem;
        padding: 12px 15px;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 13px;
        line-height: 1.5;
        background: #fff;
        color: #111827;
        resize: vertical;
    }
    .nb-rich-editor-wrap.is-source .ql-container {
        display: none;
    }
    .nb-rich-editor-wrap.is-source .nb-source-view {
        display: block;
    }
    body.dark-only .nb-rich-editor-wrap .nb-source-view {
        border-color: #374558;
        background: #fff !important;
        color: #111827 !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill-image-resize-module@3.0.0/image-resize.min.js"></script>
<script>
(function () {
    if (window.NotaRichEditor) return;

    var uploadUrl = @json(route('pages.media-upload'));
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
    var msgUploadFailed = @json(__('Image upload failed.'));
    var msgUploading = @json(__('Uploading image…'));
    var instances = [];

    function getHtml(quill) {
        var html = quill.root.innerHTML;
        if (html === '<p><br></p>' || html === '<p></p>' || html.trim() === '') {
            return '';
        }
        return html;
    }

    function sync(quill, ta) {
        if (ta) ta.value = getHtml(quill);
    }

    function showError(msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'error', title: String(msg) });
        } else {
            alert(msg);
        }
    }

    function uploadAndInsertImage(quill, ta, file) {
        if (!file || !file.type || file.type.indexOf('image') !== 0) return;
        var formData = new FormData();
        formData.append('file', file);
        formData.append('type', 'image');
        if (csrf) formData.append('_token', csrf);

        var loading = false;
        if (typeof Swal !== 'undefined') {
            loading = true;
            Swal.fire({
                title: msgUploading,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: function () { Swal.showLoading(); },
            });
        }

        fetch(uploadUrl, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrf || '',
            },
        })
            .then(function (r) {
                return r.json().then(function (data) {
                    return { ok: r.ok, data: data || {} };
                });
            })
            .then(function (result) {
                if (loading && typeof Swal !== 'undefined') Swal.close();
                if (!result.ok) {
                    var msg = (result.data.errors && result.data.errors.file && result.data.errors.file[0])
                        || result.data.message
                        || msgUploadFailed;
                    showError(msg);
                    return;
                }
                var url = result.data.url || result.data.stored_url;
                if (!url) {
                    showError(msgUploadFailed);
                    return;
                }
                var range = quill.getSelection(true);
                var index = range && typeof range.index === 'number' ? range.index : 0;
                quill.insertEmbed(index, 'image', url, 'user');
                quill.setSelection(index + 1, 0);
                sync(quill, ta);
            })
            .catch(function () {
                if (loading && typeof Swal !== 'undefined') Swal.close();
                showError(msgUploadFailed);
            });
    }

    function mountOne(ta) {
        if (!ta || ta.dataset.richBound === '1' || typeof Quill === 'undefined') return null;
        ta.dataset.richBound = '1';
        ta.classList.add('d-none');

        var wrap = document.createElement('div');
        wrap.className = 'nb-rich-editor-wrap mb-1';
        var host = document.createElement('div');
        host.className = 'js-rich-editor-host';
        wrap.appendChild(host);
        ta.parentNode.insertBefore(wrap, ta);

        if (typeof ImageResize !== 'undefined') {
            try {
                var IR = ImageResize.default || ImageResize;
                Quill.register('modules/imageResize', IR);
            } catch (e) {}
        }

        var quillRef = { quill: null };
        var modules = {
            history: { delay: 500, maxStack: 100, userOnly: true },
            toolbar: {
                container: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ script: 'sub' }, { script: 'super' }],
                    ['clean'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ indent: '-1' }, { indent: '+1' }],
                    ['blockquote'],
                    [{ align: [] }],
                    ['link', 'image'],
                ],
                handlers: {
                    image: function () {
                        var input = document.createElement('input');
                        input.type = 'file';
                        input.accept = 'image/*';
                        input.style.display = 'none';
                        document.body.appendChild(input);
                        input.addEventListener('change', function () {
                            if (input.files && input.files[0]) {
                                uploadAndInsertImage(quillRef.quill, ta, input.files[0]);
                            }
                            input.remove();
                        });
                        input.click();
                    },
                },
            },
        };

        if (typeof ImageResize !== 'undefined') {
            modules.imageResize = { modules: ['Resize', 'DisplaySize', 'Toolbar'] };
        }

        var quill = new Quill(host, {
            theme: 'snow',
            modules: modules,
            placeholder: ta.getAttribute('placeholder') || @json(__('Write here…')),
        });
        quillRef.quill = quill;

        if (ta.value) {
            quill.clipboard.dangerouslyPasteHTML(ta.value);
        }
        sync(quill, ta);
        quill.on('text-change', function () {
            if (!wrap.classList.contains('is-source')) {
                sync(quill, ta);
            }
        });

        // Source (<> HTML) toggle — Quill has no built-in Source button
        var toolbarEl = wrap.querySelector('.ql-toolbar');
        var sourceBtn = document.createElement('button');
        sourceBtn.type = 'button';
        sourceBtn.className = 'ql-source';
        sourceBtn.setAttribute('aria-label', @json(__('Source')));
        sourceBtn.title = @json(__('Source'));
        sourceBtn.textContent = @json(__('Source'));
        if (toolbarEl) {
            var firstGroup = toolbarEl.querySelector('.ql-formats') || toolbarEl;
            var sourceGroup = document.createElement('span');
            sourceGroup.className = 'ql-formats';
            sourceGroup.appendChild(sourceBtn);
            toolbarEl.insertBefore(sourceGroup, firstGroup);
        }

        var sourceView = document.createElement('textarea');
        sourceView.className = 'nb-source-view';
        sourceView.setAttribute('spellcheck', 'false');
        wrap.appendChild(sourceView);

        var sourceMode = false;
        sourceBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (!sourceMode) {
                sourceView.value = getHtml(quill);
                wrap.classList.add('is-source');
                sourceBtn.classList.add('ql-active');
                sourceMode = true;
            } else {
                var html = sourceView.value || '';
                quill.setText('');
                if (html.trim() !== '') {
                    quill.clipboard.dangerouslyPasteHTML(html);
                }
                sync(quill, ta);
                wrap.classList.remove('is-source');
                sourceBtn.classList.remove('ql-active');
                sourceMode = false;
            }
        });

        sourceView.addEventListener('input', function () {
            if (sourceMode) {
                ta.value = sourceView.value;
            }
        });

        quill.root.addEventListener('paste', function (e) {
            var items = e.clipboardData && e.clipboardData.items;
            if (!items) return;
            for (var i = 0; i < items.length; i++) {
                if (items[i].type.indexOf('image') !== -1) {
                    e.preventDefault();
                    var f = items[i].getAsFile();
                    if (f) uploadAndInsertImage(quill, ta, f);
                    return;
                }
            }
        }, true);

        instances.push({
            quill: quill,
            ta: ta,
            wrap: wrap,
            sourceView: sourceView,
            isSource: function () { return sourceMode; },
            flushSource: function () {
                if (!sourceMode) return;
                var html = sourceView.value || '';
                quill.setText('');
                if (html.trim() !== '') {
                    quill.clipboard.dangerouslyPasteHTML(html);
                }
                sync(quill, ta);
                wrap.classList.remove('is-source');
                sourceBtn.classList.remove('ql-active');
                sourceMode = false;
            },
        });
        return quill;
    }

    function mountAll(scope) {
        (scope || document).querySelectorAll('textarea.js-rich-editor').forEach(mountOne);
    }

    function syncAll() {
        instances.forEach(function (item) {
            if (item.isSource && item.isSource()) {
                item.flushSource();
            } else {
                sync(item.quill, item.ta);
            }
        });
    }

    window.NotaRichEditor = {
        mountAll: mountAll,
        mountOne: mountOne,
        syncAll: syncAll,
    };

    document.addEventListener('DOMContentLoaded', function () {
        mountAll(document);
        document.addEventListener('submit', function () {
            syncAll();
        }, true);
    });
})();
</script>
@endpush
@endonce
