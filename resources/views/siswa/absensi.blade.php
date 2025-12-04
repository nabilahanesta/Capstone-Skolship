@extends('layouts.app')
@section('title', 'Absensi Harian')
@section('user_name', 'Ananda Budi')

@section('content')
<div class="container mt-4">
    <a href="/siswa" class="btn btn-outline-secondary mb-3">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom text-center p-5">
                
                <h5 class="text-muted mb-4">ABSENSI: {{ date('d F Y') }}</h5>

                <div class="mb-4">
                    <i class="fas fa-clock fa-4x text-primary"></i>
                </div>

                <h1 class="fw-bold display-4 mb-4" id="jam-digital">07:00:00</h1>

                <div id="status-box" class="alert alert-warning">
                    Status: <strong>Belum Absen</strong>
                </div>

                <button onclick="lakukanAbsensi()" id="btn-absen" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                    <i class="fas fa-check-circle me-2"></i> KONFIRMASI KEHADIRAN
                </button>

            </div>
        </div>
    </div>
</div>

<script>
    // Script bikin jam jalan real-time
    function updateJam() {
        const now = new Date();
        const jam = now.getHours().toString().padStart(2, '0');
        const menit = now.getMinutes().toString().padStart(2, '0');
        const detik = now.getSeconds().toString().padStart(2, '0');
        document.getElementById('jam-digital').innerText = `${jam}:${menit}:${detik}`;
    }
    setInterval(updateJam, 1000); // Update tiap detik
    updateJam();

    // Script Simulasi Absen
    function lakukanAbsensi() {
        // 1. Ubah tampilan jadi sukses
        const btn = document.getElementById('btn-absen');
        const status = document.getElementById('status-box');

        // Disable tombol
        btn.disabled = true;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-success');
        btn.innerHTML = '<i class="fas fa-check me-2"></i> SUDAH ABSEN';

        // Ubah Alert
        status.classList.remove('alert-warning');
        status.classList.add('alert-success');
        status.innerHTML = 'Status: <strong>HADIR</strong> (Tercatat: ' + document.getElementById('jam-digital').innerText + ')';

        // 2. Munculin Notif
        alert('Terima kasih! Absensi Anda hari ini berhasil dicatat.');
        
        // 3. (Opsional) Balik ke dashboard
        setTimeout(() => {
            window.location.href = '/siswa';
        }, 2000);
    }
</script>
@endsection