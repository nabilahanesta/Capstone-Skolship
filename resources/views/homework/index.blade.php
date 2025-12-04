@extends('layouts.app')

@section('title', 'Papan Tugas Digital')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fas fa-clipboard-list text-primary me-2"></i> Papan Informasi Tugas
            </h3>
            <p class="text-muted mb-0" style="font-size: 0.95rem;">
                Cek detail instruksi tugas di sini. Kerjakan dengan teliti ya!
            </p>
        </div>
        
        <!-- Tombol Balik ke Dashboard -->
        <a href="{{ url('/siswa') }}" class="btn btn-outline-secondary btn-sm px-3 rounded-pill">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Grid Card Tugas -->
    <div class="row g-4">
        @forelse($homeworks as $tugas)
            <div class="col-md-6 col-lg-4">
                
                <!-- START CARD -->
                <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden hover-card">
                    
                    <!-- Warna Garis Atas Sesuai Mapel (Opsional, biar cantik) -->
                    <div class="card-header border-0 py-3 d-flex justify-content-between align-items-center bg-white">
                        <!-- Label Mapel -->
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold">
                            {{ $tugas->subject }}
                        </span>
                        
                        <!-- Info Tanggal Posting -->
                        <small class="text-muted">
                            <i class="far fa-calendar me-1"></i> {{ $tugas->created_at->format('d M') }}
                        </small>
                    </div>

                    <div class="card-body pt-0">
                        <!-- Judul Tugas -->
                        <h5 class="card-title fw-bold text-dark mb-3 mt-1" style="font-size: 1.15rem;">
                            {{ $tugas->title }}
                        </h5>
                        
                        <!-- Deskripsi / Instruksi (Bagian ini yang penting "sesuai isi") -->
                        <div class="bg-light p-3 rounded-3 border border-light">
                            <p class="card-text text-secondary mb-0" style="font-size: 0.9rem; line-height: 1.6; white-space: pre-line;">
                                {!! nl2br(e($tugas->description)) !!}
                            </p>
                        </div>
                    </div>

                    <!-- Footer: Deadline -->
                    <div class="card-footer bg-white border-top-0 pb-4 pt-0 px-3">
                        @php
                            $isUrgent = $tugas->due_date->isToday() || $tugas->due_date->isTomorrow();
                        @endphp

                        <div class="d-grid">
                            <button class="btn {{ $isUrgent ? 'btn-danger' : 'btn-warning' }} btn-sm py-2 fw-bold text-white shadow-sm" style="opacity: 0.9; cursor: default;">
                                <i class="far fa-clock me-2"></i>
                                @if($tugas->due_date->isToday())
                                    Dikumpul Hari Ini!
                                @elseif($tugas->due_date->isTomorrow())
                                    Dikumpul Besok
                                @else
                                    Batas Kumpul: {{ $tugas->due_date->translatedFormat('l, d F Y') }}
                                @endif
                            </button>
                        </div>
                    </div>
                </div>
                <!-- END CARD -->

            </div>
        @empty
            <!-- Tampilan Kosong -->
            <div class="col-12">
                <div class="text-center py-5 bg-white rounded-3 shadow-sm border border-dashed">
                    <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-50"></i>
                    <h4 class="fw-bold text-dark">Hore! Semua Tugas Selesai</h4>
                    <p class="text-muted">Tidak ada PR aktif saat ini. Selamat istirahat!</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- CSS Tambahan untuk efek hover halus -->
<style>
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    /* Biar badge mapel warnanya soft */
    .bg-primary.bg-opacity-10 {
        background-color: rgba(13, 110, 253, 0.1) !important;
    }
</style>
@endsection