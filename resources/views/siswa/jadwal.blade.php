@extends('layouts.app')
@section('title', 'Jadwal Pelajaran')
@section('user_name', 'Ananda Budi')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a href="/siswa" class="btn btn-outline-secondary btn-sm mb-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h3 class="fw-bold text-primary"><i class="fas fa-calendar-alt me-2"></i>Jadwal Pelajaran</h3>
            <p class="text-muted">Kelas 5A - Semester Genap</p>
        </div>
        <i class="fas fa-book-reader fa-3x text-secondary opacity-25"></i>
    </div>

    <div class="row g-4">
        @foreach($jadwal_mingguan as $hari => $mapels)
        <div class="col-md-6 col-lg-4">
            <div class="card card-custom h-100 border-top border-4 
                {{ $hari == 'Senin' ? 'border-primary' : 
                  ($hari == 'Jumat' ? 'border-success' : 'border-info') }}">
                
                <div class="card-header bg-white fw-bold d-flex justify-content-between">
                    <span>{{ $hari }}</span>
                    <i class="fas fa-clock text-muted"></i>
                </div>
                
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($mapels as $m)
                        <li class="list-group-item">
                            <div class="fw-bold text-dark">{{ $m['mapel'] }}</div>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> {{ $m['jam'] }}</small>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection