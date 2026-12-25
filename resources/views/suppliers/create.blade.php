@extends('layouts.app')
@section('title', __('New supplier'))
@section('content')
    <h1>{{ __('New supplier') }}</h1>
    <form class="card" method="post" action="{{ route('suppliers.store') }}">
        @csrf
        @include('suppliers._form')
        <div class="actions"><a class="btn ghost" href="{{ route('suppliers.index') }}">{{ __('Cancel') }}</a><button class="btn" type="submit">{{ __('Save') }}</button></div>
    </form>
@endsection
