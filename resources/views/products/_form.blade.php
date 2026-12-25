@include('partials.errors')
<div class="form-grid">
    <label>{{ __('SKU') }}<input name="sku" value="{{ old('sku', $product->sku) }}" required maxlength="40"></label>
    <label>{{ __('Name') }}<input name="name" value="{{ old('name', $product->name) }}" required maxlength="255"></label>
    <label>{{ __('Unit') }}<input name="unit" value="{{ old('unit', $product->unit) }}" required maxlength="20"></label>
    <label>{{ __('Reorder level') }}<input type="number" name="reorder_level" min="0" value="{{ old('reorder_level', $product->reorder_level ?? 0) }}" required></label>
    <label>{{ __('Unit cost') }} (CAD)<input type="number" name="unit_cost" min="0" step="0.01" value="{{ old('unit_cost', $product->unit_cost ?? '0.00') }}" required></label>
    <label>{{ __('Supplier') }}
        <select name="supplier_id">
            <option value="">—</option>
            @foreach ($suppliers as $s)
                <option value="{{ $s->id }}" @selected(old('supplier_id', $product->supplier_id) == $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </label>
</div>
