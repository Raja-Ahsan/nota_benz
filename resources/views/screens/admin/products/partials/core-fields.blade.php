{{--
    Shared product fields (create / edit / show).
    Expects: $categories, $productTypes, optional $product, boolean $readonly, boolean $lockProductType
--}}
@php
    $p = $product ?? null;
    $ro = ! empty($readonly);
    $lockType = ! empty($lockProductType);
    $isVariableProduct = $p && $p->productType?->slug === 'variable';
    $varPriceRangeInitiallyVisible = (bool) $isVariableProduct;
@endphp

<div class="col-sm-6 col-md-6">
    <div class="mb-3">
        <label class="form-label" for="name">Product name @if (! $ro)<span class="text-danger">*</span>@endif</label>
        <input class="form-control" id="name" type="text" placeholder="Enter name" name="name"
            value="{{ old('name', $p->name ?? '') }}" @if ($ro) disabled @else required @endif />
    </div>
</div>
<div class="col-sm-6 col-md-6">
    <div class="mb-3">
        <label class="form-label" for="slug">Slug</label>
        <input class="form-control" id="slug" type="text" placeholder="e.g. blue-t-shirt (auto from name if empty on create)"
            name="slug" value="{{ old('slug', $p->slug ?? '') }}" @if ($ro) disabled @endif />
        @if (! $ro && ! $p)
            <small class="text-muted">Leave blank to generate from product name.</small>
        @endif
    </div>
</div>
<div class="col-sm-6 col-md-6">
    <div class="mb-3">
        <label class="form-label" for="category_id">Category @if (! $ro)<span class="text-danger">*</span>@endif</label>
        <select class="form-control" id="category_id" name="category_id" @if ($ro) disabled @else required @endif>
            @if (! $ro)
                <option value="" disabled {{ old('category_id', $p->category_id ?? '') === '' ? 'selected' : '' }}>— Select category —</option>
            @endif
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) old('category_id', $p->category_id ?? '') === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="col-sm-6 col-md-6">
    <div class="mb-3">
        <label class="form-label" for="product_type_id">Product type @if (! $ro && ! $lockType)<span class="text-danger">*</span>@endif</label>
        <select class="form-control" id="product_type_id" name="{{ ($ro || $lockType) ? 'product_type_id_display' : 'product_type_id' }}"
            @if ($ro || $lockType) disabled @endif
            @if (! $ro && ! $lockType) required @endif>
            @foreach ($productTypes as $pt)
                <option value="{{ $pt->id }}" data-slug="{{ $pt->slug }}" @selected((string) old('product_type_id', $p->product_type_id ?? '') === (string) $pt->id)>
                    {{ $pt->name }}
                </option>
            @endforeach
        </select>
        @if ($lockType && ! $ro)
            <small class="text-muted">Product type cannot be changed after creation.</small>
        @endif
    </div>
</div>
<div class="col-sm-6 col-md-6 js-simple-only">
    <div class="mb-3">
        <label class="form-label" for="price">Price @if (! $ro)<span class="text-danger">*</span>@endif</label>
        <input class="form-control" id="price" type="number" step="0.01" min="0" placeholder="0.00" name="price"
            value="{{ old('price', $p !== null ? $p->price : '') }}" @if ($ro) disabled @endif />
    </div>
</div>
<div class="col-12 js-variable-only" style="{{ $varPriceRangeInitiallyVisible ? '' : 'display: none;' }}">
    <div class="row">
        <div class="col-sm-6 col-md-6">
            <div class="mb-3">
                <label class="form-label" for="from_price">{{ __('From price') }} @if (! $ro)<span class="text-danger">*</span>@endif</label>
                <input
                    class="form-control"
                    id="from_price"
                    type="number"
                    step="0.01"
                    min="0"
                    name="from_price"
                    placeholder="{{ __('From price') }}"
                    value="{{ old('from_price', $p?->from_price ?? '') }}"
                    @if ($ro) disabled @else required @endif
                />
            </div>
        </div>
        <div class="col-sm-6 col-md-6">
            <div class="mb-3">
                <label class="form-label" for="to_price">{{ __('To price') }} @if (! $ro)<span class="text-danger">*</span>@endif</label>
                <input
                    class="form-control"
                    id="to_price"
                    type="number"
                    step="0.01"
                    min="0"
                    name="to_price"
                    placeholder="{{ __('To price') }}"
                    value="{{ old('to_price', $p?->to_price ?? '') }}"
                    @if ($ro) disabled @else required @endif
                />
            </div>
        </div>
    </div>
</div>
<div class="col-md-12">
    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Optional description"
            @if ($ro) disabled @endif>{{ old('description', $p->description ?? '') }}</textarea>
    </div>
</div>
<div class="col-sm-6 col-md-6">
    <div class="mb-3">
        <label class="form-label" for="status">Status @if (! $ro)<span class="text-danger">*</span>@endif</label>
        <select class="form-control" id="status" name="status" @if ($ro) disabled @else required @endif>
            <option value="active" @selected(old('status', $p->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $p->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>
</div>
@php
    $featuredCount = (int) ($featuredCount ?? 0);
    $maxFeaturedProducts = (int) ($maxFeaturedProducts ?? 4);
    $isCurrentlyFeatured = (bool) ($p->is_featured ?? false);
    $featuredSlotsFull = ! $isCurrentlyFeatured && $featuredCount >= $maxFeaturedProducts;
@endphp
<div class="col-sm-6 col-md-6">
    <div class="mb-3">
        <label class="form-label d-block" for="is_featured">Featured Product</label>
        <div class="form-check mt-2">
            <input type="hidden" name="is_featured" value="0" @if ($ro || $featuredSlotsFull) disabled @endif>
            <input
                class="form-check-input"
                type="checkbox"
                id="is_featured"
                name="is_featured"
                value="1"
                @checked((string) old('is_featured', $isCurrentlyFeatured ? '1' : '0') === '1')
                @if ($ro || $featuredSlotsFull) disabled @endif
            >
            <label class="form-check-label" for="is_featured">
                Show this product on the home page
            </label>
        </div>
        <small class="text-muted d-block mt-1">
            Maximum {{ $maxFeaturedProducts }} featured products
            ({{ min($featuredCount, $maxFeaturedProducts) }}/{{ $maxFeaturedProducts }} used).
        </small>
        @if ($featuredSlotsFull)
            <small class="text-warning d-block mt-1">Limit reached — unfeature another product first.</small>
        @endif
        @error('is_featured')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
