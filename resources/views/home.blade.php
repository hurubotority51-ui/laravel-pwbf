@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    Dashboard - {{ auth()->user()->nama ?? auth()->user()->name }}
                </div>

                <div class="card-body">
                    @if(session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h5 class="mt-3">
                        Anda login sebagai:
                        <strong class="text-primary">
                            @php
                                // DETEKSI OTOMATIS BERDASARKAN EMAIL (gak perlu kolom role_name!)
                                $email = auth()->user()->email;
                                if ($email === 'admin@admin.com') {
                                    echo 'Administrator';
                                } elseif (str_contains($email, 'dokter')) {
                                    echo 'Dokter';
                                } elseif (str_contains($email, 'perawat')) {
                                    echo 'Perawat';
                                } elseif (str_contains($email, 'resepsionis')) {
                                    echo 'Resepsionis';
                                } else {
                                    echo 'Pemilik';
                                }
                            @endphp
                        </strong>
                    </h5>
                </div>
            </div>

            <div class="mt-4">
                <div class="row">

                    {{-- ADMIN --}}
                    @if(auth()->user()->email === 'admin@admin.com')
                        <div class="col-md-12 mb-3">
                            <a href="{{ route('admin.jenis-hewan.index') }}" class="btn btn-primary btn-lg btn-block">
                                Data Jenis Hewan
                            </a>
                        </div>
                        <div class="col-md-12 mb-3">
                            <a href="{{ route('admin.masterdata.index') }}" class="btn btn-dark btn-lg btn-block">
                                Data Master
                            </a>
                        </div>
                        <div class="col-md-12 mb-3">
                            <a href="{{ route('admin.role.index') }}" class="btn btn-secondary btn-lg btn-block">
                                Manajemen Role
                            </a>
                        </div>
                    @endif

                    {{-- DOKTER --}}
                    @if(str_contains(auth()->user()->email, 'dokter'))
                        <div class="col-md-12 mb-3">
                            <a href="{{ route('dokter.pasien.index') }}" class="btn btn-warning btn-lg btn-block">
                                Data Pasien (Dokter)
                            </a>
                        </div>
                    @endif

                    {{-- PERAWAT --}}
                    @if(str_contains(auth()->user()->email, 'perawat'))
                        <div class="col-md-12 mb-3">
                            <a href="{{ route('perawat.perawatan.index') }}" class="btn btn-success btn-lg btn-block">
                                Data Perawatan (Perawat)
                            </a>
                        </div>
                    @endif

                    {{-- RESEPSIONIS --}}
                    @if(str_contains(auth()->user()->email, 'resepsionis'))
                        <div class="col-md-12 mb-3">
                            <a href="{{ route('resepsionis.pendaftaran.index') }}" class="btn btn-info btn-lg btn-block">
                                Data Pendaftaran
                            </a>
                        </div>
                    @endif

                    {{-- PEMILIK (default semua yang bukan di atas) --}}
                    @if(!in_array(true, [
                        auth()->user()->email === 'admin@admin.com',
                        str_contains(auth()->user()->email, 'dokter'),
                        str_contains(auth()->user()->email, 'perawat'),
                        str_contains(auth()->user()->email, 'resepsionis')
                    ]))
                        <div class="col-md-12 mb-3">
                                Data Hewan Saya
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
