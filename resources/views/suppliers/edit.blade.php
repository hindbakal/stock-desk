@extends('layouts.app')
@section('title', __('Edit supplier'))
@section('content')
    <div class="head">
        <h1>{{ __('Edit supplier') }}</h1>
        <form method="post" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm(@js(__('Delete this supplier? Its products stay, without a supplier.')))">
            @csrf @method('DELETE')
            <button class="btn danger" type="submit">{{ __('Delete') }}</button>
        </form>
    </div>
    <form class="card" method="post" action="{{ route('suppliers.update', $supplier) }}">
        @csrf @method('PUT')
        @include('suppliers._form')
        <div class="actions"><a class="btn ghost" href="{{ route('suppliers.index') }}">{{ __('Cancel') }}</a><button class="btn" type="submit">{{ __('Save') }}</button></div>
    </form>
@endsection
