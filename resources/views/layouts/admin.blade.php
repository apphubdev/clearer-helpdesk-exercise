@extends('layouts.base')

@section('header')
<header>
    <span class="brand">Helpdesk · {{ auth()->user()->store->name }}</span>
    <nav>
        <a href="{{ route('admin.tickets.index') }}">Tickets</a>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    </nav>
    <span class="muted">{{ auth()->user()->name }}</span>
    <form method="post" action="{{ route('logout') }}">@csrf <button class="secondary">Log out</button></form>
</header>
@endsection
