<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:40', 'alpha_dash', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:20'],
            'reorder_level' => ['required', 'integer', 'min:0', 'max:1000000'],
            'unit_cost' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'sku' => __('SKU'),
            'name' => __('Name'),
            'unit' => __('Unit'),
            'reorder_level' => __('Reorder level'),
            'unit_cost' => __('Unit cost'),
            'supplier_id' => __('Supplier'),
        ];
    }
}
