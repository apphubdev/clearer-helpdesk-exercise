@extends('layouts.base')

@section('title', 'Staff login')

@section('content')
<div class="card" style="max-width:420px;margin:40px auto">
    <h1>Staff login</h1>
    <form method="post" action="{{ url('/login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        <p><button>Log in</button></p>
    </form>
</div>
@endsection
