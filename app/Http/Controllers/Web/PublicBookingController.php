<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PublicBookingController extends Controller
{
    public function show(string $slug)
    {
        // TODO: Display booking form for the barbershop identified by slug
        return view('booking.show', compact('slug'));
    }

    public function store(Request $request, string $slug)
    {
        // TODO: Validate and create appointment for the specified barbershop
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'service_id' => 'required|integer',
            'date' => 'required|date',
            'time' => 'required|string',
        ]);

        // TODO: Store booking logic here
        return redirect()->route('public.book', $slug)->with('success', 'Appointment created.');
    }
}
