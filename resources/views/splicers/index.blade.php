@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dasbor Splicer</h1>
<canvas id="splicerChart" class="mb-6"></canvas>
<script>
    new Chart(document.getElementById('splicerChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($splicers->pluck('merk')) !!},
            datasets: [{
                label: 'Biaya Servis',
                data: {!! json_encode($splicers->map(fn($s)=>collect($s->servis)->sum('biaya'))) !!},
                backgroundColor: '#3b82f6'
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
            <th class="p-2 border">Total Servis</th>
        </tr>
    </thead>
    <tbody>
        @foreach($splicers as $s)
        <tr>
            <td class="p-2 border">{{ $s->pic }}</td>
            <td class="p-2 border">{{ $s->merk }}</td>
            <td class="p-2 border">{{ $s->nomor_sn }}</td>
            <td class="p-2 border">{{ $s->project }}</td>
            <td class="p-2 border">{{ $s->lokasi }}</td>
            <td class="p-2 border">Rp {{ number_format(collect($s->servis)->sum('biaya')) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
