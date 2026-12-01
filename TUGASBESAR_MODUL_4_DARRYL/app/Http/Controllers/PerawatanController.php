<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perawatan;

class PerawatanController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'kendaraan_id'      => 'required|exists:kendaraan,id',
            'tanggal'           => 'required|date',
            'jenis_perawatan'   => 'required|string|max:100',
            'perawatan_lainnya' => 'required_if:jenis_perawatan,Lainnya|nullable|string|max:100',
            'keterangan'        => 'required|string',
        ]);

        if ($data['jenis_perawatan'] === 'Lainnya') {
            $data['jenis_perawatan'] = $data['perawatan_lainnya'];
        }

        $perawatan = Perawatan::create($data);

        return redirect()
            ->route('kendaraan.index', ['seri' => $perawatan->kendaraan->nomor_seri])
            ->with('success', 'Perawatan berhasil ditambahkan.');
    }

    public function destroy(Perawatan $perawatan)
    {
        $seri = $perawatan->kendaraan->nomor_seri;
        $perawatan->delete();

        return redirect()->route('kendaraan.index', ['seri' => $seri])
            ->with('success', 'Perawatan berhasil dihapus.');
    }
}
