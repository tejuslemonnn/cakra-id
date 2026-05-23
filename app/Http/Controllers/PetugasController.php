<?php

namespace App\Http\Controllers;

use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PetugasController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Petugas::query()->orderBy('nama');

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Cakra/Petugas/Index', [
            'petugas' => $query->paginate(15)->withQueryString(),
            'filters' => $request->only(['q']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Cakra/Petugas/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        Petugas::create($this->validated($request));

        return redirect()
            ->route('petugas.index')
            ->with('success', 'Petugas berhasil ditambahkan.');
    }

    public function edit(Petugas $petugas): Response
    {
        return Inertia::render('Cakra/Petugas/Edit', [
            'petugas' => $petugas,
        ]);
    }

    public function update(Request $request, Petugas $petugas): RedirectResponse
    {
        $petugas->update($this->validated($request, $petugas->id));

        return redirect()
            ->route('petugas.index')
            ->with('success', "Petugas {$petugas->nama} diperbarui.");
    }

    public function destroy(Petugas $petugas): RedirectResponse
    {
        $nama = $petugas->nama;
        $petugas->delete();

        return redirect()
            ->route('petugas.index')
            ->with('success', "Petugas {$nama} dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:32'],
            'email' => ['nullable', 'email', 'max:255'],
            'aktif' => ['nullable', 'boolean'],
        ]);
    }
}
