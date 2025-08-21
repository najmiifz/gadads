@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dasbor Kendaraan</h1>
<canvas id="taxChart" class="mb-6"></canvas>
<script>
    new Chart(document.getElementById('taxChart'), {
        type: 'doughnut',
        data: {
            labels: ['Lunas','Belum Lunas'],
            datasets: [{
                data: [
                    {{ $vehicles->where('pajak.status','Lunas')->count() }},
                    {{ $vehicles->where('pajak.status','Belum Lunas')->count() }},
                ],
                backgroundColor: ['#10b981','#ef4444']
            }]
        }
    });
</script>
<table class="w-full border">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2 border">PIC</th>
            <th class="p-2 border">Merk</th>
            <th class="p-2 border">Nomor SN</th>
            <th class="p-2 border">Project</th>
            <th class="p-2 border">Lokasi</th>
            <th class="p-2 border">Status Pajak</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vehicles as $v)
        <tr>
            <td class="p-2 border">{{ $v->pic }}</td>
            <td class="p-2 border">{{ $v->merk }}</td>
            <td class="p-2 border">{{ $v->nomor_sn }}</td>
            <td class="p-2 border">{{ $v->project }}</td>
            <td class="p-2 border">{{ $v->lokasi }}</td>
            <td class="p-2 border">{{ $v->pajak['status'] ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
