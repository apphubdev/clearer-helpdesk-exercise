<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Store;
use App\Models\Ticket;
use App\Services\Tickets\TopicClassifier;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function create(Store $store)
    {
        return view('support.create', ['store' => $store]);
    }

    public function store(Request $request, Store $store, TopicClassifier $classifier)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'order_number' => 'nullable|string|max:50',
            'message' => 'required|string|max:5000',
        ]);

        $customer = Customer::firstOrCreate(
            ['store_id' => $store->id, 'email' => strtolower($data['email'])],
            ['name' => $data['name']]
        );

        $ticket = Ticket::create([
            'store_id' => $store->id,
            'customer_id' => $customer->id,
            'order_number' => $data['order_number'] ? ltrim(trim($data['order_number']), '#') : null,
            'message' => $data['message'],
            'status' => 'open',
        ]);

        $ticket->update(['topic' => $classifier->classify($ticket)]);

        return redirect()->route('support.show', $ticket)->with('status', 'Thanks! We have received your message and will reply soon.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['store', 'customer', 'order', 'publicComments.author']);

        return view('support.show', ['ticket' => $ticket]);
    }
}
