@extends('layout.admin')
@section('content')
<main>
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <div>
                <h2 class="mb-0">Products</h2>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('system-auth/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Products</li>
                </ol>
            </div>
            <a href="{{url('system-auth/add-product') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Product
            </a>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-list me-2 text-primary"></i>Product List</h5>
            </div>

            <div class="card-body p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form method="get" action="{{ route('product.index') }}" class="row g-3 align-items-end mb-4">
                    <div class="col-md-4">
                        <label for="filter_category_id" class="form-label">Category</label>
                        <select name="category_id" id="filter_category_id" class="form-select">
                            <option value="">All categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" data-kind="{{ \App\Support\CatalogueAssignment::kind($category->name) }}" @selected($categoryId === (int) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4" id="filter-subcategory-wrap">
                        <label for="filter_sub_category_id" class="form-label">Subcategory</label>
                        <select name="sub_category_id" id="filter_sub_category_id" class="form-select">
                            <option value="">All subcategories</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary">Clear</a>
                    </div>
                </form>
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th width="30%">Name</th>
                                <th width="10%">Category</th>
                                <th width="10%">Sub Category</th>
                                <th width="10%">Price</th>
                                <th width="10%">Status</th>
                                <th width="15%">Created</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $product['product_title'] }}</strong></td>
                                    <td>{{ data_get($product, 'category.name', '—') }}</td>
                                    <td>{{ data_get($product, 'sub_category.name', '—') }}</td>
                                    <td>₹{{ number_format($product['actual_price'], 2) }}</td>
                                    <td>
                                        @if($product['status'] == 1)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ date("M d, Y", strtotime($product['created_at'])) }}</td>
                                    <td>
                                        <a href="{{ route('product.view', $product['id']) }}" class="btn btn-sm btn-outline-secondary" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ url('system-auth/update-product/'.$product['id']) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="{{ url('system-auth/delete-product/'.$product['id']) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this product?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox me-2"></i>No products found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const subcategories = @json($subcategoryOptions);
    const category = document.getElementById('filter_category_id');
    const subcategory = document.getElementById('filter_sub_category_id');
    const wrap = document.getElementById('filter-subcategory-wrap');
    const selectedSub = @json((string) $subcategoryId);

    function fillSubcategories(preferred) {
        const option = category.options[category.selectedIndex];
        const bike = option && option.dataset.kind === 'bike';
        wrap.hidden = bike;
        subcategory.disabled = bike;
        subcategory.innerHTML = '<option value="">All subcategories</option>';
        if (bike) {
            return;
        }
        subcategories
            .filter(row => !category.value || String(row.category_id) === String(category.value))
            .forEach(row => {
                subcategory.add(new Option(row.name, row.id, false, String(row.id) === String(preferred)));
            });
    }

    category.addEventListener('change', function () {
        fillSubcategories('');
    });
    fillSubcategories(selectedSub);
});
</script>
@endsection