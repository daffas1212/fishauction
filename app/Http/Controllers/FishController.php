<?php

namespace App\Http\Controllers;

use App\Models\Fish;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FishController extends Controller
{
    public function index()
    {
        $fish = Fish::latest()->paginate(10);

        return view('admin.fish.index', compact('fish'));
    }

    public function create()
    {
        return view('admin.fish.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jenis_ikan' => ['required', 'string', 'max:255'],
            'nama'       => ['required', 'string', 'max:255'],
            'ukuran'     => ['required', 'string', 'max:255'],
            'deskripsi'  => ['nullable', 'string'],
            'foto'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('fish', 'public');
        }

        $data['status'] = 'tersedia';
        Fish::create($data);

        return redirect()->route('admin.fish.index')->with('success', 'Data ikan berhasil ditambahkan.');
    }

    public function edit(Fish $fish)
    {
        return view('admin.fish.edit', compact('fish'));
    }

    public function update(Request $request, Fish $fish): RedirectResponse
    {
        // Ikan yang sedang dilelang / terjual: hanya deskripsi yang boleh diubah.
        if ($this->isLocked($fish)) {
            $data = $request->validate(['deskripsi' => ['nullable', 'string']]);
            $fish->update($data);

            return redirect()->route('admin.fish.index')
                ->with('success', 'Data inti dikunci; hanya deskripsi yang diperbarui.');
        }

        $data = $request->validate([
            'jenis_ikan' => ['required', 'string', 'max:255'],
            'nama'       => ['required', 'string', 'max:255'],
            'ukuran'     => ['required', 'string', 'max:255'],
            'deskripsi'  => ['nullable', 'string'],
            'foto'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('foto')) {
            $this->deletePhoto($fish);
            $data['foto'] = $request->file('foto')->store('fish', 'public');
        } elseif ($request->boolean('hapus_foto')) {
            $this->deletePhoto($fish);
            $data['foto'] = null;
        }

        unset($data['hapus_foto']);
        $fish->update($data);

        return redirect()->route('admin.fish.index')->with('success', 'Data ikan berhasil diperbarui.');
    }

    public function destroy(Fish $fish): RedirectResponse
    {
        if ($this->isLocked($fish)) {
            return back()->with('error', 'Ikan berstatus dilelang atau terjual tidak boleh dihapus.');
        }

        $this->deletePhoto($fish);
        $fish->delete();

        return redirect()->route('admin.fish.index')->with('success', 'Data ikan berhasil dihapus.');
    }

    private function isLocked(Fish $fish): bool
    {
        return in_array($fish->status, ['dilelang', 'terjual'], true);
    }

    private function deletePhoto(Fish $fish): void
    {
        if ($fish->foto) {
            Storage::disk('public')->delete($fish->foto);
        }
    }
}
