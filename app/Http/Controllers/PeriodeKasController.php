<?php

namespace App\Http\Controllers;

use App\Models\PeriodeKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeriodeKasController extends Controller
{
    public function index()
    {
        $daftar = PeriodeKas::withCount('pembayaran')
            ->orderByDesc('tahun')->orderByDesc('bulan')->paginate(12);

        return view('periode.index', compact('daftar'));
    }

    public function create()
    {
        return view('periode.form', ['periode' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            $this->pastikanSatuAktif($data);
            PeriodeKas::create($data);
        });

        return redirect()->route('periode.index')->with('success', 'Periode kas berhasil ditambahkan.');
    }

    public function edit(PeriodeKas $periode)
    {
        return view('periode.form', compact('periode'));
    }

    public function update(Request $request, PeriodeKas $periode)
    {
        $data = $this->validated($request, $periode);

        DB::transaction(function () use ($data, $periode) {
            $this->pastikanSatuAktif($data, $periode);
            $periode->update($data);
        });

        return redirect()->route('periode.index')->with('success', 'Periode kas berhasil diperbarui.');
    }

    public function destroy(PeriodeKas $periode)
    {
        if ($periode->pembayaran()->exists()) {
            return back()->with('error', 'Periode ini sudah memiliki data pembayaran sehingga tidak bisa dihapus.');
        }

        $periode->delete();

        return redirect()->route('periode.index')->with('success', 'Periode kas berhasil dihapus.');
    }

    private function validated(Request $request, ?PeriodeKas $periode = null): array
    {
        return $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12',
                Rule::unique('periode_kas', 'bulan')
                    ->where('tahun', $request->input('tahun'))
                    ->ignore($periode?->id_periode, 'id_periode')],
            'tahun' => 'required|integer|between:2000,2100',
            'nominal_kas' => 'required|numeric|gt:0|max:9999999999',
            'status_periode' => 'required|in:aktif,nonaktif',
        ], [
            'bulan.unique' => 'Periode bulan dan tahun tersebut sudah ada.',
        ]);
    }

    /** Hanya satu periode yang aktif pada satu waktu. */
    private function pastikanSatuAktif(array $data, ?PeriodeKas $periode = null): void
    {
        if ($data['status_periode'] === 'aktif') {
            PeriodeKas::where('status_periode', 'aktif')
                ->when($periode, fn ($q) => $q->where('id_periode', '!=', $periode->id_periode))
                ->update(['status_periode' => 'nonaktif']);
        }
    }
}
