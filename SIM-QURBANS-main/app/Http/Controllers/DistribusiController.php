<?php

namespace App\Http\Controllers;

use App\Models\Warga;
use App\Models\Shohibul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DistribusiController extends Controller
{
    /**
     * Display the distribusi page with all warga & shohibul data.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $request->get('tab', 'warga');

        // Build warga query with search/filter
        $wargaQuery = Warga::query();

        if ($request->filled('search')) {
            $search = $request->get('search');
            $wargaQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('rt', 'like', "%{$search}%")
                  ->orWhere('rw', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filter_rt')) {
            $wargaQuery->where('rt', $request->get('filter_rt'));
        }

        if ($request->filled('filter_rw')) {
            $wargaQuery->where('rw', $request->get('filter_rw'));
        }

        $wargas = $wargaQuery->orderBy('rw')->orderBy('rt')->orderBy('nama')->get();
        $shohibuls = Shohibul::orderBy('nama')->get();

        // Statistics
        $totalWarga = Warga::count();
        $totalShohibul = Shohibul::count();
        $totalPenerima = $totalWarga + $totalShohibul;

        $wargaSudah = Warga::where('status_distribusi', 'sudah_terima')->count();
        $shohibulSudah = Shohibul::where('status_distribusi', 'sudah_terima')->count();
        $totalSudah = $wargaSudah + $shohibulSudah;
        $totalBelum = $totalPenerima - $totalSudah;
        $persentase = $totalPenerima > 0 ? round(($totalSudah / $totalPenerima) * 100, 1) : 0;

        // Get unique RT and RW values for filter dropdowns
        $rtList = Warga::whereNotNull('rt')->distinct()->orderBy('rt')->pluck('rt');
        $rwList = Warga::whereNotNull('rw')->distinct()->orderBy('rw')->pluck('rw');

        return view('distribusi', compact(
            'user', 'tab', 'wargas', 'shohibuls',
            'totalPenerima', 'totalSudah', 'totalBelum', 'persentase',
            'wargaSudah', 'shohibulSudah', 'totalWarga', 'totalShohibul',
            'rtList', 'rwList'
        ));
    }

    /**
     * Update warga distribution status.
     * Authorization: Admin, Panitia, or Petugas with matching RW.
     */
    public function updateWargaStatus(Request $request, Warga $warga)
    {
        $user = Auth::user();

        // Authorization check
        if ($user->role === 'petugas') {
            if ($user->rw !== $warga->rw) {
                return back()->with('error', 'Anda hanya dapat mengubah status warga di RW Anda (RW ' . $user->rw . ').');
            }
        }

        $request->validate([
            'status_distribusi' => 'required|in:belum_terima,sudah_terima',
        ]);

        $warga->update([
            'status_distribusi' => $request->status_distribusi,
        ]);

        $statusLabel = $request->status_distribusi === 'sudah_terima' ? 'Sudah Terima' : 'Belum Terima';

        return back()->with('success', "Status distribusi {$warga->nama} berhasil diubah menjadi \"{$statusLabel}\".");
    }

    /**
     * Update shohibul distribution status and upload proof.
     * Authorization: Only Panitia.
     */
    public function updateShohibulStatus(Request $request, Shohibul $shohibul)
    {
        $user = Auth::user();

        // Only panitia can update shohibul status
        if ($user->role !== 'panitia' && $user->role !== 'admin') {
            return back()->with('error', 'Hanya Panitia yang dapat mengubah status distribusi Shohibul.');
        }

        $request->validate([
            'status_distribusi' => 'required|in:belum_terima,sudah_terima',
            'bukti_penerimaan' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $data = [
            'status_distribusi' => $request->status_distribusi,
        ];

        // Handle image upload
        if ($request->hasFile('bukti_penerimaan')) {
            // Delete old image if exists
            if ($shohibul->bukti_penerimaan) {
                Storage::disk('public')->delete($shohibul->bukti_penerimaan);
            }

            $path = $request->file('bukti_penerimaan')->store('bukti-penerimaan', 'public');
            $data['bukti_penerimaan'] = $path;
        }

        $shohibul->update($data);

        $statusLabel = $request->status_distribusi === 'sudah_terima' ? 'Sudah Terima' : 'Belum Terima';

        return back()->with('success', "Status distribusi Shohibul {$shohibul->nama} berhasil diubah menjadi \"{$statusLabel}\".");
    }

    /**
     * Delete proof image for shohibul.
     * Authorization: Only Panitia.
     */
    public function deleteBukti(Shohibul $shohibul)
    {
        $user = Auth::user();

        if ($user->role !== 'panitia' && $user->role !== 'admin') {
            return back()->with('error', 'Hanya Panitia yang dapat menghapus bukti penerimaan.');
        }

        if ($shohibul->bukti_penerimaan) {
            Storage::disk('public')->delete($shohibul->bukti_penerimaan);
            $shohibul->update(['bukti_penerimaan' => null]);
        }

        return back()->with('success', "Bukti penerimaan {$shohibul->nama} berhasil dihapus.");
    }
}
