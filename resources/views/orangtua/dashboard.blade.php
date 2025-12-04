@extends('layouts.app')

@section('title', 'Dashboard Wali Murid')
@section('user_name', 'Bpk. Hartono (Wali Murid)')

@section('content')
<div class="row g-4">

    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm" role="alert">
            <h4 class="alert-heading"><i class="fas fa-child me-2"></i>Monitoring Ananda Budi</h4>
            <p>Berikut adalah perkembangan akademik dan administrasi putra/putri Anda di SD Baitul Ihsan.</p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-custom h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-chart-line text-primary me-2"></i> Perkembangan Nilai
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <td>Matematika</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: 90%;">90</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>IPA</td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" role="progressbar" style="width: 85%;">85</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-custom h-100">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-wallet text-success me-2"></i> Status Pembayaran SPP
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($tagihan as $t)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $t['bulan'] }}
                        <span>
                            <span class="badge {{ $t['status'] == 'Lunas' ? 'bg-success' : 'bg-danger' }}">
                                {{ $t['status'] }}
                            </span>
                            <span class="fw-bold ms-2">{{ $t['jumlah'] }}</span>
                        </span>
                    </li>
                    @endforeach
                </ul>
                <button class="btn btn-outline-primary w-100 mt-3">Lihat Riwayat Transaksi</button>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-calendar-day text-warning me-2"></i> Jadwal Sekolah Anak
            </div>
            <div class="card-body">
                <p class="text-muted">Jadwal hari ini (Senin):</p>
                <div class="row">
                    <div class="col-md-3">
                        <div class="p-3 border rounded bg-light text-center">
                            <h6 class="fw-bold">07:00</h6>
                            <small>Matematika</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 border rounded bg-light text-center">
                            <h6 class="fw-bold">09:00</h6>
                            <small>IPA</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection