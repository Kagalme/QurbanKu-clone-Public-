<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Only admin can access
        if ($user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $settings = [
            'logo_url' => Setting::getValue('app_logo') ? asset('storage/' . Setting::getValue('app_logo')) : null,
            'logo_path' => Setting::getValue('app_logo'),
            'primary_color' => Setting::getValue('primary_color', '#10b981'),
            'secondary_color' => Setting::getValue('secondary_color', '#f59e0b'),
            'background_color' => Setting::getValue('background_color', '#0c1220'),
            'color_history' => json_decode(Setting::getValue('color_history', '[]'), true) ?: [],
        ];

        return view('pengaturan', compact('user', 'settings'));
    }

    public function updateLogo(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'logo' => 'required|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        // Delete old logo if exists
        $oldLogo = Setting::getValue('app_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        // Store new logo
        $path = $request->file('logo')->store('logos', 'public');
        Setting::setValue('app_logo', $path);

        return back()->with('success', 'Logo berhasil diperbarui!');
    }

    public function removeLogo()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403);
        }

        $oldLogo = Setting::getValue('app_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        Setting::removeKey('app_logo');

        return back()->with('success', 'Logo berhasil dihapus, kembali ke default.');
    }

    public function updateColors(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'primary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'background_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        Setting::setValue('primary_color', $request->primary_color);
        Setting::setValue('secondary_color', $request->secondary_color);
        Setting::setValue('background_color', $request->background_color);

        // Update color history
        $history = json_decode(Setting::getValue('color_history', '[]'), true) ?: [];
        
        // Add new colors to history (avoid duplicates)
        foreach ([$request->primary_color, $request->secondary_color, $request->background_color] as $color) {
            $color = strtolower($color);
            // Remove if already exists
            $history = array_filter($history, fn($c) => strtolower($c) !== $color);
            // Add to beginning
            array_unshift($history, $color);
        }

        // Keep only last 12 colors
        $history = array_slice(array_values($history), 0, 12);
        Setting::setValue('color_history', json_encode($history));

        return back()->with('success', 'Warna berhasil diperbarui!');
    }

    public function resetColors()
    {
        $user = auth()->user();
        if ($user->role !== 'admin') {
            abort(403);
        }

        Setting::removeKey('primary_color');
        Setting::removeKey('secondary_color');
        Setting::removeKey('background_color');

        return back()->with('success', 'Warna berhasil direset ke default.');
    }
}
