<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use App\Models\Petugas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ArsipController extends Controller
{
    public function index(Request $request): Response
    {
        $sortable = ['nomor_arsip', 'jenis', 'pemohon_nama', 'kategori', 'tanggal_pembuatan'];

        $sort = $request->string('sort')->toString();
        $sort = in_array($sort, $sortable, true) ? $sort : 'tanggal_pembuatan';

        $dir = strtolower($request->string('dir')->toString()) === 'asc' ? 'asc' : 'desc';

        $query = Arsip::query()->orderBy($sort, $dir)->orderByDesc('id');

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_arsip', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%")
                    ->orWhere('pemohon_nama', 'like', "%{$search}%");
            });
        }

        if ($kategori = $request->string('kategori')->toString()) {
            $query->where('kategori', $kategori);
        }

        if ($tahun = $request->string('tahun')->toString()) {
            $query->whereYear('tanggal_pembuatan', $tahun);
        }

        $arsips = $query->paginate(15)->withQueryString();

        return Inertia::render('Cakra/Arsip/Index', [
            'arsips' => $arsips,
            'filters' => $request->only(['q', 'kategori', 'tahun']),
            'sort' => ['column' => $sort, 'dir' => $dir],
            'stats' => $this->buildStats(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Cakra/Arsip/Create', [
            'nextNomor' => $this->generateNextNomor(),
            'petugasList' => Petugas::query()
                ->where('aktif', true)
                ->orderBy('nama')
                ->pluck('nama')
                ->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor_arsip' => ['required', 'string', 'max:64', Rule::unique('arsips', 'nomor_arsip')],
            'jenis' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Arsip Vital,Arsip Aktif,Arsip Inaktif'],
            'status' => ['required', 'in:Aktif,Kadaluarsa'],
            'tanggal_pembuatan' => ['required', 'date'],
            'masa_berlaku' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
            'pemohon_nama' => ['required', 'string', 'max:255'],
            'pemohon_nik' => ['nullable', 'string', 'max:32'],
            'pemohon_telp' => ['nullable', 'string', 'max:32'],
            'pemohon_alamat' => ['nullable', 'string'],
            'pemohon_rt' => ['nullable', 'string', 'max:16'],
            'pemohon_rw' => ['nullable', 'string', 'max:16'],
            'keperluan' => ['nullable', 'string', 'max:255'],
            'petugas' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'max:10240', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('arsip', 'public');

            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
            $data['file_mime'] = $file->getMimeType();
        }

        $arsip = Arsip::create($data);
        $arsip->refreshLifecycleStatus()->save();

        return redirect()
            ->route('arsip.show', $arsip)
            ->with('success', "Arsip {$arsip->nomor_arsip} berhasil disimpan.");
    }

    public function show(Arsip $arsip): Response
    {
        $arsip->refreshLifecycleStatus()->save();

        return Inertia::render('Cakra/Arsip/Show', [
            'arsip' => $arsip,
        ]);
    }

    public function destroy(Arsip $arsip): RedirectResponse
    {
        if ($arsip->file_path) {
            Storage::disk('public')->delete($arsip->file_path);
        }

        $nomor = $arsip->nomor_arsip;
        $arsip->delete();

        return redirect()
            ->route('arsip.index')
            ->with('success', "Arsip {$nomor} telah dihapus.");
    }

    public function download(Arsip $arsip): BinaryFileResponse|StreamedResponse|RedirectResponse
    {
        if (! $arsip->file_path || ! Storage::disk('public')->exists($arsip->file_path)) {
            return back()->with('error', 'Berkas arsip tidak tersedia.');
        }

        return Storage::disk('public')->download(
            $arsip->file_path,
            $arsip->file_name ?? basename($arsip->file_path)
        );
    }

    private function buildStats(): array
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();

        return [
            'total' => Arsip::count(),
            'baru_bulan_ini' => Arsip::whereDate('created_at', '>=', $monthStart)->count(),
            'kadaluarsa' => Arsip::where('status', 'Kadaluarsa')->count(),
            'per_kategori' => [
                'Arsip Vital' => Arsip::where('kategori', 'Arsip Vital')->count(),
                'Arsip Aktif' => Arsip::where('kategori', 'Arsip Aktif')->count(),
                'Arsip Inaktif' => Arsip::where('kategori', 'Arsip Inaktif')->count(),
            ],
        ];
    }

    private function generateNextNomor(?int $year = null): string
    {
        $year ??= now()->year;

        $last = Arsip::whereYear('tanggal_pembuatan', $year)
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last && preg_match('#DS-(\d+)$#', $last->nomor_arsip, $m)) {
            $next = ((int) $m[1]) + 1;
        }

        return sprintf('ARK/%d/DS-%03d', $year, $next);
    }
}
