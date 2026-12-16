<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SportsField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SportsFieldController extends Controller
{
    public function index(Request $request)
    {
        $query = SportsField::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_lapangan', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $sportsFields = $query->latest()->paginate(10)->withQueryString();

        return view('admin.sports_fields.index', compact('sportsFields'));
    }

    public function create()
    {
        return view('admin.sports_fields.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|in:Baik,Perlu Perbaikan,Rusak',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['gambar'] = $request->file('gambar')->store('sports-fields', 'public');

        SportsField::create($validated);

        return redirect()->route('admin.sports-fields.index')
            ->with('success', 'Data lapangan berhasil ditambahkan!');
    }

    public function show(SportsField $sportsField)
    {
        return view('admin.sports_fields.show', compact('sportsField'));
    }

    public function edit(SportsField $sportsField)
    {
        return view('admin.sports_fields.edit', compact('sportsField'));
    }

    public function update(Request $request, SportsField $sportsField)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis' => 'required|string|max:100',
            'lokasi' => 'required|string|max:255',
            'kondisi' => 'required|in:Baik,Perlu Perbaikan,Rusak',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($sportsField->gambar) {
                Storage::disk('public')->delete($sportsField->gambar);
            }

            $validated['gambar'] = $request->file('gambar')->store('sports-fields', 'public');
        }

        $sportsField->update($validated);

        return redirect()->route('admin.sports-fields.index')
            ->with('success', 'Data lapangan berhasil diperbarui!');
    }

    public function destroy(SportsField $sportsField)
    {
        if ($sportsField->gambar) {
            Storage::disk('public')->delete($sportsField->gambar);
        }

        $sportsField->delete();

        return redirect()->route('admin.sports-fields.index')
            ->with('success', 'Data lapangan berhasil dihapus!');
    }
}
