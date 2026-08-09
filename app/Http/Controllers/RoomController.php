<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomCategory;
use Illuminate\Http\Request;

class RoomController extends Controller
{

    public function calendar()
    {
        $rooms = Room::all();

        return view(
            'rooms.calendar',
            compact('rooms')
        );
    }
    
    public function index(Request $request)
    {
        $query = Room::with('category');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('room_category_id', $request->category);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }

        $rooms = $query->where('status', 'available')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = RoomCategory::all();

        return view('rooms.index', compact(
            'rooms',
            'categories'
        ));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }

}