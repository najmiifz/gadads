@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-red-600">📑 Daftar Aset</h1>

@auth
    @if(auth()->user()->isAdmin())
        <a href="{{ route('assets.create') }}" class="bg-red-600 text-white px-4 py-2 rounded">+ Tambah Aset</a>
    @endif
@endauth

{{-- Summary Dashboard --}}
<div class="grid grid-cols-4 gap-4 mt-6">
    <div class="bg-white shadow rounded p-4">
        <h2 class="font-semibold text-gray-700">Total Aset</h2>
        <p class="text-xl font-bold">{{ $totalAset }}</p>
    </div>
    <div class="bg-white shadow rounded p-4">
        <h2 class="font-semibold text-gray-700">Terpakai</h2>
        <p class="text-xl font-bold text-red-600">{{ $terpakai }}</p>
    </div>
    <div class="bg-white shadow rounded p-4">
        <h2 class="font-semibold text-gray-700">Tersedia</h2>
        <p class="text-xl font-bold text-green-600">{{ $tersedia }}</p>
    </div>
    <div class="bg-white shadow rounded p-4">
        <h2 class="font-semibold text-gray-700">Total Nilai Aset</h2>
        <p class="text-xl font-bold text-blue-600">Rp {{ number_format($totalNilai,0,',','.') }}</p>
    </div>
</div>

{{-- Summary Per Jenis --}}
<div class="mt-6">
    <h2 class="text-lg font-bold mb-2">📊 Ringkasan per Jenis Aset</h2>
    <ul class="list-disc ml-6">
        @foreach($jenisSummary as $jenis => $jumlah)
            <li>{{ $jenis }}: <strong>{{ $jumlah }}</strong></li>
        @endforeach
    </ul>
</div>

{{-- Summary Per Project --}}
<div class="mt-6">
    <h2 class="text-lg font-bold mb-2">📊 Ringkasan per Project</h2>
    <ul class="list-disc ml-6">
        @foreach($projectSummary as $project => $jumlah)
            <li>{{ $project }}: <strong>{{ $jumlah }}</strong></li>
        @endforeach
    </ul>
</div>

{{-- Summary Per Lokasi --}}
<div class="mt-6">
    <h2 class="text-lg font-bold mb-2">📊 Ringkasan per Lokasi</h2>
    <ul class="list-disc ml-6">
        @foreach($lokasiSummary as $lokasi => $data)
            <li>{{ $lokasi }}: <strong>{{ $data['count'] }}</strong> aset
                (Rp {{ number_format($data['total'],0,',','.') }})
            </li>
        @endforeach
    </ul>
</div>

{{-- Tabel Data Aset --}}
<table class="min-w-full mt-6 bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Tipe</th>
            <th class="p-2">Jenis</th>
            <th class="p-2">PIC</th>
            <th class="p-2">Merk</th>
            <th class="p-2">Lokasi</th>
            <th class="p-2">Tahun</th>
            <th class="p-2">Harga Beli</th>
            <th class="p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($assets as $asset)
        <tr class="border-t">
            <td class="p-2">{{ $asset->tipe }}</td>
            <td class="p-2">{{ $asset->jenis_aset }}</td>
            <td class="p-2">{{ $asset->pic }}</td>
            <td class="p-2">{{ $asset->merk }}</td>
            <td class="p-2">{{ $asset->lokasi }}</td>
            <td class="p-2">{{ $asset->tahun_beli }}</td>
            <td class="p-2">Rp {{ number_format($asset->harga_beli,0,',','.') }}</td>
            <td class="p-2">
                @if(auth()->user()->isAdmin())
                <a href="{{ route('assets.edit',$asset->id) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('assets.destroy',$asset->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 ml-2">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="p-4 text-center text-gray-500">Belum ada aset</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
