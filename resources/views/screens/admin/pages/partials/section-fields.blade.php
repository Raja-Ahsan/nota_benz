{{-- Expects: $sectionIndex, $section (PageSection), $fields (schema fields), optional $pageTemplate --}}
@php
    $content = is_array($section->content) ? $section->content : [];
    $fieldsList = array_values($fields);
    $fieldCount = count($fieldsList);
    $pageTemplate = $pageTemplate ?? null;
@endphp

@for ($fi = 0; $fi < $fieldCount; $fi++)
    @php
        $field = $fieldsList[$fi];
        $key = $field['key'];
        $type = $field['type'] ?? 'text';
        $label = $field['label'] ?? $key;
        $namePrefix = "sections[{$sectionIndex}][content][{$key}]";
        $value = $content[$key] ?? (($type === 'repeatable') ? [] : '');
        // Show already-live frontend defaults in the media picker when CMS value is empty.
        $fieldDefault = \App\Support\SectionSchemas::fieldDefault($field, $pageTemplate);
        if (in_array($type, ['image', 'video', 'text', 'url', 'textarea', 'html'], true) && trim((string) $value) === '' && $fieldDefault !== '') {
            $value = $fieldDefault;
        }

        $next = $fieldsList[$fi + 1] ?? null;
        $isLabelUrlPair = $next
            && str_ends_with($key, '_label')
            && (($next['type'] ?? '') === 'url')
            && (($next['key'] ?? '') === preg_replace('/_label$/', '_url', $key));
    @endphp

    @if ($isLabelUrlPair)
        @php
            $urlField = $next;
            $urlKey = $urlField['key'];
            $urlName = "sections[{$sectionIndex}][content][{$urlKey}]";
            $urlValue = $content[$urlKey] ?? '';
            $urlDefault = \App\Support\SectionSchemas::fieldDefault($urlField, $pageTemplate);
            if (trim((string) $urlValue) === '' && $urlDefault !== '') {
                $urlValue = $urlDefault;
            }
            $pairTitle = trim(preg_replace('/\s+label$/i', '', $label));
            $fi++; // consume url field
        @endphp
        <div class="mb-3">
            @if ($pairTitle !== '')
                <div class="form-label fw-semibold mb-2">{{ $pairTitle }}</div>
            @endif
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1">{{ __('Label') }}</label>
                    <input class="form-control" type="text" name="{{ $namePrefix }}" value="{{ $value }}" placeholder="{{ __('Button text') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label small text-muted mb-1">{{ __('URL') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">{{ __('URL') }}</span>
                        <input class="form-control" type="text" name="{{ $urlName }}" value="{{ $urlValue }}" placeholder="/journey or https://…">
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="mb-3">
            <label class="form-label">{{ $label }}</label>

            @if ($type === 'html')
                <textarea class="form-control js-rich-editor" name="{{ $namePrefix }}" rows="6" placeholder="{{ __('Write here…') }}">{{ $value }}</textarea>
            @elseif ($type === 'textarea')
                <textarea class="form-control" name="{{ $namePrefix }}" rows="4">{{ $value }}</textarea>
            @elseif ($type === 'checkbox')
                <div class="form-check">
                    <input type="hidden" name="{{ $namePrefix }}" value="0">
                    <input class="form-check-input" type="checkbox" name="{{ $namePrefix }}" value="1" @checked(filter_var($value, FILTER_VALIDATE_BOOLEAN))>
                </div>
            @elseif (in_array($type, ['image', 'video'], true))
                @include('screens.admin.pages.partials.media-picker', [
                    'name' => $namePrefix,
                    'value' => $value,
                    'mediaType' => $type,
                    'previewMode' => (($field['preview'] ?? null) === 'icon' || $key === 'icon') ? 'icon' : 'default',
                ])
            @elseif ($type === 'url')
                <div class="input-group">
                    <span class="input-group-text">{{ __('URL') }}</span>
                    <input class="form-control" type="text" name="{{ $namePrefix }}" value="{{ $value }}" placeholder="/path or https://…">
                </div>
            @elseif ($type === 'repeatable')
                @php
                    $items = is_array($value) ? array_values($value) : [];
                    $itemFields = $field['item_fields'] ?? [['key' => 'value', 'label' => 'Value', 'type' => 'text']];
                    if ($items === []) {
                        $items = (! empty($field['default']) && is_array($field['default']))
                            ? array_values($field['default'])
                            : [[]];
                    }
                @endphp
                <div class="js-repeatable border rounded p-3" data-repeatable-key="{{ $key }}">
                    @foreach ($items as $itemIndex => $item)
                        <div class="js-repeatable-item border rounded p-3 mb-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="small">{{ __('Item') }} #{{ $itemIndex + 1 }}</strong>
                                <button type="button" class="btn btn-sm btn-outline-danger js-repeatable-remove">{{ __('Remove') }}</button>
                            </div>
                            <div class="row">
                                @foreach ($itemFields as $sub)
                                    @php
                                        $sk = $sub['key'];
                                        $st = $sub['type'] ?? 'text';
                                        $sv = is_array($item) ? ($item[$sk] ?? '') : '';
                                        if (in_array($st, ['image', 'video'], true) && trim((string) $sv) === '' && ! empty($sub['default'])) {
                                            $sv = $sub['default'];
                                        }
                                        $subName = "{$namePrefix}[{$itemIndex}][{$sk}]";
                                    @endphp
                                    @php
                                        $subPreview = ($sub['preview'] ?? null) === 'icon' || $sk === 'icon' ? 'icon' : 'default';
                                        $subCol = ($st === 'textarea' || $st === 'html' || ($st === 'image' && $subPreview !== 'icon') || $st === 'video') ? '12' : '6';
                                        if ($subPreview === 'icon') {
                                            $subCol = '12';
                                        }
                                    @endphp
                                    <div class="col-md-{{ $subCol }} mb-2">
                                        <label class="form-label small mb-1">{{ $sub['label'] ?? $sk }}</label>
                                        @if ($st === 'html')
                                            <textarea class="form-control form-control-sm js-rich-editor" name="{{ $subName }}" rows="4" placeholder="{{ __('Write here…') }}">{{ $sv }}</textarea>
                                        @elseif ($st === 'textarea')
                                            <textarea class="form-control form-control-sm" name="{{ $subName }}" rows="2">{{ $sv }}</textarea>
                                        @elseif (in_array($st, ['image', 'video'], true))
                                            @include('screens.admin.pages.partials.media-picker', [
                                                'name' => $subName,
                                                'value' => $sv,
                                                'mediaType' => $st,
                                                'previewMode' => $subPreview,
                                            ])
                                        @elseif ($st === 'url')
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">{{ __('URL') }}</span>
                                                <input class="form-control" type="text" name="{{ $subName }}" value="{{ $sv }}" placeholder="/path or https://…">
                                            </div>
                                        @else
                                            <input class="form-control form-control-sm" type="text" name="{{ $subName }}" value="{{ $sv }}">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    <button type="button" class="btn btn-sm btn-outline-primary js-repeatable-add" data-section-index="{{ $sectionIndex }}" data-key="{{ $key }}">
                        {{ __('Add item') }}
                    </button>
                    <template class="js-repeatable-template">
                        <div class="js-repeatable-item border rounded p-3 mb-2 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong class="small">{{ __('Item') }}</strong>
                                <button type="button" class="btn btn-sm btn-outline-danger js-repeatable-remove">{{ __('Remove') }}</button>
                            </div>
                            <div class="row">
                                @foreach ($itemFields as $sub)
                                    @php
                                        $sk = $sub['key'];
                                        $st = $sub['type'] ?? 'text';
                                        $subPreview = ($sub['preview'] ?? null) === 'icon' || $sk === 'icon' ? 'icon' : 'default';
                                        $subCol = ($st === 'textarea' || $st === 'html' || ($st === 'image' && $subPreview !== 'icon') || $st === 'video') ? '12' : '6';
                                        if ($subPreview === 'icon') {
                                            $subCol = '12';
                                        }
                                    @endphp
                                    <div class="col-md-{{ $subCol }} mb-2">
                                        <label class="form-label small mb-1">{{ $sub['label'] ?? $sk }}</label>
                                        @if ($st === 'html')
                                            <textarea class="form-control form-control-sm js-rich-editor" name="__NAME__[{{ $sk }}]" rows="4" placeholder="{{ __('Write here…') }}"></textarea>
                                        @elseif ($st === 'textarea')
                                            <textarea class="form-control form-control-sm" name="__NAME__[{{ $sk }}]" rows="2"></textarea>
                                        @elseif (in_array($st, ['image', 'video'], true))
                                            @include('screens.admin.pages.partials.media-picker', [
                                                'name' => '__NAME__['.$sk.']',
                                                'value' => '',
                                                'mediaType' => $st,
                                                'previewMode' => $subPreview,
                                            ])
                                        @elseif ($st === 'url')
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">{{ __('URL') }}</span>
                                                <input class="form-control" type="text" name="__NAME__[{{ $sk }}]" value="" placeholder="/path or https://…">
                                            </div>
                                        @else
                                            <input class="form-control form-control-sm" type="text" name="__NAME__[{{ $sk }}]" value="">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </template>
                </div>
            @else
                <input class="form-control" type="text" name="{{ $namePrefix }}" value="{{ $value }}">
            @endif
        </div>
    @endif
@endfor
