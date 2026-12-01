<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $daftar = Kendaraan::orderBy('id')->get();

        $total  = $daftar->count();
        $aktif  = $daftar->where('status', 'Aktif')->count();
        $servis = $daftar->where('status', 'Servis')->count();

        $dipilih = $daftar->firstWhere('nomor_seri', $request->seri) ?? $daftar->first();

        $riwayat = $dipilih
            ? $dipilih->perawatan()->orderByDesc('tanggal')->orderByDesc('id')->get()
            : collect();

        return view('kendaraan.index', compact('daftar', 'total', 'aktif', 'servis', 'dipilih', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->merge(['nomor_seri' => strtoupper(trim($request->nomor_seri))]);

        $data = $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'jenis'          => 'required|in:Truck,Forklift,Pick-up,Troli',
            'nomor_seri'     => 'required|string|max:50|unique:kendaraan,nomor_seri',
            'status'         => 'required|in:Aktif,Servis',
        ]);

        Kendaraan::create($data);

        return redirect()->route('kendaraan.index', ['seri' => $data['nomor_seri']])
            ->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $request->merge(['nomor_seri' => strtoupper(trim($request->nomor_seri))]);

        $data = $request->validate([
            'nama_kendaraan' => 'required|string|max:100',
            'jenis'          => 'required|in:Truck,Forklift,Pick-up,Troli',
            'nomor_seri'     => 'required|string|max:50|unique:kendaraan,nomor_seri,' . $kendaraan->id,
            'status'         => 'required|in:Aktif,Servis',
        ]);

        $kendaraan->update($data);

        return redirect()->route('kendaraan.index', ['seri' => $data['nomor_seri']])
            ->with('success', 'Kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Kendaraan berhasil dihapus.');
    }
}
