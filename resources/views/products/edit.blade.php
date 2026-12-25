@extends('layouts.app')
@section('title', __('Edit product'))
@section('content')
    <h1>{{ __('Edit product') }}</h1>
    <form class="card" method="post" action="{{ route('products.update', $product) }}">
        @csrf @method('PUT')
        @include('products._form')
        <div class="actions"><a class="btn ghost" href="{{ route('products.show', $product) }}">{{ __('Cancel') }}</a><button class="btn" type="submit">{{ __('Save') }}</button></div>
    </form>
@endsection
