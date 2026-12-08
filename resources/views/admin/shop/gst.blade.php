@extends('layout.admin')
@section('content')
<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">GST</h1>
        <p class="text-muted">Set the store GST rate used on the product page, cart, and checkout. A product GST percent overrides this rate. Existing orders keep the tax stored on them.</p>
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        @if(!$setting)
            <div class="alert alert-warning">The GST settings table is not available yet.</div>
        @else
            <form method="post" action="{{ route('gst.update') }}" class="card mb-4">
                @csrf
                @method('PUT')
                <div class="card-body row g-3">
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="enabled" value="1" id="gst-enabled" @checked(old('enabled', $setting->enabled))>
                            <label class="form-check-label" for="gst-enabled">Turn GST on for the shop</label>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gst-rate">GST %</label>
                        <input id="gst-rate" name="rate" class="form-control" inputmode="decimal" value="{{ old('rate', $setting->rate) }}" placeholder="For example 18">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="gst-state">Business state</label>
                        <select id="gst-state" name="business_state_id" class="form-select">
                            <option value="">Not set</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}" @selected((string) old('business_state_id', $setting->business_state_id) === (string) $state->id)>{{ $state->state_name }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Used only to label CGST + SGST or IGST. The percent stays the same.</div>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="prices_include_gst" value="1" id="gst-included" @checked(old('prices_include_gst', $setting->prices_include_gst))>
                            <label class="form-check-label" for="gst-included">Listed prices already include GST</label>
                        </div>
                        <div class="form-text">Leave this checked to keep the current selling price. Uncheck it only when GST should be added on top of the listed price.</div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">Save GST</button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</main>
@endsection
