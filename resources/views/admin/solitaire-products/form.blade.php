@php
    $metals = old('metals', $product->metals ?? []);

    $defaultDiamondCarats = [
        ['label' => '0.5', 'value' => '0.50'],
        ['label' => '0.7', 'value' => '0.70'],
        ['label' => '0.9', 'value' => '0.90'],
        ['label' => '1', 'value' => '1.00'],
    ];

    $submittedCarats = old('diamond_carats');
    $diamondCarats = is_array($submittedCarats)
        ? $submittedCarats
        : ($product->diamond_carats ?? []);

    $diamondCarats = collect($diamondCarats)
        ->map(function ($carat) {
            if (!is_array($carat)) {
                $carat = ['label' => $carat, 'value' => $carat];
            }

            $label = trim((string) ($carat['label'] ?? ''));
            $value = trim((string) ($carat['value'] ?? ($carat['carat'] ?? '')));

            if ($value === '') {
                $value = $label;
            }

            if ($label === '' && $value === '') {
                return null;
            }

            $numeric = str_replace(',', '.', $value);

            if (is_numeric($numeric) && (float) $numeric > 0) {
                $value = number_format((float) $numeric, 2, '.', '');
            }

            if ($label === '') {
                $label = rtrim(rtrim($value, '0'), '.');
            }

            return ['label' => $label, 'value' => $value];
        })
        ->filter()
        ->values()
        ->all();

    if ($diamondCarats === [] && is_array($product->variants ?? null)) {
        $diamondCarats = collect($product->variants)
            ->map(function ($variant) {
                $value = trim((string) ($variant['diamond_carat'] ?? ''));
                $numeric = str_replace(',', '.', $value);

                if ($value === '' || !is_numeric($numeric) || (float) $numeric <= 0) {
                    return null;
                }

                $value = number_format((float) $numeric, 2, '.', '');

                return [
                    'label' => rtrim(rtrim($value, '0'), '.'),
                    'value' => $value,
                ];
            })
            ->filter()
            ->unique('value')
            ->values()
            ->all();
    }

    if ($diamondCarats === []) {
        $diamondCarats = $defaultDiamondCarats;
    }

    $variants = old('variants', $product->variants ?? []);

    $galleryImages = $product->gallery_images ?? [];
    $metalImages = $product->metal_images ?? [];
@endphp

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix these errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


{{-- PRODUCT INFORMATION --}}
<div class="card mb-4">
    <div class="card-header">
        Product Information
    </div>

    <div class="card-body">
        <div class="mb-3">
            <label>Product Name</label>
            <input 
                type="text" 
                name="name" 
                class="form-control" 
                value="{{ old('name', $product->name) }}" 
                required
            >
        </div>

        <div class="mb-3">
            <label>Slug</label>
            <input 
                type="text" 
                name="slug" 
                class="form-control" 
                value="{{ old('slug', $product->slug) }}"
                placeholder="Leave empty to auto-generate"
            >
        </div>

        <div class="mb-3">
            <label>SKU</label>
            <input 
                type="text" 
                name="sku" 
                class="form-control" 
                value="{{ old('sku', $product->sku) }}"
            >
        </div>

        <div class="mb-3">
            <label>Tag Label</label>
            <input 
                type="text" 
                name="tag_label" 
                class="form-control" 
                value="{{ old('tag_label', $product->tag_label) }}" 
                placeholder="Lab Created"
            >
        </div>

        <div class="mb-3">
            <label>Currency</label>
            <input 
                type="text" 
                name="currency" 
                class="form-control" 
                value="{{ old('currency', $product->currency ?? 'PKR') }}"
            >
        </div>

        <div class="mb-3">
            <label>Short Description (Pakistan)</label>
            <textarea 
                name="short_description" 
                class="form-control" 
                rows="3"
            >{{ old('short_description', $product->short_description) }}</textarea>
        </div>

        <div class="border rounded p-3 mb-3" style="background:#f8f6f2;">
            <h6 class="mb-3">UAE / Emirati Arabic</h6>
            <div class="mb-3">
                <label>Product Name (Arabic)</label>
                <input type="text" name="uae_name" class="form-control" dir="rtl" value="{{ old('uae_name', $product->uae_name) }}" placeholder="خاتم سوليتير بيضاوي">
            </div>
            <div class="mb-3">
                <label>Tag Label (Arabic)</label>
                <input type="text" name="uae_tag_label" class="form-control" dir="rtl" value="{{ old('uae_tag_label', $product->uae_tag_label) }}" placeholder="ألماس مختبري">
            </div>
            <div class="mb-0">
                <label>Short Description (Arabic)</label>
                <textarea name="uae_short_description" class="form-control" dir="rtl" rows="3">{{ old('uae_short_description', $product->uae_short_description) }}</textarea>
            </div>
        </div>

        <div class="mb-3">
    <label>Shape</label>

    <select name="shape" class="form-control">
        <option value="">Select Shape</option>

        <option value="oval" {{ old('shape', $product->shape ?? '') == 'oval' ? 'selected' : '' }}>
            Oval
        </option>

        <option value="princess" {{ old('shape', $product->shape ?? '') == 'princess' ? 'selected' : '' }}>
            Princess
        </option>

        <option value="round" {{ old('shape', $product->shape ?? '') == 'round' ? 'selected' : '' }}>
            Round
        </option>
    </select>
    <small class="text-muted">On the product page, Oval, Round and Princess open the solitaire product saved with that shape. The shape of this product is the one selected by default.</small>
</div>

        <label>
            <input 
                type="checkbox" 
                name="status" 
                {{ old('status', $product->status ?? 1) ? 'checked' : '' }}
            >
            Active
        </label>
    </div>
</div>


@php
    $colorRows = old('diamond_colors', $product->diamondColorOptions());
    $clarityRows = old('diamond_clarities', $product->diamondClarityOptions());
@endphp

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Diamond Colors</span>
        <button type="button" class="btn btn-sm btn-primary" onclick="addColorRow()">Add Color</button>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3">Add your own colors. Edit a row to change it, or delete it. These are the choices on the product page.</p>
        <div id="colorRows">
            @foreach($colorRows as $index => $color)
                <div class="color-row border p-3 mb-3">
                    <div class="row align-items-end">
                        <div class="col-md-2 mb-2">
                            <label>Code</label>
                            <input type="text" name="diamond_colors[{{ $index }}][code]" class="form-control" value="{{ $color['code'] ?? '' }}" placeholder="G">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Title</label>
                            <input type="text" name="diamond_colors[{{ $index }}][title]" class="form-control" value="{{ $color['title'] ?? '' }}" placeholder="Rare White">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Note</label>
                            <input type="text" name="diamond_colors[{{ $index }}][note]" class="form-control" value="{{ $color['note'] ?? '' }}" placeholder="Near Colourless">
                        </div>
                        <div class="col-md-2 mb-2">
                            <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.color-row')">Delete</button>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Title (Arabic)</label>
                            <input type="text" name="diamond_colors[{{ $index }}][title_ar]" class="form-control" dir="rtl" value="{{ $color['title_ar'] ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label>Note (Arabic)</label>
                            <input type="text" name="diamond_colors[{{ $index }}][note_ar]" class="form-control" dir="rtl" value="{{ $color['note_ar'] ?? '' }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Diamond Clarities</span>
        <button type="button" class="btn btn-sm btn-primary" onclick="addClarityRow()">Add Clarity</button>
    </div>
    <div class="card-body">
        <p class="text-muted mb-3">Add your own clarities. Edit a row to change it, or delete it. These are the choices on the product page.</p>
        <div id="clarityRows">
            @foreach($clarityRows as $index => $clarity)
                <div class="clarity-row border p-3 mb-3">
                    <div class="row align-items-end">
                        <div class="col-md-2 mb-2">
                            <label>Code</label>
                            <input type="text" name="diamond_clarities[{{ $index }}][code]" class="form-control" value="{{ $clarity['code'] ?? '' }}" placeholder="VS1">
                        </div>
                        <div class="col-md-8 mb-2">
                            <label>Description</label>
                            <input type="text" name="diamond_clarities[{{ $index }}][note]" class="form-control" value="{{ $clarity['note'] ?? '' }}" placeholder="Very Small Inclusions 1">
                        </div>
                        <div class="col-md-2 mb-2">
                            <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.clarity-row')">Delete</button>
                        </div>
                        <div class="col-md-10 mb-2">
                            <label>Description (Arabic)</label>
                            <input type="text" name="diamond_clarities[{{ $index }}][note_ar]" class="form-control" dir="rtl" value="{{ $clarity['note_ar'] ?? '' }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- PRODUCT GALLERY IMAGES --}}
<div class="card mb-4">
    <div class="card-header">
        Product Gallery Images
    </div>

    <div class="card-body">

        <textarea 
            name="existing_gallery_images" 
            id="existingGalleryImagesInput" 
            style="display:none;"
        >@json($galleryImages)</textarea>

        <div id="existingGalleryImagesPreview" class="mb-3"></div>

        <label>Add New Gallery Images</label>
        <input 
            type="file" 
            name="gallery_images[]" 
            class="form-control" 
            multiple
        >
    </div>
</div>


{{-- METALS --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Metals</span>

        <button type="button" class="btn btn-sm btn-primary" onclick="addMetalRow()">
            Add Metal
        </button>
    </div>

    <div class="card-body">
        <div id="metalRows">

            @forelse($metals as $index => $metal)
                <div class="metal-row border p-3 mb-3">
                    <div class="row align-items-end">
                        <div class="col-md-2">
                            <label>Code</label>
                            <input 
                                type="text" 
                                name="metals[{{ $index }}][code]" 
                                class="form-control metal-code" 
                                value="{{ $metal['code'] ?? '' }}" 
                                placeholder="14k_white"
                            >
                        </div>

                        <div class="col-md-3">
                            <label>Name</label>
                            <input 
                                type="text" 
                                name="metals[{{ $index }}][name]" 
                                class="form-control" 
                                value="{{ $metal['name'] ?? '' }}" 
                                placeholder="14K White Gold"
                            >
                        </div>
                        <div class="col-md-3">
                            <label>Name (Arabic)</label>
                            <input
                                type="text"
                                name="metals[{{ $index }}][name_ar]"
                                class="form-control"
                                dir="rtl"
                                value="{{ $metal['name_ar'] ?? '' }}"
                                placeholder="ذهب أبيض عيار 14"
                            >
                        </div>

                        <div class="col-md-2">
                            <label>Short Label</label>
                            <input 
                                type="text" 
                                name="metals[{{ $index }}][short_label]" 
                                class="form-control" 
                                value="{{ $metal['short_label'] ?? '' }}" 
                                placeholder="14K"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Purity</label>
                            <input 
                                type="text" 
                                name="metals[{{ $index }}][purity]" 
                                class="form-control" 
                                value="{{ $metal['purity'] ?? '' }}" 
                                placeholder="14K"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Tone</label>
                            <input 
                                type="text" 
                                name="metals[{{ $index }}][tone]" 
                                class="form-control" 
                                value="{{ $metal['tone'] ?? '' }}" 
                                placeholder="white"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Color</label>
                            <input 
                                type="color" 
                                name="metals[{{ $index }}][hex_color]" 
                                class="form-control" 
                                value="{{ $metal['hex_color'] ?? '#c7c7c7' }}"
                            >
                        </div>

                        <div class="col-md-2">
                            <button 
                                type="button" 
                                class="btn btn-danger w-100" 
                                onclick="removeRow(this, '.metal-row')"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="metal-row border p-3 mb-3">
                    <div class="row align-items-end">
                        <div class="col-md-2">
                            <label>Code</label>
                            <input 
                                type="text" 
                                name="metals[0][code]" 
                                class="form-control metal-code" 
                                placeholder="14k_white"
                            >
                        </div>

                        <div class="col-md-3">
                            <label>Name</label>
                            <input 
                                type="text" 
                                name="metals[0][name]" 
                                class="form-control" 
                                placeholder="14K White Gold"
                            >
                        </div>

                        <div class="col-md-2">
                            <label>Short Label</label>
                            <input 
                                type="text" 
                                name="metals[0][short_label]" 
                                class="form-control" 
                                placeholder="14K"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Purity</label>
                            <input 
                                type="text" 
                                name="metals[0][purity]" 
                                class="form-control" 
                                placeholder="14K"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Tone</label>
                            <input 
                                type="text" 
                                name="metals[0][tone]" 
                                class="form-control" 
                                placeholder="white"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Color</label>
                            <input 
                                type="color" 
                                name="metals[0][hex_color]" 
                                class="form-control" 
                                value="#c7c7c7"
                            >
                        </div>

                        <div class="col-md-2">
                            <button 
                                type="button" 
                                class="btn btn-danger w-100" 
                                onclick="removeRow(this, '.metal-row')"
                            >
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            @endforelse

        </div>
    </div>
</div>


{{-- DIAMOND CARATS --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Diamond Carats</span>
        <button type="button" class="btn btn-sm btn-primary" onclick="addCaratRow()">
            Add Carat
        </button>
    </div>

    <div class="card-body">
        <p class="text-muted mb-3">
            These carats are required before the variant price matrix can be built. Use the value as the carat, for example 0.50.
        </p>
        <div id="caratRows">
            @foreach($diamondCarats as $index => $carat)
                <div class="row mb-2 align-items-end carat-row">
                    <div class="col-md-3">
                        <label>Label</label>
                        <input 
                            type="text" 
                            name="diamond_carats[{{ $index }}][label]" 
                            class="form-control" 
                            value="{{ $carat['label'] ?? '' }}" 
                            placeholder="0.50"
                        >
                    </div>

                    <div class="col-md-3">
                        <label>Value</label>
                        <input 
                            type="text" 
                            name="diamond_carats[{{ $index }}][value]" 
                            class="form-control carat-value" 
                            value="{{ $carat['value'] ?? '' }}" 
                            placeholder="0.50"
                        >
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.carat-row')">
                            Remove
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>


{{-- METAL IMAGES / 360 FRAMES --}}
<div class="card mb-4">
    <div class="card-header">
        Metal Images / 360 Frames
    </div>

    <div class="card-body">

        <textarea 
            name="existing_metal_images" 
            id="existingMetalImagesInput" 
            style="display:none;"
        >@json($metalImages)</textarea>

        <div id="existingMetalImagesPreview"></div>

        <p class="text-muted">
            Add new metal images and manual 360 frames using metal code. Select the generated frame folder, or select all frame images inside it.
            Frames are saved in filename order and renamed to frame_001, frame_002, etc.
            Or upload the frame folder by FTP/cPanel and enter its public folder path plus frame count.
            Example: <strong>14k_white</strong>
        </p>

        <div id="metalImageRows">
            <div class="row mb-3 metal-image-row">
                <div class="col-md-2">
                    <input 
                        type="text" 
                        name="metal_image_codes[0]" 
                        class="form-control" 
                        placeholder="Metal Code e.g. 14k_white"
                    >
                </div>

                <div class="col-md-3">
                    <label class="small text-muted mb-1">Images</label>
                    <input 
                        type="file" 
                        name="metal_image_files[0][]" 
                        class="form-control" 
                        multiple
                    >
                </div>

                <div class="col-md-3">
                    <label class="small text-muted mb-1">Upload 360 Frame Folder</label>
                    <input 
                        type="file" 
                        name="metal_frame_files[0][]" 
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        webkitdirectory
                        directory
                    >
                </div>

                <div class="col-md-2">
                    <label class="small text-muted mb-1">Manual Frame Folder</label>
                    <input
                        type="text"
                        name="metal_frame_folders[0]"
                        class="form-control"
                        placeholder="uploads/solitaire-products/metals/14k_white/frames/set1"
                    >
                </div>

                <div class="col-md-1">
                    <label class="small text-muted mb-1">Count</label>
                    <input
                        type="number"
                        min="1"
                        name="metal_frame_counts[0]"
                        class="form-control"
                        placeholder="36"
                    >
                </div>

                <div class="col-md-1">
                    <label class="small text-muted mb-1">Ext</label>
                    <select name="metal_frame_extensions[0]" class="form-control">
                        <option value="jpg">jpg</option>
                        <option value="jpeg">jpeg</option>
                        <option value="png">png</option>
                        <option value="webp">webp</option>
                    </select>
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button 
                        type="button" 
                        class="btn btn-danger" 
                        onclick="removeRow(this, '.metal-image-row')"
                    >
                        Remove
                    </button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-sm btn-primary" onclick="addMetalImageRow()">
            Add More Metal Media
        </button>
    </div>
</div>


@php
    /*
        Complete Variant Matrix:
        Metals × Diamond Carats

        Existing saved variants keep their prices.
        Missing combinations show empty fields.
    */

    $formMetals = old('metals', $product->metals ?? []);
    $formCarats = $diamondCarats;

    $savedVariants = old('variants', $product->variants ?? []);

    $variantMap = [];

    foreach ($savedVariants as $variant) {
        $metalCode = $variant['metal_code'] ?? '';
        $caratValue = $variant['diamond_carat'] ?? '';

        if ($metalCode && $caratValue) {
            $key = $metalCode . '|' . number_format((float) $caratValue, 2, '.', '');
            $variantMap[$key] = $variant;
        }
    }

    $matrixVariants = [];

    foreach ($formMetals as $metal) {
        $metalCode = $metal['code'] ?? '';

        if (!$metalCode) {
            continue;
        }

        foreach ($formCarats as $carat) {
            $caratValue = $carat['value'] ?? '';

            if (!$caratValue) {
                continue;
            }

            $formattedCarat = number_format((float) $caratValue, 2, '.', '');
            $key = $metalCode . '|' . $formattedCarat;

            $matrixVariants[] = $variantMap[$key] ?? [
                'metal_code' => $metalCode,
                'diamond_carat' => $formattedCarat,
                'variant_sku' => '',
                'old_price' => '',
                'price' => '',
                'discount_percent' => '',
                'stock' => 0,
                'is_default' => false,
                'status' => true,
            ];
        }
    }
@endphp


{{-- VARIANTS PRICES --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Variants Prices</span>

        <button type="button" class="btn btn-sm btn-primary" onclick="buildVariants()">
            Build Variant Matrix
        </button>
    </div>

    <div class="card-body">

        <div class="alert alert-info">
            Existing variant prices will remain. Missing metal + carat combinations will show as empty fields.
        </div>

        <div id="variantRows">

            @foreach($matrixVariants as $index => $variant)

                <div class="variant-row border p-3 mb-3">
                    <div class="row align-items-end">

                        <div class="col-md-2">
                            <label>Metal Code</label>
                            <input 
                                type="text" 
                                name="variants[{{ $index }}][metal_code]" 
                                class="form-control variant-metal-code" 
                                value="{{ $variant['metal_code'] ?? '' }}"
                                readonly
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Carat</label>
                            <input 
                                type="text" 
                                name="variants[{{ $index }}][diamond_carat]" 
                                class="form-control variant-carat" 
                                value="{{ $variant['diamond_carat'] ?? '' }}"
                                readonly
                            >
                        </div>

                        <div class="col-md-2">
                            <label>SKU</label>
                            <input 
                                type="text" 
                                name="variants[{{ $index }}][variant_sku]" 
                                class="form-control" 
                                value="{{ $variant['variant_sku'] ?? '' }}"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Old Price</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                name="variants[{{ $index }}][old_price]" 
                                class="form-control" 
                                value="{{ $variant['old_price'] ?? '' }}"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Price PKR</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                name="variants[{{ $index }}][price]" 
                                class="form-control" 
                                value="{{ $variant['price'] ?? '' }}"
                            >
                        </div>
                        <div class="col-md-1">
                            <label>Old AED</label>
                            <input
                                type="number"
                                step="0.01"
                                name="variants[{{ $index }}][old_price_aed]"
                                class="form-control"
                                value="{{ $variant['old_price_aed'] ?? '' }}"
                            >
                        </div>
                        <div class="col-md-1">
                            <label>Price AED</label>
                            <input
                                type="number"
                                step="0.01"
                                name="variants[{{ $index }}][price_aed]"
                                class="form-control"
                                value="{{ $variant['price_aed'] ?? '' }}"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Discount</label>
                            <input 
                                type="number" 
                                name="variants[{{ $index }}][discount_percent]" 
                                class="form-control" 
                                value="{{ $variant['discount_percent'] ?? '' }}"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Stock</label>
                            <input 
                                type="number" 
                                name="variants[{{ $index }}][stock]" 
                                class="form-control" 
                                value="{{ $variant['stock'] ?? 0 }}"
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Default</label><br>
                            <input 
                                type="checkbox" 
                                name="variants[{{ $index }}][is_default]" 
                                value="1" 
                                {{ !empty($variant['is_default']) ? 'checked' : '' }}
                            >
                        </div>

                        <div class="col-md-1">
                            <label>Status</label><br>
                            <input 
                                type="checkbox" 
                                name="variants[{{ $index }}][status]" 
                                value="1" 
                                {{ !isset($variant['status']) || !empty($variant['status']) ? 'checked' : '' }}
                            >
                        </div>

                        <div class="col-md-1">
                            <button 
                                type="button" 
                                class="btn btn-danger w-100" 
                                onclick="removeRow(this, '.variant-row')"
                            >
                                X
                            </button>
                        </div>

                    </div>
                </div>

            @endforeach

        </div>
    </div>
</div>


{{-- DEFAULT SELECTION --}}
<div class="card mb-4">
    <div class="card-header">
        Default Selection
    </div>

    <div class="card-body">
        <div class="mb-3">
            <label>Default Metal Code</label>
            <input 
                type="text" 
                name="default_metal_code" 
                class="form-control" 
                value="{{ old('default_metal_code', $product->default_metal_code) }}" 
                placeholder="14k_white"
            >
        </div>

        <div class="mb-3">
            <label>Default Diamond Carat</label>
            <input 
                type="text" 
                name="default_diamond_carat" 
                class="form-control" 
                value="{{ old('default_diamond_carat', $product->default_diamond_carat) }}" 
                placeholder="0.50"
            >
        </div>
    </div>
</div>


<script>
let metalIndex = {{ count($metals) ?: 1 }};
let variantIndex = {{ count($variants) ?: 0 }};
let metalImageIndex = 1;
let caratIndex = {{ count($diamondCarats) }};

let existingGalleryImages = @json(array_values($galleryImages));
let existingMetalImages = @json(array_values($metalImages));

function cleanMetalCode(code) {
    return String(code || '')
        .trim()
        .toLowerCase()
        .replace(/\s+/g, '_')
        .replace(/[^a-z0-9_]/g, '');
}
function normalizeCarat(value) {
    var text = String(value == null ? '' : value).trim().replace(/,/g, '.');

    if (!text) {
        return '';
    }

    var number = Number(text);

    if (isNaN(number)) {
        return text;
    }

    if (number <= 0) {
        return '';
    }

    return number.toFixed(2);
}

function addCaratRow() {
    document.getElementById('caratRows').insertAdjacentHTML('beforeend', `
        <div class="row mb-2 align-items-end carat-row">
            <div class="col-md-3">
                <label>Label</label>
                <input type="text" name="diamond_carats[${caratIndex}][label]" class="form-control" placeholder="0.50">
            </div>
            <div class="col-md-3">
                <label>Value</label>
                <input type="text" name="diamond_carats[${caratIndex}][value]" class="form-control carat-value" placeholder="0.50">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.carat-row')">Remove</button>
            </div>
        </div>
    `);
    caratIndex++;
}

function escapeHtml(value) {
    return String(value || '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');
}

function escapeAttr(value) {
    return escapeHtml(value);
}

function imageUrl(path) {
    if (!path) return '';

    if (String(path).startsWith('http') || String(path).startsWith('/')) {
        return path;
    }

    return '/' + path;
}

let colorIndex = {{ count($colorRows) }};
let clarityIndex = {{ count($clarityRows) }};

function addColorRow() {
    document.getElementById('colorRows').insertAdjacentHTML('beforeend', `
        <div class="color-row border p-3 mb-3">
            <div class="row align-items-end">
                <div class="col-md-2 mb-2">
                    <label>Code</label>
                    <input type="text" name="diamond_colors[${colorIndex}][code]" class="form-control" placeholder="G">
                </div>
                <div class="col-md-4 mb-2">
                    <label>Title</label>
                    <input type="text" name="diamond_colors[${colorIndex}][title]" class="form-control" placeholder="Rare White">
                </div>
                <div class="col-md-4 mb-2">
                    <label>Note</label>
                    <input type="text" name="diamond_colors[${colorIndex}][note]" class="form-control" placeholder="Near Colourless">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.color-row')">Delete</button>
                </div>
                <div class="col-md-6 mb-2">
                    <label>Title (Arabic)</label>
                    <input type="text" name="diamond_colors[${colorIndex}][title_ar]" class="form-control" dir="rtl">
                </div>
                <div class="col-md-6 mb-2">
                    <label>Note (Arabic)</label>
                    <input type="text" name="diamond_colors[${colorIndex}][note_ar]" class="form-control" dir="rtl">
                </div>
            </div>
        </div>
    `);
    colorIndex++;
}

function addClarityRow() {
    document.getElementById('clarityRows').insertAdjacentHTML('beforeend', `
        <div class="clarity-row border p-3 mb-3">
            <div class="row align-items-end">
                <div class="col-md-2 mb-2">
                    <label>Code</label>
                    <input type="text" name="diamond_clarities[${clarityIndex}][code]" class="form-control" placeholder="VS1">
                </div>
                <div class="col-md-8 mb-2">
                    <label>Description</label>
                    <input type="text" name="diamond_clarities[${clarityIndex}][note]" class="form-control" placeholder="Very Small Inclusions 1">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.clarity-row')">Delete</button>
                </div>
                <div class="col-md-10 mb-2">
                    <label>Description (Arabic)</label>
                    <input type="text" name="diamond_clarities[${clarityIndex}][note_ar]" class="form-control" dir="rtl">
                </div>
            </div>
        </div>
    `);
    clarityIndex++;
}

function removeRow(button, selector) {
    var row = button.closest(selector);

    if (row) {
        row.remove();

        if (selector === '.variant-row') {
            refreshVariantIndexes();
        }
    }
}
function refreshVariantIndexes() {
    document.querySelectorAll('.variant-row').forEach(function (row, index) {
        row.querySelectorAll('input').forEach(function (input) {
            input.name = input.name.replace(/variants\[\d+\]/, 'variants[' + index + ']');
        });
    });

    variantIndex = document.querySelectorAll('.variant-row').length;
}

function getCurrentVariantValues() {
    var values = {};

    document.querySelectorAll('.variant-row').forEach(function (row) {
        var metalCode = row.querySelector('[name*="[metal_code]"]')?.value || '';
        var carat = row.querySelector('[name*="[diamond_carat]"]')?.value || '';

        metalCode = cleanMetalCode(metalCode);
        carat = normalizeCarat(carat);

        if (!metalCode || !carat) return;

        var key = metalCode + '|' + carat;

        values[key] = {
            metal_code: metalCode,
            diamond_carat: carat,
            variant_sku: row.querySelector('[name*="[variant_sku]"]')?.value || '',
            old_price: row.querySelector('[name*="[old_price]"]:not([name*="_aed"])')?.value || '',
            price: row.querySelector('[name*="[price]"]:not([name*="_aed"])')?.value || '',
            old_price_aed: row.querySelector('[name*="[old_price_aed]"]')?.value || '',
            price_aed: row.querySelector('[name*="[price_aed]"]')?.value || '',
            discount_percent: row.querySelector('[name*="[discount_percent]"]')?.value || '',
            stock: row.querySelector('[name*="[stock]"]')?.value || 0,
            is_default: row.querySelector('[name*="[is_default]"]')?.checked || false,
            status: row.querySelector('[name*="[status]"]')?.checked || false
        };
    });

    return values;
}

function buildVariantRow(index, variant) {
    return `
        <div class="variant-row border p-3 mb-3">
            <div class="row align-items-end">

                <div class="col-md-2">
                    <label>Metal Code</label>
                    <input 
                        type="text" 
                        name="variants[${index}][metal_code]" 
                        class="form-control variant-metal-code" 
                        value="${escapeAttr(variant.metal_code)}"
                        readonly
                    >
                </div>

                <div class="col-md-1">
                    <label>Carat</label>
                    <input 
                        type="text" 
                        name="variants[${index}][diamond_carat]" 
                        class="form-control variant-carat" 
                        value="${escapeAttr(variant.diamond_carat)}"
                        readonly
                    >
                </div>

                <div class="col-md-2">
                    <label>SKU</label>
                    <input 
                        type="text" 
                        name="variants[${index}][variant_sku]" 
                        class="form-control" 
                        value="${escapeAttr(variant.variant_sku)}"
                    >
                </div>

                <div class="col-md-1">
                    <label>Old Price</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="variants[${index}][old_price]" 
                        class="form-control" 
                        value="${escapeAttr(variant.old_price)}"
                    >
                </div>

                <div class="col-md-1">
                    <label>Price PKR</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="variants[${index}][price]" 
                        class="form-control" 
                        value="${escapeAttr(variant.price)}"
                    >
                </div>
                <div class="col-md-1">
                    <label>Old AED</label>
                    <input type="number" step="0.01" name="variants[${index}][old_price_aed]" class="form-control" value="${escapeAttr(variant.old_price_aed || '')}">
                </div>
                <div class="col-md-1">
                    <label>Price AED</label>
                    <input type="number" step="0.01" name="variants[${index}][price_aed]" class="form-control" value="${escapeAttr(variant.price_aed || '')}">
                </div>

                <div class="col-md-1">
                    <label>Discount</label>
                    <input 
                        type="number" 
                        name="variants[${index}][discount_percent]" 
                        class="form-control" 
                        value="${escapeAttr(variant.discount_percent)}"
                    >
                </div>

                <div class="col-md-1">
                    <label>Stock</label>
                    <input 
                        type="number" 
                        name="variants[${index}][stock]" 
                        class="form-control" 
                        value="${escapeAttr(variant.stock || 0)}"
                    >
                </div>

                <div class="col-md-1">
                    <label>Default</label><br>
                    <input 
                        type="checkbox" 
                        name="variants[${index}][is_default]" 
                        value="1" 
                        ${variant.is_default ? 'checked' : ''}
                    >
                </div>

                <div class="col-md-1">
                    <label>Status</label><br>
                    <input 
                        type="checkbox" 
                        name="variants[${index}][status]" 
                        value="1" 
                        ${variant.status ? 'checked' : ''}
                    >
                </div>

                <div class="col-md-1">
                    <button 
                        type="button" 
                        class="btn btn-danger w-100" 
                        onclick="removeRow(this, '.variant-row')"
                    >
                        X
                    </button>
                </div>

            </div>
        </div>
    `;
}

function syncExistingGalleryImages() {
    let input = document.getElementById('existingGalleryImagesInput');

    if (input) {
        input.value = JSON.stringify(existingGalleryImages);
    }
}

function syncExistingMetalImages() {
    let input = document.getElementById('existingMetalImagesInput');

    if (input) {
        input.value = JSON.stringify(existingMetalImages);
    }
}

function prepareMetalImageInputs() {
    syncExistingGalleryImages();
    syncExistingMetalImages();

    return true;
}

function renderExistingGalleryImages() {
    let container = document.getElementById('existingGalleryImagesPreview');

    if (!container) return;

    if (!existingGalleryImages.length) {
        container.innerHTML = `<div class="alert alert-danger">No gallery images stored yet.</div>`;
        syncExistingGalleryImages();
        return;
    }

    let html = `<div class="alert alert-success">Gallery images are stored.</div>`;
    html += `<div class="d-flex flex-wrap gap-2">`;

    existingGalleryImages.forEach(function (image) {
        html += `
            <div class="position-relative" style="width:90px;">
                <button 
                    type="button" 
                    class="btn btn-sm btn-danger remove-gallery-image"
                    data-image-path="${escapeHtml(image.image_path)}"
                    style="position:absolute;top:-8px;right:-8px;border-radius:50%;width:24px;height:24px;padding:0;z-index:2;"
                >
                    ×
                </button>

                <img 
                    src="${imageUrl(escapeHtml(image.image_path))}" 
                    width="90" 
                    height="90" 
                    style="object-fit:cover;border:1px solid #ddd;"
                >
            </div>
        `;
    });

    html += `</div>`;

    container.innerHTML = html;
    syncExistingGalleryImages();
}

function renderExistingMetalImages() {
    let container = document.getElementById('existingMetalImagesPreview');

    if (!container) return;

    if (!existingMetalImages.length) {
        container.innerHTML = `<div class="alert alert-danger">No metal images stored yet.</div>`;
        syncExistingMetalImages();
        return;
    }

    let html = `<div class="alert alert-success">Metal images are stored.</div>`;

    existingMetalImages.forEach(function (group) {
        html += `
            <div class="border p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Metal Code: ${escapeHtml(group.metal_code)}</h6>

                    <button 
                        type="button" 
                        class="btn btn-sm btn-danger remove-metal-group"
                        data-metal-code="${escapeHtml(group.metal_code)}"
                    >
                        Remove Group
                    </button>
                </div>

                <div class="d-flex flex-wrap gap-2">
        `;

        group.images = (group.images || []).slice().sort(function (a, b) {
            return Number(a.sort_order || 0) - Number(b.sort_order || 0);
        });

        group.images.forEach(function (image, imageIndex) {
            html += `
                <div
                    class="position-relative border p-1 metal-image-sort-item"
                    style="width:112px;cursor:grab;"
                    draggable="true"
                    data-metal-code="${escapeHtml(group.metal_code)}"
                    data-image-index="${imageIndex}"
                    data-image-path="${escapeHtml(image.image_path)}"
                >
                    <button 
                        type="button" 
                        class="btn btn-sm btn-danger remove-metal-image"
                        data-metal-code="${escapeHtml(group.metal_code)}"
                        data-image-path="${escapeHtml(image.image_path)}"
                        style="position:absolute;top:-8px;right:-8px;border-radius:50%;width:24px;height:24px;padding:0;z-index:2;"
                    >
                        ×
                    </button>

                    <img 
                        src="${imageUrl(escapeHtml(image.image_path))}" 
                        width="100" 
                        height="90" 
                        style="object-fit:cover;border:1px solid #ddd;"
                    >

                    <small class="d-block text-center text-muted mt-1">
                        Drag #${imageIndex + 1}
                    </small>
                </div>
            `;
        });

        if (group.frames && group.frames.frame_count) {
            html += `
                <div class="w-100 mt-3">
                    <div class="alert alert-info mb-2 d-flex justify-content-between align-items-center">
                        <span>360 frames stored: ${escapeHtml(group.frames.frame_count)} frames</span>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger remove-metal-frames"
                            data-metal-code="${escapeHtml(group.metal_code)}"
                        >
                            Remove Frames
                        </button>
                    </div>

                    ${group.frames.first_frame ? `
                        <img 
                            src="${imageUrl(escapeHtml(group.frames.first_frame))}" 
                            width="120" 
                            height="120" 
                            style="object-fit:cover;border:1px solid #ddd;"
                        >
                    ` : ''}
                </div>
            `;
        }

        html += `
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    syncExistingMetalImages();
}

document.addEventListener('click', function (event) {

    if (event.target.classList.contains('remove-gallery-image')) {
        let imagePath = event.target.dataset.imagePath;

        existingGalleryImages = existingGalleryImages.filter(function (image) {
            return image.image_path !== imagePath;
        });

        renderExistingGalleryImages();
    }

    if (event.target.classList.contains('remove-metal-image')) {
        let metalCode = event.target.dataset.metalCode;
        let imagePath = event.target.dataset.imagePath;

        existingMetalImages = existingMetalImages
            .map(function (group) {
                if (group.metal_code === metalCode) {
                    group.images = (group.images || []).filter(function (image) {
                        return image.image_path !== imagePath;
                    });
                }

                return group;
            })
            .filter(function (group) {
                return (group.images || []).length > 0 || !!group.frames;
            });

        renderExistingMetalImages();
    }

    if (event.target.classList.contains('remove-metal-group')) {
        let metalCode = event.target.dataset.metalCode;

        existingMetalImages = existingMetalImages.filter(function (group) {
            return group.metal_code !== metalCode;
        });

        renderExistingMetalImages();
    }

    if (event.target.classList.contains('remove-metal-frames')) {
        let metalCode = event.target.dataset.metalCode;

        existingMetalImages = existingMetalImages
            .map(function (group) {
                if (group.metal_code === metalCode) {
                    delete group.frames;
                    delete group.video;
                }

                return group;
            })
            .filter(function (group) {
                return (group.images || []).length > 0 || !!group.frames;
            });

        renderExistingMetalImages();
    }
});

document.addEventListener('dragstart', function (event) {
    let item = event.target.closest('.metal-image-sort-item');

    if (!item) return;

    item.classList.add('opacity-50');

    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', JSON.stringify({
        metalCode: item.dataset.metalCode,
        imageIndex: Number(item.dataset.imageIndex)
    }));
});

document.addEventListener('dragend', function (event) {
    let item = event.target.closest('.metal-image-sort-item');

    if (item) {
        item.classList.remove('opacity-50');
    }
});

document.addEventListener('dragover', function (event) {
    let item = event.target.closest('.metal-image-sort-item');

    if (!item) return;

    event.preventDefault();
    event.dataTransfer.dropEffect = 'move';
});

document.addEventListener('drop', function (event) {
    let targetItem = event.target.closest('.metal-image-sort-item');

    if (!targetItem) return;

    event.preventDefault();

    let dragData;

    try {
        dragData = JSON.parse(event.dataTransfer.getData('text/plain') || '{}');
    } catch (error) {
        return;
    }

    let metalCode = dragData.metalCode;
    let fromIndex = Number(dragData.imageIndex);
    let toIndex = Number(targetItem.dataset.imageIndex);

    if (!metalCode || targetItem.dataset.metalCode !== metalCode || fromIndex === toIndex) {
        return;
    }

    existingMetalImages = existingMetalImages.map(function (group) {
        if (group.metal_code !== metalCode) {
            return group;
        }

        let images = group.images || [];
        let movedImage = images.splice(fromIndex, 1)[0];

        if (!movedImage) {
            return group;
        }

        images.splice(toIndex, 0, movedImage);

        group.images = images.map(function (image, index) {
            image.sort_order = index + 1;
            return image;
        });

        return group;
    });

    renderExistingMetalImages();
});

function addMetalRow() {
    let html = `
        <div class="metal-row border p-3 mb-3">
            <div class="row align-items-end">
                <div class="col-md-2">
                    <label>Code</label>
                    <input type="text" name="metals[${metalIndex}][code]" class="form-control metal-code" placeholder="14k_white">
                </div>

                <div class="col-md-3">
                    <label>Name</label>
                    <input type="text" name="metals[${metalIndex}][name]" class="form-control" placeholder="14K White Gold">
                </div>
                <div class="col-md-3">
                    <label>Name (Arabic)</label>
                    <input type="text" name="metals[${metalIndex}][name_ar]" class="form-control" dir="rtl" placeholder="ذهب أبيض عيار 14">
                </div>

                <div class="col-md-2">
                    <label>Short Label</label>
                    <input type="text" name="metals[${metalIndex}][short_label]" class="form-control" placeholder="14K">
                </div>

                <div class="col-md-1">
                    <label>Purity</label>
                    <input type="text" name="metals[${metalIndex}][purity]" class="form-control" placeholder="14K">
                </div>

                <div class="col-md-1">
                    <label>Tone</label>
                    <input type="text" name="metals[${metalIndex}][tone]" class="form-control" placeholder="white">
                </div>

                <div class="col-md-1">
                    <label>Color</label>
                    <input type="color" name="metals[${metalIndex}][hex_color]" class="form-control" value="#c7c7c7">
                </div>

                <div class="col-md-2">
                    <button type="button" class="btn btn-danger w-100" onclick="removeRow(this, '.metal-row')">
                        Remove
                    </button>
                </div>
            </div>
        </div>
    `;

    document.getElementById('metalRows').insertAdjacentHTML('beforeend', html);
    metalIndex++;
}

function addMetalImageRow() {
    let html = `
        <div class="row mb-3 metal-image-row">
            <div class="col-md-2">
                <input 
                    type="text" 
                    name="metal_image_codes[${metalImageIndex}]" 
                    class="form-control" 
                    placeholder="Metal Code e.g. 14k_white"
                >
            </div>

            <div class="col-md-3">
                <label class="small text-muted mb-1">Images</label>
                <input 
                    type="file" 
                    name="metal_image_files[${metalImageIndex}][]" 
                    class="form-control" 
                    multiple
                >
            </div>

            <div class="col-md-3">
                <label class="small text-muted mb-1">Upload 360 Frame Folder</label>
                <input 
                    type="file" 
                    name="metal_frame_files[${metalImageIndex}][]" 
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    webkitdirectory
                    directory
                >
            </div>

            <div class="col-md-2">
                <label class="small text-muted mb-1">Manual Frame Folder</label>
                <input
                    type="text"
                    name="metal_frame_folders[${metalImageIndex}]"
                    class="form-control"
                    placeholder="uploads/solitaire-products/metals/14k_white/frames/set1"
                >
            </div>

            <div class="col-md-1">
                <label class="small text-muted mb-1">Count</label>
                <input
                    type="number"
                    min="1"
                    name="metal_frame_counts[${metalImageIndex}]"
                    class="form-control"
                    placeholder="36"
                >
            </div>

            <div class="col-md-1">
                <label class="small text-muted mb-1">Ext</label>
                <select name="metal_frame_extensions[${metalImageIndex}]" class="form-control">
                    <option value="jpg">jpg</option>
                    <option value="jpeg">jpeg</option>
                    <option value="png">png</option>
                    <option value="webp">webp</option>
                </select>
            </div>

            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger" onclick="removeRow(this, '.metal-image-row')">
                    Remove
                </button>
            </div>
        </div>
    `;

    document.getElementById('metalImageRows').insertAdjacentHTML('beforeend', html);
    metalImageIndex++;
}



function buildVariants() {
    var existingValues = getCurrentVariantValues();

    var metalsArray = [];
    var caratsArray = [];

    document.querySelectorAll('.metal-code').forEach(function (input) {
        var code = cleanMetalCode(input.value);

        if (code && !metalsArray.includes(code)) {
            metalsArray.push(code);
        }
    });

    document.querySelectorAll('.carat-row').forEach(function (row) {
        var valueInput = row.querySelector('.carat-value');
        var labelInput = row.querySelector('[name*="[label]"]');
        var value = normalizeCarat(valueInput ? valueInput.value : '');

        if (!value) {
            value = normalizeCarat(labelInput ? labelInput.value : '');
        }

        if (value && valueInput && !normalizeCarat(valueInput.value)) {
            valueInput.value = value;
        }

        if (value && !caratsArray.includes(value)) {
            caratsArray.push(value);
        }
    });

    if (!caratsArray.length) {
        document.querySelectorAll('.variant-carat').forEach(function (input) {
            var value = normalizeCarat(input.value);

            if (value && !caratsArray.includes(value)) {
                caratsArray.push(value);
            }
        });
    }

    if (!metalsArray.length) {
        alert('Please add metals first.');
        return;
    }

    if (!caratsArray.length) {
        alert('Please add diamond carats first.');
        return;
    }

    var container = document.getElementById('variantRows');
    var html = '';
    var index = 0;

    metalsArray.forEach(function (metalCode) {
        caratsArray.forEach(function (carat) {
            var key = metalCode + '|' + carat;

            var variant = existingValues[key] || {
                metal_code: metalCode,
                diamond_carat: carat,
                variant_sku: '',
                old_price: '',
                price: '',
                discount_percent: '',
                stock: 0,
                is_default: false,
                status: true
            };

            html += buildVariantRow(index, variant);
            index++;
        });
    });

    container.innerHTML = html;
    variantIndex = index;
}

document.addEventListener('DOMContentLoaded', function () {
    renderExistingGalleryImages();
    renderExistingMetalImages();
});
</script>
