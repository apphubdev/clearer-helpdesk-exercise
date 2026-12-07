@extends('layouts.admin')

@section('title', 'Ticket #'.$ticket->id)

@section('content')
<p><a href="{{ route('admin.tickets.index') }}">← All tickets</a></p>
<h1>Ticket #{{ $ticket->id }} <span class="pill {{ $ticket->status }}">{{ $ticket->status }}</span>
    @if ($ticket->resolution) <span class="pill">{{ \App\Models\Ticket::RESOLUTIONS[$ticket->resolution] }}</span> @endif
</h1>

<div class="grid">
    <div>
        <div class="card">
            <div class="muted">{{ $ticket->customer->name }} &lt;{{ $ticket->customer->email }}&gt; · {{ $ticket->created_at->format('j M Y H:i') }} · Topic: <span class="pill">{{ $ticket->topic }}</span></div>
            <pre class="message" style="margin-top:12px">{{ $ticket->message }}</pre>
        </div>

        <div class="card">
            <h3>Conversation</h3>
            @forelse ($ticket->comments as $comment)
                <div class="comment {{ $comment->internal ? 'internal' : '' }}">
                    <div class="muted">{{ $comment->author?->name ?? 'Support' }} · {{ $comment->created_at->format('j M Y H:i') }} @if ($comment->internal) · internal note @endif</div>
                    <div>{{ $comment->body }}</div>
                </div>
            @empty
                <p class="muted">No replies yet.</p>
            @endforelse

            <form method="post" action="{{ route('admin.tickets.comment', $ticket) }}">
                @csrf
                <label for="body">Reply</label>
                <textarea id="body" name="body" required></textarea>
                <label style="font-weight:400"><input type="checkbox" name="internal" value="1" style="width:auto"> Internal note (not shown to customer)</label>
                <input type="hidden" name="internal" value="0">
                <p><button>Add reply</button></p>
            </form>
        </div>
    </div>

    <div>
        <div class="card">
            <h3>Customer</h3>
            <div>{{ $ticket->customer->name }}</div>
            <div>{{ $ticket->customer->email }}</div>
            <div>{{ $ticket->customer->phone }}</div>
        </div>

        <div class="card">
            <h3>Order</h3>
            @if ($ticket->order)
                <div><strong>#{{ $ticket->order->number }}</strong> · {{ $ticket->order->created_at->format('j M Y') }}</div>
                <div>{{ $ticket->order->customer_name }} · {{ $ticket->order->customer_email }}</div>
                <div class="muted">{{ $ticket->order->formattedAddress() }}</div>
                <ul>
                    @foreach ($ticket->order->line_items as $item)
                        <li>{{ $item['quantity'] }} × {{ $item['title'] }}</li>
                    @endforeach
                </ul>
                <div>Total: {{ $ticket->order->total }} {{ $ticket->order->currency }} · {{ $ticket->order->fulfillment_status ?? 'unfulfilled' }}</div>
            @elseif ($ticket->order_number)
                <div class="muted">Order #{{ $ticket->order_number }} not found.</div>
            @else
                <div class="muted">No order given.</div>
            @endif
        </div>

        <div class="card">
            <h3>Assign</h3>
            <form method="post" action="{{ route('admin.tickets.assign', $ticket) }}" class="row">
                @csrf
                <select name="assignee_id">
                    @foreach ($agents as $agent)
                        <option value="{{ $agent->id }}" @selected($ticket->assignee_id === $agent->id)>{{ $agent->name }}</option>
                    @endforeach
                </select>
                <button>Assign</button>
            </form>
        </div>

        <div class="card">
            @if ($ticket->status === 'solved')
                <h3>Solved</h3>
                <p class="muted">{{ $ticket->solved_at?->format('j M Y H:i') }}</p>
                <form method="post" action="{{ route('admin.tickets.reopen', $ticket) }}">@csrf <button class="secondary">Reopen</button></form>
            @else
                <h3>Solve</h3>
                <form method="post" action="{{ route('admin.tickets.solve', $ticket) }}">
                    @csrf
                    <select name="resolution">
                        <option value="">Resolution (optional)</option>
                        @foreach (\App\Models\Ticket::RESOLUTIONS as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <p><button>Mark solved</button></p>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
