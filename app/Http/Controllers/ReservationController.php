<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function create(Room $room)
    {
        return view('reservations.create', compact('room'));
    }

    public function store(Request $request, Room $room)
    {
        $validated = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'persons' => [
                'required',
                'integer',
                'min:1',
                'max:' . $room->capacity
            ],
        ]);

        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);

        $overlap = Reservation::where('room_id', $room->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($checkIn, $checkOut) {

                $query->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn);

            })
            ->exists();

        if ($overlap) {
            return back()
                ->withErrors([
                    'check_in' => 'Cette chambre est déjà réservée pendant cette période.'
                ])
                ->withInput();
        }

        $nights = $checkIn->diffInDays($checkOut);

        $totalPrice = $nights * $room->price;

        Reservation::create([
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'nights' => $nights,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Réservation créée avec succès.');
    }

    public function index()
    {
        $reservations = auth()->user()
            ->reservations()
            ->with('room')
            ->latest()
            ->paginate(10);

        return view(
            'reservations.index',
            compact('reservations')
        );
    }

    public function cancel(Reservation $reservation)
    {
        abort_unless(
            $reservation->user_id === auth()->id(),
            403
        );

        if ($reservation->check_in->isPast()) {
            return back()->withErrors([
                'reservation' => 'Cette réservation ne peut plus être annulée.'
            ]);
        }

        $reservation->update([
            'status' => 'cancelled',
        ]);

        return back()->with(
            'success',
            'Réservation annulée.'
        );
    }
}