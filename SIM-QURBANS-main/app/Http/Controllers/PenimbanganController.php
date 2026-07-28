<?php

namespace App\Http\Controllers;

use App\Models\HewanQurban;
use App\Models\LogPenimbangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenimbanganController extends Controller
{
    /**
     * Display the penimbangan page.
     * Shows only hewan with status 'disembelih'.
     */
    public function index()
    {
        $user = Auth::user();

        // Get all hewan that have been slaughtered, eager-load their logs
        $hewanDisembelih = HewanQurban::where('status', 'disembelih')
            ->with(['logPenimbangan' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }])
            ->latest()
            ->get();

        return view('penimbangan', compact('user', 'hewanDisembelih'));
    }

    /**
     * Store a new penimbangan log entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            'hewan_qurban_id' => 'required|exists:hewan_qurbans,id',
            'berat_kg' => 'required|numeric|min:0.01|max:99999.99',
            'keterangan' => 'nullable|string|max:500',
        ]);

        // Verify the hewan is actually disembelih
        $hewan = HewanQurban::findOrFail($request->hewan_qurban_id);
        if ($hewan->status !== 'disembelih') {
            return redirect()->route('penimbangan.index')
                ->with('error', 'Hewan ini belum disembelih, tidak dapat ditimbang.');
        }

        LogPenimbangan::create([
            'hewan_qurban_id' => $request->hewan_qurban_id,
            'berat_kg' => $request->berat_kg,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('penimbangan.index', ['selected' => $request->hewan_qurban_id])
            ->with('success', 'Data timbangan berhasil disimpan!');
    }

    /**
     * Update an existing penimbangan log entry.
     */
    public function update(Request $request, LogPenimbangan $log)
    {
        $request->validate([
            'berat_kg' => 'required|numeric|min:0.01|max:99999.99',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $log->update([
            'berat_kg' => $request->berat_kg,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('penimbangan.index', ['selected' => $log->hewan_qurban_id])
            ->with('success', 'Data timbangan berhasil diperbarui!');
    }

    /**
     * Delete a penimbangan log entry.
     */
    public function destroy(LogPenimbangan $log)
    {
        $hewanId = $log->hewan_qurban_id;
        $log->delete();

        return redirect()->route('penimbangan.index', ['selected' => $hewanId])
            ->with('success', 'Data timbangan berhasil dihapus!');
    }
}
