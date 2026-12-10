<?php

namespace App\Http\Controllers;

use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    // Display all ticket types
    public function index()
    {
        $ticketTypes = TicketType::all();

        return view('ticket-types.index', compact('ticketTypes'));
    }

    // Display the form for creating a ticket type
    public function create()
    {
        return view('ticket-types.create');
    }

    // Save a new ticket type
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        TicketType::create($validated);

        return redirect()->route('ticket-types.index');
    }

    // Display the form for editing a ticket type
    public function edit($id)
    {
        $ticketType = TicketType::findOrFail($id);

        return view('ticket-types.edit', compact('ticketType'));
    }

    // Update a ticket type
    public function update(Request $request, $id)
    {
        $ticketType = TicketType::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $ticketType->update($validated);

        return redirect()->route('ticket-types.index');
    }

    // Delete a ticket type
    public function destroy($id)
    {
        $ticketType = TicketType::findOrFail($id);

        $ticketType->delete();

        return redirect()->route('ticket-types.index');
    }
}
