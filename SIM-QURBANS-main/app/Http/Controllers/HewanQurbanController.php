<?php

namespace App\Http\Controllers;

use App\Models\HewanQurban;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class HewanQurbanController extends Controller
{
    /**
     * Display the hewan qurban listing page.
     */
    public function index()
    {
        $user = Auth::user();
        $hewanQurbans = HewanQurban::latest()->get();

        return view('hewan-qurban', compact('user', 'hewanQurbans'));
    }

    /**
     * Store a newly created hewan qurban.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:sapi,kambing,domba,kerbau',
            'nama' => 'required|string|max:255',
            'berat' => 'required|numeric|min:0.1',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'warna' => 'nullable|string|max:100',
            'usia' => 'nullable|string|max:100',
            'kesehatan' => 'required|in:sehat,sakit,dalam_perawatan',
            'keterangan' => 'nullable|string|max:1000',
            'status' => 'required|in:tersedia,terjual,disembelih',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('img/hewan'), $filename);
            $data['gambar'] = $filename;
        }

        HewanQurban::create($data);

        return redirect()->route('hewan-qurban.index')->with('success', 'Data hewan qurban berhasil ditambahkan!');
    }

    /**
     * Update the specified hewan qurban.
     */
    public function update(Request $request, HewanQurban $hewanQurban)
    {
        $request->validate([
            'jenis' => 'required|in:sapi,kambing,domba,kerbau',
            'nama' => 'required|string|max:255',
            'berat' => 'required|numeric|min:0.1',
            'harga' => 'required|numeric|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'warna' => 'nullable|string|max:100',
            'usia' => 'nullable|string|max:100',
            'kesehatan' => 'required|in:sehat,sakit,dalam_perawatan',
            'keterangan' => 'nullable|string|max:1000',
            'status' => 'required|in:tersedia,terjual,disembelih',
        ]);

        $data = $request->except(['gambar', '_token', '_method']);

        if ($request->hasFile('gambar')) {
            // Delete old image if exists
            if ($hewanQurban->gambar && File::exists(public_path('img/hewan/' . $hewanQurban->gambar))) {
                File::delete(public_path('img/hewan/' . $hewanQurban->gambar));
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('img/hewan'), $filename);
            $data['gambar'] = $filename;
        }

        $hewanQurban->update($data);

        return redirect()->route('hewan-qurban.index')->with('success', 'Data hewan qurban berhasil diperbarui!');
    }

    /**
     * Remove the specified hewan qurban.
     */
    public function destroy(HewanQurban $hewanQurban)
    {
        // Delete image file if exists
        if ($hewanQurban->gambar && File::exists(public_path('img/hewan/' . $hewanQurban->gambar))) {
            File::delete(public_path('img/hewan/' . $hewanQurban->gambar));
        }

        $hewanQurban->delete();

        return redirect()->route('hewan-qurban.index')->with('success', 'Data hewan qurban berhasil dihapus!');
    }
}
