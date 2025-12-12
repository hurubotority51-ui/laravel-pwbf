@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard Administrator</h1>

    <div class="card">
        <div class="card-body">
            <h3>Selamat datang, Administrator!</h3>
            <p>Anda berhasil login sebagai <strong>admin</strong>.</p>

            <hr>

            <h4>Menu Administrator:</h4>
            <ul>
                <li><a href="#">Kelola User</a></li>
                <li><a href="#">Kelola Role</a></li>
                <li><a href="#">Kelola Jenis Hewan</a></li>
                <li><a href="#">Kelola Ras Hewan</a></li>
                <li><a href="#">Kelola Kode Tindakan Terapi</a></li>
            </ul>
        </div>
    </div>
</div>
@endsection
