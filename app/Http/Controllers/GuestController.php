<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::latest()->get();
        return view('guests.index', compact('guests'));
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'           => 'required|string|size:16|unique:guests,nik',
            'nama'          => 'required|string|max:150',
            'email'         => 'required|email|unique:guests,email',
            'nomor_telepon' => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        Guest::create($validated);

        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil didaftarkan.');
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'nik'           => 'required|string|size:16|unique:guests,nik,' . $guest->id,
            'nama'          => 'required|string|max:150',
            'email'         => 'required|email|unique:guests,email,' . $guest->id,
            'nomor_telepon' => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        $guest->delete();
        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil dihapus.');
    }
}