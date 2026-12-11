@extends('layouts.client')

@section('title', 'Cek Status Pengaduan')

@section('content')
@php
    $statusTiket = (string) data_get($hasil, 'status', '');
@endphp
<div class="row justify-content-center">
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-secondary">Cek Status Pengaduan</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('client.pengaduan.status') }}" method="GET" class="row g-2">
                    <div class="col-sm-9">
                        <input type="text" name="kode" class="form-control"
                               placeholder="Masukkan Kode Tiket (contoh: ADU-20261129-101)"
                               value="{{ $kode ?? '' }}" required>
                    </div>
                    <div class="col-sm-3 d-grid">
                        <button type="submit" class="btn btn-pdam fw-semibold">Cek Tiket</button>
                    </div>
                </form>
            </div>
        </div>

        @if(isset($kode) &&$kode !== '')
            @if($hasil)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="fw-bold text-primary fs-6">{{ data_get($hasil, 'kode_tiket',$kode) }}</span>
                        <span class="badge bg-info text-dark px-3 py-2">{{ $statusTiket !== '' ?$statusTiket : 'Diproses' }}</span>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 small">
                            <div class="col-sm-4 text-muted fw-semibold">ID Pelanggan</div>
                            <div class="col-sm-8">: {{ data_get($hasil, 'id_pelanggan', '-') }}</div>

                            <div class="col-sm-4 text-muted fw-semibold">Nama Pelapor</div>
                            <div class="col-sm-8">: {{ data_get($hasil, 'nama_pelapor', '-') }}</div>

                            <div class="col-sm-4 text-muted fw-semibold">Kategori Keluhan</div>
                            <div class="col-sm-8">: {{ data_get($hasil, 'kategori', '-') }}</div>

                            @if(!empty(data_get($hasil, 'alamat_lokasi')))
                                <div class="col-sm-4 text-muted fw-semibold">Alamat / Patokan Lokasi</div>
                                <div class="col-sm-8">: {{ data_get($hasil, 'alamat_lokasi') }}</div>
                            @endif

                            <div class="col-sm-4 text-muted fw-semibold">Nomor Antrian CSO</div>
                            <div class="col-sm-8">:
                                @if(!empty(data_get($hasil, 'nomor_antrian')))
                                    <span class="badge bg-success">{{ data_get($hasil, 'nomor_antrian') }}</span>
                                @else
                                    <span class="text-muted">Tidak mengambil antrian loket</span>
                                @endif
                            </div>

                            <div class="col-sm-4 text-muted fw-semibold">Waktu Lapor</div>
                            <div class="col-sm-8">: {{ data_get($hasil, 'waktu_lapor', '-') }}</div>

                            <div class="col-sm-4 text-muted fw-semibold">Rincian Keluhan</div>
                            <div class="col-sm-8">: {{ data_get($hasil, 'deskripsi', '-') }}</div>

                            @if(!empty(data_get($hasil, 'catatan_cso')))
                                <div class="col-sm-4 text-muted fw-semibold">Catatan Petugas CSO</div>
                                <div class="col-sm-8">: {{ data_get($hasil, 'catatan_cso') }}</div>
                            @endif
                        </div>

                        <hr class="my-4">

                       <!-- Tahapan Alur Penanganan -->
                        <div class="small">
                            <div class="text-muted fw-semibold mb-2">Tahapan Penanganan:</div>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary">1. Tiket Terdaftar</span>
                                <span class="text-muted">&rarr;</span>
                                <span class="badge {{ str_contains($statusTiket, 'Menunggu') ? 'bg-warning text-dark' : 'bg-primary' }}">
                                    2. Verifikasi / Layanan CSO
                                </span>
                                <span class="text-muted">&rarr;</span>
                                <span class="badge {{ str_contains($statusTiket, 'Teknis') or str_contains($statusTiket, 'Selesai') ? 'bg-primary' : 'bg-light text-muted border' }}">
                                    3. Tindak Lanjut Lapangan
                                </span>
                                <span class="text-muted">&rarr;</span>
                                <span class="badge {{ str_contains($statusTiket, 'Selesai') ? 'bg-success' : 'bg-light text-muted border' }}">
                                    4. Selesai
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning border-0 shadow-sm">
                    Kode tiket <strong>{{ $kode }}</strong> tidak ditemukan atau server belum dapat dijangkau. Pastikan penulisan kode tiket sudah benar.
                </div>
            @endif
        @endif

    </div>
</div>
@endsection