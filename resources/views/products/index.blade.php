@extends('layouts.app')
@section('title', __('Products'))
@section('content')
    <div class="head">
        <h1>{{ __('Products') }}</h1>
        <div class="actions">
            <a class="btn ghost" href="{{ route('export.products') }}">{{ __('Export CSV') }}</a>
            <a class="btn" href="{{ route('products.create') }}">{{ __('New product') }}</a>
        </div>
    </div>

    <form class="filters" method="get" action="{{ route('products.index') }}">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search by name or SKU') }}" aria-label="{{ __('Search by name or SKU') }}">
        <label><input type="checkbox" name="low" value="1" @checked(request()->boolean('low'))> {{ __('To reorder only') }}</label>
        <button class="btn ghost" type="submit">{{ __('Filter') }}</button>
    </form>

    <div class="card flush">
        <table>
            <thead>
            <tr><th>{{ __('SKU') }}</th><th>{{ __('Name') }}</th><th>{{ __('Supplier') }}</th><th class="num">{{ __('Quantity') }}</th><th class="num">{{ __('Unit cost') }}</th><th>{{ __('Status') }}</th></tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="mono">{{ $product->sku }}</td>
                    <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                    <td>{{ $product->supplier?->name ?? '—' }}</td>
                    <td class="num">{{ $product->quantity }} <small>{{ $product->unit }}</small></td>
                    <td class="num">{{ \App\Support\Money::cad($product->unit_cost) }}</td>
                    <td>@if ($product->isLow())<span class="badge low">{{ __('Reorder') }}</span>@else<span class="badge ok">{{ __('OK') }}</span>@endif</td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">{{ __('No products found.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $products->links('partials.pagination') }}
@endsection
