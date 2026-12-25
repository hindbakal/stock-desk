@extends('layouts.app')
@section('title', $product->name)
@section('content')
    <div class="head">
        <div>
            <p class="muted mono">{{ $product->sku }}</p>
            <h1>{{ $product->name }}</h1>
        </div>
        <div class="actions">
            <a class="btn ghost" href="{{ route('products.edit', $product) }}">{{ __('Edit') }}</a>
            <form method="post" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm(@js(__('Delete this product and its history?')))">
                @csrf @method('DELETE')
                <button class="btn danger" type="submit">{{ __('Delete') }}</button>
            </form>
        </div>
    </div>

    <section class="stats">
        <div @class(['stat', 'warn' => $product->isLow()])><span>{{ __('In stock') }}</span><strong>{{ $product->quantity }} {{ $product->unit }}</strong></div>
        <div class="stat"><span>{{ __('Reorder level') }}</span><strong>{{ $product->reorder_level }}</strong></div>
        <div class="stat"><span>{{ __('Unit cost') }}</span><strong>{{ \App\Support\Money::cad($product->unit_cost) }}</strong></div>
        <div class="stat"><span>{{ __('Supplier') }}</span><strong class="small">{{ $product->supplier?->name ?? '—' }}</strong></div>
    </section>

    <div class="grid">
        <form class="card" method="post" action="{{ route('products.movements.store', $product) }}">
            <h2>{{ __('Record a movement') }}</h2>
            @include('partials.errors')
            <div class="seg" role="radiogroup" aria-label="{{ __('Movement') }}">
                <label><input type="radio" name="type" value="in" @checked(old('type', 'in') === 'in')> {{ __('Stock in') }}</label>
                <label><input type="radio" name="type" value="out" @checked(old('type') === 'out')> {{ __('Stock out') }}</label>
            </div>
            <label>{{ __('Quantity') }}<input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required></label>
            <label>{{ __('Note') }}<input name="note" value="{{ old('note') }}" maxlength="255" placeholder="{{ __('e.g. delivery from supplier') }}"></label>
            <button class="btn" type="submit">{{ __('Save movement') }}</button>
        </form>

        <section class="card flush">
            <h2 class="pad">{{ __('History') }}</h2>
            <table>
                <thead><tr><th>{{ __('Date') }}</th><th>{{ __('Note') }}</th><th class="num">{{ __('Change') }}</th><th class="num">{{ __('Balance') }}</th></tr></thead>
                <tbody>
                @forelse ($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->locale(app()->getLocale())->isoFormat('ll') }}</td>
                        <td>{{ $m->note ?? '—' }}</td>
                        <td class="num"><span @class(['badge', 'in' => $m->type === 'in', 'out' => $m->type === 'out'])>{{ $m->type === 'in' ? '+' : '−' }}{{ $m->quantity }}</span></td>
                        <td class="num">{{ $m->balance_after }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted">{{ __('No movements yet.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
            {{ $movements->links('partials.pagination') }}
        </section>
    </div>
@endsection
