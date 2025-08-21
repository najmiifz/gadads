@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-blue-600">✏️ Edit Aset</h1>

<form action="{{ route('assets.update',$asset->id) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
    @csrf
    @method('PUT')
    <div><label>Tipe</label><input type="text" name="tipe" class="w-full border p-2 rounded" value="{{ $asset->tipe }}"></div>
    <div><label>Jenis</label><input type="text" name="jenis_aset" class="w-full border p-2 rounded" value="{{ $asset->jenis_aset }}"></div>
    <div><label>PIC</label><input type="text" name="pic" class="w-full border p-2 rounded" value="{{ $asset->pic }}"></div>
    <div><label>Merk</label><input type="text" name="merk" class="w-full border p-2 rounded" value="{{ $asset->merk }}"></div>
    <div><label>Nomor SN</label><input type="text" name="nomor_sn" class="w-full border p-2 rounded" value="{{ $asset->nomor_sn }}"></div>
    <div><label>Project</label><input type="text" name="project" class="w-full border p-2 rounded" value="{{ $asset->project }}"></div>
    <div><label>Lokasi</label><input type="text" name="lokasi" class="w-full border p-2 rounded" value="{{ $asset->lokasi }}"></div>
    <div><label>Tahun</label><input type="number" name="tahun_beli" class="w-full border p-2 rounded" value="{{ $asset->tahun_beli }}"></div>
    <div><label>Harga Beli</label><input type="number" name="harga_beli" class="w-full border p-2 rounded" value="{{ $asset->harga_beli }}"></div>
    <div><label>Harga Sewa</label><input type="number" name="harga_sewa" class="w-full border p-2 rounded" value="{{ $asset->harga_sewa }}"></div>
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
