@php
    $product = $product ?? null;
    $selectedCategory = old('category_id', $product->category_id ?? '');
    $selectedSubcategory = old('sub_category_id', $product->sub_category_id ?? '');
    $selectedTernary = old('ternary_category_id', $product->ternary_category_id ?? '');
@endphp
<div class="row g-3">
    <div class="col-lg-8">
        <div class="mb-2">
            <label class="form-label">Product title <span class="text-danger">*</span></label>
            <input type="text" name="product_title" id="product_title" class="form-control @error('product_title') is-invalid @enderror" value="{{ old('product_title', $product->product_title ?? '') }}" required>
        </div>
        <div class="mb-2">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" value="{{ old('slug', $product->slug ?? '') }}">
            <div class="form-text">Leave blank to generate it from the title. The public URL is /product-detail/{slug}.</div>
        </div>
        <div class="mb-2">
            <label class="form-label">SKU <span class="text-danger">*</span></label>
            <input type="text" name="sku_id" class="form-control @error('sku_id') is-invalid @enderror" value="{{ old('sku_id', $product->sku_id ?? '') }}" required>
        </div>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label">Category <span class="text-danger">*</span></label>
                <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">Select category</option>
                    @foreach($categories->where('status', 1) as $category)
                        <option value="{{ $category->id }}" data-kind="{{ \App\Support\CatalogueAssignment::kind($category->name) }}" @selected((string) $selectedCategory === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-2" id="subcategory-wrap">
                <label class="form-label">Subcategory <span class="text-danger" id="subcategory-required">*</span></label>
                <select name="sub_category_id" id="sub_category_id" class="form-select @error('sub_category_id') is-invalid @enderror">
                    <option value="">Select subcategory</option>
                </select>
                @error('sub_category_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 mb-2" id="ternary-wrap">
                <label class="form-label">Ternary category</label>
                <select name="ternary_category_id" id="ternary_category_id" class="form-select @error('ternary_category_id') is-invalid @enderror">
                    <option value="">None</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label">Regular price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="actual_price" class="form-control @error('actual_price') is-invalid @enderror" value="{{ old('actual_price', $product->actual_price ?? '') }}" required>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label">Selling price <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="discounted_price" class="form-control @error('discounted_price') is-invalid @enderror" value="{{ old('discounted_price', $product->discounted_price ?? '') }}" required>
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label">Discount</label>
                <input type="text" class="form-control" value="{{ $product ? $product->discount_rate.'%' : 'Calculated on save' }}" disabled>
            </div>
        </div>
        <div class="row">
            <div class="col-md-3 mb-2"><label class="form-label">Length</label><input name="length" class="form-control" value="{{ old('length', $product->length ?? '') }}"></div>
            <div class="col-md-3 mb-2"><label class="form-label">Width</label><input name="width" class="form-control" value="{{ old('width', $product->width ?? '') }}"></div>
            <div class="col-md-3 mb-2"><label class="form-label">Height</label><input name="height" class="form-control" value="{{ old('height', $product->height ?? '') }}"></div>
            <div class="col-md-3 mb-2"><label class="form-label">Unit</label><input name="m_unit" class="form-control" value="{{ old('m_unit', $product->m_unit ?? '') }}"></div>
            <div class="col-md-3 mb-2"><label class="form-label">GST %</label><input name="gst_rate" type="number" step="0.01" min="0" max="100" class="form-control @error('gst_rate') is-invalid @enderror" value="{{ old('gst_rate', $product->gst_rate ?? '') }}"></div>
            <div class="col-md-3 mb-2"><label class="form-label">HSN number</label><input name="hsn_number" class="form-control @error('hsn_number') is-invalid @enderror" value="{{ old('hsn_number', $product->hsn_number ?? '') }}" maxlength="16"></div>
        </div>
        <div class="mb-2">
            <label class="form-label">Product information</label>
            <textarea name="product_information" id="product_information" class="form-control @error('product_information') is-invalid @enderror" rows="6">{{ old('product_information', $product->product_information ?? '') }}</textarea>
        </div>
        <div class="mb-2">
            <label class="form-label">Highlights</label>
            <textarea name="product_highlights" id="product_highlights" class="form-control" rows="4">{{ old('product_highlights', $product->product_highlights ?? '') }}</textarea>
        </div>
        <div class="mb-2">
            <label class="form-label">Description <span class="text-danger">*</span></label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="8">{{ old('description', $product->description ?? '') }}</textarea>
        </div>
        <h6 class="mt-3">SEO</h6>
        <div class="mb-2"><label class="form-label">Meta title</label><input name="meta_title" class="form-control" value="{{ old('meta_title', $product->meta_title ?? '') }}" maxlength="255"></div>
        <div class="mb-2"><label class="form-label">Meta keywords</label><input name="meta_keywords" class="form-control" value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}" maxlength="255"></div>
        <div class="mb-2"><label class="form-label">Meta description</label><textarea name="meta_description" class="form-control" rows="3" maxlength="500">{{ old('meta_description', $product->meta_description ?? '') }}</textarea></div>
    </div>
    <div class="col-lg-4">
        <div class="mb-2">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="1" @selected(old('status', $product->status ?? 1) == 1)>Active</option>
                <option value="0" @selected(old('status', $product->status ?? 1) == 0)>Inactive</option>
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">Featured</label>
            <select name="featured_item" class="form-select">
                <option value="0" @selected(old('featured_item', $product->featured_item ?? 0) == 0)>No</option>
                <option value="1" @selected(old('featured_item', $product->featured_item ?? 0) == 1)>Yes</option>
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">Cash on delivery</label>
            <select name="cod_available" class="form-select">
                <option value="1" @selected(old('cod_available', $product->cod_available ?? 1) == 1)>Available</option>
                <option value="0" @selected(old('cod_available', $product->cod_available ?? 1) == 0)>Not marked</option>
            </select>
        </div>
        @if($details->isNotEmpty())
            <div class="mb-3">
                <label class="form-label">Stock</label>
                @foreach($details as $detail)
                    <input type="number" min="0" class="form-control mb-2" name="quantities[{{ $detail->product_details_id }}]" value="{{ old('quantities.'.$detail->product_details_id, $detail->product_quantity) }}" aria-label="Stock quantity">
                @endforeach
            </div>
        @else
            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number" min="0" name="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 0) }}" required>
            </div>
        @endif
        <div class="mb-2">
            <label class="form-label">Images</label>
            <input type="file" name="images[]" id="productImages" class="form-control @error('images.*') is-invalid @enderror" accept="image/jpeg,image/png,image/webp" multiple>
            <div class="form-text">JPG, PNG, or WEBP. Up to 6 files, 2 MB each.</div>
            <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-2"></div>
        </div>
        @if($images->isNotEmpty())
            <div class="mb-2">
                @foreach($images as $image)
                    <label class="d-flex align-items-center gap-2 mb-2">
                        <input type="checkbox" name="remove_images[]" value="{{ $image->image_id }}">
                        <img src="{{ asset('uploads/products/'.$image->image) }}" alt="" style="width:48px;height:48px;object-fit:cover;" class="border rounded">
                        <span class="small">Remove</span>
                    </label>
                @endforeach
            </div>
        @endif
    </div>
</div>
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.css">
<style>
    .ck-editor__editable { min-height: 220px; }
    .product-editor-count { margin-top: 0.25rem; }
</style>
<script type="importmap">
{
    "imports": {
        "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.js",
        "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/43.3.1/"
    }
}
</script>
<script type="module">
import {
    ClassicEditor, Essentials, Paragraph, Bold, Italic, Underline, Strikethrough, Code, Subscript, Superscript,
    Heading, Font, Highlight, Alignment, List, ListProperties, TodoList, Indent, IndentBlock,
    Link, AutoLink, BlockQuote, CodeBlock, HorizontalLine, RemoveFormat,
    SpecialCharacters, SpecialCharactersEssentials,
    Table, TableToolbar, TableProperties, TableCellProperties, TableCaption, TableColumnResize,
    Image, ImageCaption, ImageStyle, ImageToolbar, ImageUpload, ImageInsert, ImageResize, AutoImage, LinkImage, Base64UploadAdapter,
    MediaEmbed, PasteFromOffice, Autoformat, TextTransformation,
    FindAndReplace, SelectAll, ShowBlocks, SourceEditing, GeneralHtmlSupport, HtmlEmbed, PageBreak, WordCount
} from 'ckeditor5';

const editorConfig = {
    licenseKey: 'GPL',
    plugins: [
        Essentials, Paragraph, Bold, Italic, Underline, Strikethrough, Code, Subscript, Superscript,
        Heading, Font, Highlight, Alignment, List, ListProperties, TodoList, Indent, IndentBlock,
        Link, AutoLink, BlockQuote, CodeBlock, HorizontalLine, RemoveFormat,
        SpecialCharacters, SpecialCharactersEssentials,
        Table, TableToolbar, TableProperties, TableCellProperties, TableCaption, TableColumnResize,
        Image, ImageCaption, ImageStyle, ImageToolbar, ImageUpload, ImageInsert, ImageResize, AutoImage, LinkImage, Base64UploadAdapter,
        MediaEmbed, PasteFromOffice, Autoformat, TextTransformation,
        FindAndReplace, SelectAll, ShowBlocks, SourceEditing, GeneralHtmlSupport, HtmlEmbed, PageBreak, WordCount
    ],
    toolbar: {
        shouldNotGroupWhenFull: true,
        items: [
            'undo', 'redo', '|', 'sourceEditing', 'showBlocks', 'findAndReplace', 'selectAll', '|',
            'heading', '|', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', 'removeFormat', '|',
            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
            'alignment', '|', 'bulletedList', 'numberedList', 'todoList', 'outdent', 'indent', '|',
            'link', 'insertImage', 'mediaEmbed', 'insertTable', 'blockQuote', 'codeBlock', 'horizontalLine', 'specialCharacters', 'pageBreak', 'htmlEmbed'
        ]
    },
    heading: {
        options: [
            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
            { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
            { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' }
        ]
    },
    table: {
        contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells', 'tableProperties', 'tableCellProperties', 'toggleTableCaption']
    },
    image: {
        toolbar: ['imageStyle:wrapText', 'imageStyle:breakText', '|', 'toggleImageCaption', 'imageTextAlternative', '|', 'resizeImage']
    },
    link: { addTargetToExternalLinks: true, defaultProtocol: 'https://' },
    list: { properties: { styles: true, startIndex: true, reversed: true } },
    htmlSupport: {
        allow: [
            {
                name: /^(p|h2|h3|h4|ul|ol|li|a|span|mark|div|blockquote|pre|code|figure|figcaption|table|thead|tbody|tfoot|tr|th|td|caption|colgroup|col|img|hr)$/,
                attributes: true,
                classes: true,
                styles: true
            }
        ]
    }
};

['#description', '#product_highlights', '#product_information'].forEach(selector => {
    const element = document.querySelector(selector);
    if (!element) {
        return;
    }
    const count = document.createElement('div');
    count.className = 'product-editor-count text-muted small';
    element.insertAdjacentElement('afterend', count);
    ClassicEditor.create(element, editorConfig).then(editor => {
        const wordCount = editor.plugins.get('WordCount');
        count.textContent = wordCount.words + ' words';
        wordCount.on('update', (event, stats) => {
            count.textContent = stats.words + ' words';
        });
    }).catch(error => {
        console.error(error);
        count.remove();
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const subcategories = @json($subcategories);
    const ternaries = @json($ternaryCategories);
    const savedSubcategory = @json($currentSubcategory ?? null);
    const category = document.getElementById('category_id');
    const subcategory = document.getElementById('sub_category_id');
    const ternary = document.getElementById('ternary_category_id');
    const subcategoryWrap = document.getElementById('subcategory-wrap');
    const ternaryWrap = document.getElementById('ternary-wrap');
    const subcategoryRequired = document.getElementById('subcategory-required');
    const selectedSub = @json((string) $selectedSubcategory);
    const selectedTernary = @json((string) $selectedTernary);

    function categoryKind() {
        const option = category.options[category.selectedIndex];
        return option ? (option.dataset.kind || '') : '';
    }
    function fillSubcategories(preferred) {
        subcategory.innerHTML = '<option value="">Select subcategory</option>';
        const kind = categoryKind();
        subcategories.filter(row => String(row.category_id) === String(category.value)).forEach(row => {
            const carRange = ['interior', 'exterior'].includes(String(row.name).toLowerCase());
            if (kind === 'car' && !carRange && String(row.id) !== String(preferred)) {
                return;
            }
            subcategory.add(new Option(row.name, row.id, false, String(row.id) === String(preferred)));
        });
        if (preferred && ![...subcategory.options].some(option => option.value === String(preferred))) {
            const label = savedSubcategory && String(savedSubcategory.id) === String(preferred) && savedSubcategory.name
                ? savedSubcategory.name
                : 'Current subcategory';
            subcategory.add(new Option(label, preferred, true, true));
        }
        fillTernaries();
    }
    function fillTernaries() {
        const current = ternary.value || selectedTernary;
        ternary.innerHTML = '<option value="">None</option>';
        ternaries.filter(row => String(row.sub_category_id) === subcategory.value).forEach(row => {
            ternary.add(new Option(row.ternary_title, row.ternary_id, false, String(row.ternary_id) === String(current)));
        });
    }
    function applyCategory(preferred) {
        const bike = categoryKind() === 'bike';
        subcategoryWrap.hidden = bike;
        ternaryWrap.hidden = bike;
        subcategory.disabled = bike;
        ternary.disabled = bike;
        subcategory.required = !bike;
        subcategoryRequired.hidden = bike;
        if (bike) {
            subcategory.value = '';
            ternary.value = '';
            return;
        }
        fillSubcategories(preferred);
    }
    category.addEventListener('change', function () {
        applyCategory('');
    });
    subcategory.addEventListener('change', fillTernaries);
    applyCategory(selectedSub);

    const title = document.getElementById('product_title');
    const slug = document.getElementById('slug');
    title.addEventListener('input', function () {
        if (!slug.dataset.touched) {
            slug.value = this.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        }
    });
    slug.addEventListener('input', function () { this.dataset.touched = '1'; });

    const input = document.getElementById('productImages');
    const preview = document.getElementById('imagePreview');
    input.addEventListener('change', function () {
        preview.innerHTML = '';
        Array.from(input.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function (event) {
                const wrap = document.createElement('div');
                wrap.innerHTML = '<img alt="" style="width:64px;height:64px;object-fit:cover" class="border rounded">';
                wrap.querySelector('img').src = event.target.result;
                preview.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    });

    const form = document.getElementById('product-form');
    form.addEventListener('submit', function () {
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        button.textContent = 'Saving...';
    });
});
</script>
