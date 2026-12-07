@extends('layouts.admin')

@section('title', 'Tickets')

@section('content')
<h1>Tickets</h1>

<form method="get" class="card row">
    <div style="flex:1">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">All</option>
            @foreach (\App\Models\Ticket::STATUSES as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </div>
    <div style="flex:2">
        <label for="topic">Topic</label>
        <select id="topic" name="topic">
            <option value="">All topics</option>
            @foreach ($topics as $topic)
                <option value="{{ $topic }}" @selected(request('topic') === $topic)>{{ $topic }}</option>
            @endforeach
        </select>
    </div>
    <div><button>Filter</button></div>
</form>

<table>
    <tr><th>#</th><th>Customer</th><th>Message</th><th>Topic</th><th>Status</th><th>Assignee</th><th>Created</th></tr>
    @foreach ($tickets as $ticket)
        <tr>
            <td><a href="{{ route('admin.tickets.show', $ticket) }}">{{ $ticket->id }}</a></td>
            <td>{{ $ticket->customer->name }}</td>
            <td><a href="{{ route('admin.tickets.show', $ticket) }}">{{ \Illuminate\Support\Str::limit($ticket->message, 80) }}</a></td>
            <td><span class="pill">{{ $ticket->topic }}</span></td>
            <td><span class="pill {{ $ticket->status }}">{{ $ticket->status }}</span></td>
            <td>{{ $ticket->assignee?->name ?? '—' }}</td>
            <td class="muted">{{ $ticket->created_at->diffForHumans() }}</td>
        </tr>
    @endforeach
</table>

<p class="row" style="margin-top:16px">
    @if ($tickets->previousPageUrl()) <a href="{{ $tickets->previousPageUrl() }}">← Newer</a> @endif
    <span class="muted">Page {{ $tickets->currentPage() }} of {{ $tickets->lastPage() }} · {{ $tickets->total() }} tickets</span>
    @if ($tickets->nextPageUrl()) <a href="{{ $tickets->nextPageUrl() }}">Older →</a> @endif
</p>
@endsection
