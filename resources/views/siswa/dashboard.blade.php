@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('user_name', 'Ananda Budi (Siswa)')

@section('content')
<div class="row g-4">
    
    <!-- CARD 1: ABSENSI (Tetap) -->
    <div class="col-md-6 col-lg-3">
        <div class="card card-custom bg-primary text-white h-100">
            <div class="card-body text-center p-4">
                <i class="fas fa-fingerprint fa-4x mb-3"></i>
                
                <h5 class="card-title fw-bold mb-3">Absensi Harian</h5>
                
                <p class="card-text opacity-75 mb-4">
                    Klik tombol di bawah untuk konfirmasi kehadiran Anda hari ini.
                </p>
                
                <a href="/siswa/absensi" class="btn btn-light text-primary fw-bold w-100 shadow py-2">
                    <i class="fas fa-mouse-pointer me-2"></i> Isi Absensi Sekarang
                </a>
            </div>
        </div>
    </div>

    <!-- CARD 2: NILAI (Tetap) -->
    <div class="col-md-6 col-lg-3">
        <div class="card card-custom bg-success text-white h-100">
            <div class="card-body text-center p-4">
                <i class="fas fa-star fa-3x mb-3"></i>
                <h5 class="card-title">Rata-rata Nilai</h5>
                <h2 class="fw-bold">88.5</h2>
                <p class="card-text">Predikat: A (Sangat Baik)</p>
            </div>
        </div>
    </div>

    <!-- CARD 3: TUGAS TERBARU (YANG KITA UBAH JADI OTOMATIS) -->
    <div class="col-md-12 col-lg-6">
        <div class="card card-custom h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-tasks text-warning me-2"></i> Tugas Terbaru</span>
                <!-- Link ke halaman detail tugas -->
                <a href="{{ route('homework.index') }}" class="btn btn-sm btn-outline-warning text-dark" style="font-size: 0.8rem;">
                    Lihat Semua
                </a>
            </div>
            
            <div class="list-group list-group-flush">
                
                @forelse($homeworks as $tugas)
                    <!-- Item Tugas (Looping) -->
                    <a href="{{ route('homework.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                        <div>
                            <!-- Ikon Mapel -->
                            <i class="fas fa-book-open text-primary me-2"></i> 
                            <!-- Judul Tugas -->
                            <span class="fw-bold">{{ $tugas->title }}</span>
                            <br>
                            <!-- Nama Mapel kecil di bawah judul -->
                            <small class="text-muted ms-4">{{ $tugas->subject }}</small>
                        </div>
                        
                        <!-- Badge Logic: Merah kalau Besok/Hari ini, Kuning kalau masih lama -->
                        @php
                            $isUrgent = $tugas->due_date->isToday() || $tugas->due_date->isTomorrow();
                        @endphp
                        
                        <span class="badge rounded-pill {{ $isUrgent ? 'bg-danger' : 'bg-warning text-dark' }}">
                            @if($tugas->due_date->isToday())
                                Hari Ini!
                            @elseif($tugas->due_date->isTomorrow())
                                Besok
                            @else
                                {{ $tugas->due_date->diffForHumans() }}
                            @endif
                        </span>
                    </a>
                @empty
                    <!-- Tampilan kalau tidak ada tugas -->
                    <div class="list-group-item text-center py-4 text-muted">
                        <i class="fas fa-smile fa-2x mb-2 text-warning"></i>
                        <p class="mb-0">Hore! Tidak ada tugas aktif.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    <!-- CARD 4: JADWAL (Tetap - Logic Variable Sudah Cocok) -->
    <div class="col-md-12">
        <div class="card card-custom">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-calendar-alt text-info me-2"></i> Jadwal Pelajaran</span>
                
                <a href="/siswa/jadwal" class="btn btn-sm btn-outline-primary">
                    Lihat Jadwal Penuh <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Hari</th>
                            <th>Mata Pelajaran</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jadwal as $j)
                        <tr>
                            <td>{{ $j['hari'] }}</td>
                            <td class="fw-bold">{{ $j['mapel'] }}</td>
                            <td>{{ $j['jam'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection