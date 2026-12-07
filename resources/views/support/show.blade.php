@extends('layouts.base')

@section('title', 'Your request #'.$ticket->id)

@section('content')
<div class="card" style="max-width:760px;margin:0 auto">
    <p class="muted">{{ $ticket->store->name }} · Request #{{ $ticket->id }} · <span class="pill {{ $ticket->status }}">{{ ucfirst($ticket->status) }}</span></p>
    <h2>Hi {{ explode(' ', $ticket->customer->name)[0] }}, here's your request</h2>

    <pre class="message">{{ $ticket->message }}</pre>

    @if ($ticket->order)
        <h3>Your order #{{ $ticket->order->number }}</h3>
        <table>
            <tr><th>Item</th><th>Qty</th><th>Price</th></tr>
            @foreach ($ticket->order->line_items as $item)
                <tr><td>{{ $item['title'] }}</td><td>{{ $item['quantity'] }}</td><td>{{ number_format($item['price'], 2) }} {{ $ticket->order->currency }}</td></tr>
            @endforeach
            <tr><td colspan="2"><strong>Total</strong></td><td><strong>{{ $ticket->order->total }} {{ $ticket->order->currency }}</strong></td></tr>
        </table>
        <p><strong>Delivering to:</strong> {{ $ticket->order->customer_name }}, {{ $ticket->order->formattedAddress() }}</p>
        <p class="muted">Status: {{ $ticket->order->fulfillment_status ?? 'unfulfilled' }} · Placed {{ $ticket->order->created_at->format('j M Y') }}</p>
    @endif

    <h3>Replies</h3>
    @forelse ($ticket->publicComments as $comment)
        <div class="comment">
            <div class="muted">{{ $comment->author?->name ?? 'Support' }} · {{ $comment->created_at->diffForHumans() }}</div>
            <div>{{ $comment->body }}</div>
        </div>
    @empty
        <p class="muted">No replies yet. We usually reply within one working day.</p>
    @endforelse

    <p class="muted">Bookmark this page to check on your request.</p>
</div>
@endsection
