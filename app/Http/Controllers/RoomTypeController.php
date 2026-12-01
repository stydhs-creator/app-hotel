<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->get();
        return view('room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_tipe'       => 'required|string|max:100',
            'harga_per_malam' => 'required|integer|min:0',
            'kapasitas'       => 'required|integer|min:1',
            'fasilitas'       => 'nullable|string',
        ]);

        RoomType::create($validated);

        return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        return view('room-types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'nama_tipe'       => 'required|string|max:100',
            'harga_per_malam' => 'required|integer|min:0',
            'kapasitas'       => 'required|integer|min:1',
            'fasilitas'       => 'nullable|string',
        ]);

        $roomType->update($validated);

        return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        $roomType->delete();
        return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil dihapus.');
    }
}