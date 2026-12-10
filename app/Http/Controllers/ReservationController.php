<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\TicketType;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    // Display the visitor's reservations
    public function index()
    {
        $reservations = Reservation::where('user_id', auth()->id())->get();

        return view('reservations.index', compact('reservations'));
    }

    // Display one of the visitor's reservations
    public function show($id)
    {
        $reservation = Reservation::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('reservations.show', compact('reservation'));
    }

    // Display the reservation form
    public function create()
    {
        $ticketTypes = TicketType::all();

        return view('reservations.create', compact('ticketTypes'));
    }

    // Save a new reservation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'visit_date' => 'required|date',
            'ticket_types' => 'required|array',
            'ticket_types.*' => 'exists:ticket_types,id',
            'quantities' => 'required|array',
        ]);

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'visit_date' => $validated['visit_date'],
            'total_price' => 0,
            'status' => 'pending',
        ]);

        foreach ($validated['ticket_types'] as $ticketTypeId) {
            $ticketType = TicketType::findOrFail($ticketTypeId);
            $quantity = $validated['quantities'][$ticketTypeId] ?? 0;

            if ($quantity > 0) {
                $reservation->items()->create([
                    'ticket_type_id' => $ticketTypeId,
                    'quantity' => $quantity,
                    'unit_price' => $ticketType->price,
                ]);
            }
        }

        return redirect()->route('reservations.index');
    }
}
