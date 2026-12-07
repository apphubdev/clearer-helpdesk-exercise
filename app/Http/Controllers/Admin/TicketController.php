<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $storeId = $request->user()->store_id;

        $tickets = Ticket::with(['customer', 'assignee'])
            ->where('store_id', $storeId)
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->when($request->topic, fn ($q, $topic) => $q->where('topic', $topic))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $topics = Ticket::where('store_id', $storeId)
            ->whereNotNull('topic')
            ->distinct()
            ->orderBy('topic')
            ->pluck('topic');

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'topics' => $topics,
        ]);
    }

    public function show(Request $request, Ticket $ticket)
    {
        $this->authorizeStore($request, $ticket);

        $ticket->load(['customer', 'order', 'assignee', 'comments.author']);

        return view('admin.tickets.show', [
            'ticket' => $ticket,
            'agents' => User::where('store_id', $ticket->store_id)->orderBy('name')->get(),
        ]);
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $this->authorizeStore($request, $ticket);

        $data = $request->validate([
            'assignee_id' => ['required', Rule::exists('users', 'id')->where('store_id', $ticket->store_id)],
        ]);

        $ticket->update([
            'assignee_id' => $data['assignee_id'],
            'status' => $ticket->status === 'solved' ? 'solved' : 'assigned',
        ]);

        return back()->with('status', 'Ticket assigned.');
    }

    public function comment(Request $request, Ticket $ticket)
    {
        $this->authorizeStore($request, $ticket);

        $data = $request->validate([
            'body' => 'required|string|max:5000',
            'internal' => 'nullable|boolean',
        ]);

        Comment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
            'internal' => (bool) ($data['internal'] ?? false),
        ]);

        return back()->with('status', 'Reply added.');
    }

    public function solve(Request $request, Ticket $ticket)
    {
        $this->authorizeStore($request, $ticket);

        $data = $request->validate([
            'resolution' => ['nullable', Rule::in(array_keys(Ticket::RESOLUTIONS))],
        ]);

        $ticket->update([
            'status' => 'solved',
            'resolution' => $data['resolution'],
            'solved_at' => now(),
            'assignee_id' => $ticket->assignee_id ?? $request->user()->id,
        ]);

        return back()->with('status', 'Ticket solved.');
    }

    public function reopen(Request $request, Ticket $ticket)
    {
        $this->authorizeStore($request, $ticket);

        $ticket->update([
            'status' => $ticket->assignee_id ? 'assigned' : 'open',
            'resolution' => null,
            'solved_at' => null,
        ]);

        return back()->with('status', 'Ticket reopened.');
    }

    private function authorizeStore(Request $request, Ticket $ticket): void
    {
        abort_unless($ticket->store_id === $request->user()->store_id, 404);
    }
}
