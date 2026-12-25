@extends('layouts.app')
@section('title', __('Suppliers'))
@section('content')
    <div class="head">
        <h1>{{ __('Suppliers') }}</h1>
        <a class="btn" href="{{ route('suppliers.create') }}">{{ __('New supplier') }}</a>
    </div>
    <div class="card flush">
        <table>
            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Email') }}</th><th>{{ __('Phone') }}</th><th class="num">{{ __('Products') }}</th><th></th></tr></thead>
            <tbody>
            @forelse ($suppliers as $s)
                <tr>
                    <td>{{ $s->name }}</td><td>{{ $s->email ?? '—' }}</td><td>{{ $s->phone ?? '—' }}</td>
                    <td class="num">{{ $s->products_count }}</td>
                    <td class="num"><a href="{{ route('suppliers.edit', $s) }}">{{ __('Edit') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">{{ __('No suppliers yet.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
