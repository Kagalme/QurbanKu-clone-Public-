<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WargaController extends Controller
{
    /**
     * Display the warga listing page.
     */
    public function index()
    {
        $user = Auth::user();
        $wargas = Warga::latest()->get();

        return view('warga', compact('user', 'wargas'));
    }

    /**
     * Store a newly created warga.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'alamat' => 'nullable|string|max:1000',
        ]);

        Warga::create($request->only(['nama', 'nomor_hp', 'rt', 'rw', 'alamat']));

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan!');
    }

    /**
     * Update the specified warga.
     */
    public function update(Request $request, Warga $warga)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'alamat' => 'nullable|string|max:1000',
        ]);

        $warga->update($request->only(['nama', 'nomor_hp', 'rt', 'rw', 'alamat']));

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui!');
    }

    /**
     * Remove the specified warga.
     */
    public function destroy(Warga $warga)
    {
        $warga->delete();

        return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus!');
    }

    /**
     * Import data warga from CSV file.
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('csv_file');
        
        $handle = fopen($file->getPathname(), 'r');
        $headerSkipped = false;
        $successCount = 0;
        
        while (($data = fgetcsv($handle, 1000, ',')) !== false) {
            // Check if it's the header row
            if (!$headerSkipped && strtolower($data[0]) === 'nama') {
                $headerSkipped = true;
                continue;
            }

            // Ensure we have at least the 'nama' column
            if (isset($data[0]) && trim($data[0]) !== '') {
                Warga::create([
                    'nama'     => trim($data[0]),
                    'nomor_hp' => isset($data[1]) ? trim($data[1]) : null,
                    'rt'       => isset($data[2]) ? trim($data[2]) : null,
                    'rw'       => isset($data[3]) ? trim($data[3]) : null,
                    'alamat'   => isset($data[4]) ? trim($data[4]) : null,
                ]);
                $successCount++;
            }
        }
        
        fclose($handle);

        return redirect()->route('warga.index')->with('success', "$successCount data warga berhasil diimport dari CSV!");
    }
}
