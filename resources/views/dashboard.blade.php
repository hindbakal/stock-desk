@extends('layouts.app')
@section('title', __('Dashboard'))
@section('content')
    <h1>{{ __('Dashboard') }}</h1>
    <section class="stats">
        <div class="stat"><span>{{ __('Products') }}</span><strong>{{ $productCount }}</strong></div>
        <div class="stat"><span>{{ __('Units in stock') }}</span><strong>{{ number_format($unitsInStock, 0, ',', app()->getLocale() === 'fr' ? "\u{202F}" : ',') }}</strong></div>
        <div class="stat"><span>{{ __('Stock value') }}</span><strong>{{ \App\Support\Money::cad($stockValue) }}</strong></div>
        <div @class(['stat', 'warn' => $lowStock->isNotEmpty()])><span>{{ __('To reorder') }}</span><strong>{{ $lowStock->count() }}</strong></div>
    </section>

    <div class="grid">
        <section class="card">
            <h2>{{ __('To reorder') }}</h2>
            @forelse ($lowStock as $product)
                <a class="row" href="{{ route('products.show', $product) }}">
                    <span><b>{{ $product->name }}</b><small>{{ $product->sku }} · {{ $product->supplier?->name ?? __('No supplier') }}</small></span>
                    <span class="badge low">{{ $product->quantity }} / {{ $product->reorder_level }}</span>
                </a>
            @empty
                <p class="muted">{{ __('Everything is above its reorder level.') }}</p>
            @endforelse
        </section>

        <section class="card">
            <h2>{{ __('Recent movements') }}</h2>
            @forelse ($recent as $m)
                <div class="row">
                    <span><b>{{ $m->product->name }}</b><small>{{ $m->note ?? '—' }} · {{ $m->created_at->locale(app()->getLocale())->diffForHumans() }}</small></span>
                    <span @class(['badge', 'in' => $m->type === 'in', 'out' => $m->type === 'out'])>{{ $m->type === 'in' ? '+' : '−' }}{{ $m->quantity }}</span>
                </div>
            @empty
                <p class="muted">{{ __('No movements yet.') }}</p>
            @endforelse
        </section>
    </div>
@endsection
