@extends('layouts.base')

@section('content')
<div class="card">
    <h1>Helpdesk</h1>
    <p>Customer support for Shopify stores.</p>
    <h3>Store support pages</h3>
    <ul>
        @foreach ($stores as $store)
            <li><a href="{{ route('support.create', $store) }}">{{ $store->name }}</a></li>
        @endforeach
    </ul>
    <p><a href="{{ route('login') }}">Staff login</a></p>
</div>
@endsection
