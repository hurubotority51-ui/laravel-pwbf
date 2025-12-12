<h1>Dashboard Resepsionis</h1>

<h3>Daftar Pet</h3>
@foreach ($pets as $p)
    <p>{{ $p->nama_pet }} - Pemilik: {{ $p->pemilik->nama_pemilik }}</p>
@endforeach
