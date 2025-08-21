<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::all();

        // Hitung summary
        $totalNilai = $assets->sum('harga_beli');
        $totalAset = $assets->count();
        $terpakai = $assets->where('tipe', 'Terpakai')->count();
        $tersedia = $assets->where('tipe', 'Tersedia')->count();

        // Summary per jenis aset
        $jenisSummary = $assets->groupBy('jenis_aset')->map->count();

        // Summary per project
        $projectSummary = $assets->groupBy('project')->map->count();

        // Summary per lokasi
        $lokasiSummary = $assets->groupBy('lokasi')->map(function ($row) {
            return [
                'count' => $row->count(),
                'total' => $row->sum('harga_beli'),
            ];
        });

        return view('assets.index', compact(
            'assets',
            'totalNilai',
            'totalAset',
            'terpakai',
            'tersedia',
            'jenisSummary',
            'projectSummary',
            'lokasiSummary'
        ));
    }

    public function create()
    {
        return view('assets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required',
            'jenis_aset' => 'required',
            'pic' => 'required',
            'merk' => 'required',
            'nomor_sn' => 'required|unique:assets,nomor_sn',
            'project' => 'required',
            'lokasi' => 'required',
            'tahun_beli' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_sewa' => 'nullable|integer',
        ]);

        Asset::create($request->only([
            'tipe',
            'jenis_aset',
            'pic',
            'merk',
            'nomor_sn',
            'project',
            'lokasi',
            'tahun_beli',
            'harga_beli',
            'harga_sewa'
        ]));

        return redirect()->route('assets.index')->with('success', 'Aset berhasil ditambahkan!');
    }

    public function edit(Asset $asset)
    {
        return view('assets.edit', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'tipe' => 'required',
            'jenis_aset' => 'required',
            'pic' => 'required',
            'merk' => 'required',
            'nomor_sn' => 'required|unique:assets,nomor_sn,' . $asset->id,
            'project' => 'required',
            'lokasi' => 'required',
            'tahun_beli' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_sewa' => 'nullable|integer',
        ]);

        $asset->update($request->only([
            'tipe',
            'jenis_aset',
            'pic',
            'merk',
            'nomor_sn',
            'project',
            'lokasi',
            'tahun_beli',
            'harga_beli',
            'harga_sewa'
        ]));

        return redirect()->route('assets.index')->with('success', 'Aset berhasil diperbarui!');
    }

    public function destroy(Asset $asset)
    {
        try {
            $asset->delete();
            return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('assets.index')->with('error', 'Aset gagal dihapus karena masih terhubung dengan data lain.');
        }
    }
}
