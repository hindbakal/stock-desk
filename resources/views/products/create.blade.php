@extends('layouts.app')
@section('title', __('New product'))
@section('content')
    <h1>{{ __('New product') }}</h1>
    <form class="card" method="post" action="{{ route('products.store') }}">
        @csrf
        @include('products._form')
        <div class="actions"><a class="btn ghost" href="{{ route('products.index') }}">{{ __('Cancel') }}</a><button class="btn" type="submit">{{ __('Save') }}</button></div>
    </form>
@endsection
