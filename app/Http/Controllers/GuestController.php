<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $guests = Guest::when($search, function ($query, $search) {
            $query->where('full_name', 'like', "%{$search}%")
                  ->orWhere('identity_number', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('guests.index', compact('guests', 'search'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'identity_number' => 'required|string|unique:guests,identity_number',
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'profession' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'member_card_no' => 'nullable|string|max:255',
        ]);

        $guest = Guest::create($validated);

        return redirect()->route('guests.index')->with('success', 'Tamu berhasil didaftarkan. Anda dapat mencetak formulir pendaftarannya sekarang.');
    }

    public function show(Guest $guest)
    {
        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'identity_number' => 'required|string|unique:guests,identity_number,' . $guest->id,
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'profession' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'nationality' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'member_card_no' => 'nullable|string|max:255',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function print(Guest $guest)
    {
        // Get the latest reservation for this guest to print details if they exist
        $reservation = $guest->reservations()->latest()->first();
        return view('guests.print', compact('guest', 'reservation'));
    }
}
