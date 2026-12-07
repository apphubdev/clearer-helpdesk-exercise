@extends('layouts.base')

@section('title', 'Contact '.$store->name)

@section('content')
<div class="card" style="max-width:640px;margin:0 auto">
    <h1>Contact {{ $store->name }}</h1>
    <p class="muted">Tell us what's wrong and we'll get back to you by email.</p>

    <form method="post" action="{{ route('support.store', $store) }}">
        @csrf
        <label for="name">Your name</label>
        <input id="name" name="name" value="{{ old('name') }}" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>

        <label for="order_number">Order number <span class="muted">(if your message is about an order)</span></label>
        <input id="order_number" name="order_number" value="{{ old('order_number') }}" placeholder="#1234">

        <label for="message">How can we help?</label>
        <textarea id="message" name="message" required>{{ old('message') }}</textarea>

        <p><button>Send message</button></p>
    </form>
</div>
@endsection
