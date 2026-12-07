@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard</h1>
<p class="muted">All times in {{ $store->timezone }}.</p>

<div class="stats">
    <div class="card stat"><div class="muted">Opened · last 7 days</div><div class="n">{{ $week['opened'] }}</div></div>
    <div class="card stat"><div class="muted">Solved · last 7 days</div><div class="n">{{ $week['solved'] }}</div></div>
    <div class="card stat"><div class="muted">Opened · last 30 days</div><div class="n">{{ $month['opened'] }}</div></div>
    <div class="card stat"><div class="muted">Solved · last 30 days</div><div class="n">{{ $month['solved'] }}</div></div>
</div>

<table>
    <tr><th>Day</th><th>Opened</th><th>Solved</th></tr>
    @foreach (array_reverse($series, true) as $day => $counts)
        <tr>
            <td>{{ \Carbon\Carbon::parse($day)->format('D j M') }}</td>
            <td>{{ $counts['opened'] }}</td>
            <td>{{ $counts['solved'] }}</td>
        </tr>
    @endforeach
</table>
@endsection
