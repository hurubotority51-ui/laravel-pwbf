<h1>Dashboard Pemilik</h1>

<h3>Pet Anda</h3>
@foreach ($pets as $p)
    <p>{{ $p->nama_pet }} ({{ $p->ras->nama_ras }})</p>
@endforeach

<h3>Riwayat Rekam Medis</h3>
@foreach ($rekamMedis as $rm)
    <p>Pet ID: {{ $rm->idpet }} | Diagnosa: {{ $rm->diagnosa }}</p>
@endforeach
