<?php

namespace App\Http\Controllers;

use App\Models\Shohibul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShohibulController extends Controller
{
    /**
     * Display the shohibul listing page.
     */
    public function index()
    {
        $user = Auth::user();
        $shohibuls = Shohibul::latest()->get();

        return view('shohibul', compact('user', 'shohibuls'));
    }

    /**
     * Store a newly created shohibul.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
            'status_pembayaran' => 'required|in:belum_bayar,dp,lunas',
        ]);

        Shohibul::create($request->only(['nama', 'nomor', 'alamat', 'status_pembayaran']));

        return redirect()->route('shohibul.index')->with('success', 'Data shohibul berhasil ditambahkan!');
    }

    /**
     * Update the specified shohibul.
     */
    public function update(Request $request, Shohibul $shohibul)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
            'status_pembayaran' => 'required|in:belum_bayar,dp,lunas',
        ]);

        $shohibul->update($request->only(['nama', 'nomor', 'alamat', 'status_pembayaran']));

        return redirect()->route('shohibul.index')->with('success', 'Data shohibul berhasil diperbarui!');
    }

    /**
     * Remove the specified shohibul.
     */
    public function destroy(Shohibul $shohibul)
    {
        $shohibul->delete();

        return redirect()->route('shohibul.index')->with('success', 'Data shohibul berhasil dihapus!');
    }
}
