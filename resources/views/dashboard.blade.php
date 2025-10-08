@extends('layouts.app')

@section('content')
<style>
    .card {
        background: #ffffff;
        border: none;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .stat-card {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.5rem;
    }

    .bg-primary-soft {
        background-color: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }

    .bg-success-soft {
        background-color: rgba(46, 204, 113, 0.1);
        color: #2ecc71;
    }

    .bg-info-soft {
        background-color: rgba(52, 152, 219, 0.1);
        color: #3498db;
    }
    .stat-info h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .stat-info p {
        margin: 0;
        color: #7f8c8d;
        font-size: 0.875rem;
    }

    .welcome-section {
        background: #2563eb;
        color: white;
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 4px 6px rgba(37, 99, 235, 0.1);
    }

    .welcome-section h2 {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 600;
    }
     .welcome-section p {
        margin: 0.5rem 0 0;
        opacity: 0.9;
    }
</style>

<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h2>Selamat Datang, {{ Auth::user()->name }}!</h2>
        <p>Anda adalah <b>
            @if(Auth::user()->role == 'admin')
                Admin
            @elseif(Auth::user()->role == 'karyawan')
                Karyawan
            @else
                User
            @endif
        </b>. Selamat datang di dashboard aplikasi Mail Management. Pantau semua aktivitas Anda di sini.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        @if(Auth::user()->role == 'admin')
            <!-- Cards untuk Admin -->
            <div class="col-md-4">
                <div class="card">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary-soft">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ $totalEmailKaryawan ?? 0 }}</h4>
                            <p>Total Email Karyawan</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="stat-card">
                        <div class="stat-icon bg-success-soft">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ $emailKaryawan ?? 0 }}</h4>
                            <p>Email Aktif</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning-soft">
                            <i class="bi bi-envelope-x-fill"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ $emailNonaktif ?? 0 }}</h4>
                            <p>Email yang Nonaktif</p>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Cards untuk Karyawan -->
            <div class="col-md-4">
                <div class="card">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary-soft">
                            <i class="bi bi-person"></i>
                        </div>
                        <div class="stat-info">
                            <h4>1</h4>
                            <p>Profil Saya</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="stat-card">
                        <div class="stat-icon bg-success-soft">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div class="stat-info">
                            <h4>{{ Auth::user()->email ? '1' : '0' }}</h4>
                            <p>Email Terdaftar</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="stat-card">
                        <div class="stat-icon bg-info-soft">
                            <i class="bi bi-gear"></i>
                        </div>
                        <div class="stat-info">
                            <h4>1</h4>
                            <p>Pengaturan</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Grafik Statistik -->
    <div class="card p-4">
        <h5 class="mb-3">
            @if(Auth::user()->role == 'admin')
                Statistik Karyawan
            @elseif(Auth::user()->role == 'admindepartemen')
                Statistik Departemen
            @else
                Statistik Aktivitas
            @endif
        </h5>
        <canvas id="chartDashboard"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartDashboard').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [
                {
                    label: '2020',
                    data: [85, 87, 90, 88, 92, 89, 91, 93, 88, 90, 87, 89],
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: false,
                    tension: 0.4
                },
                {
                    label: '2021',
                    data: [88, 90, 92, 89, 94, 91, 93, 95, 90, 92, 89, 91],
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    fill: false,
                    tension: 0.4
                },
                {
                    label: '2022',
                    data: [90, 92, 94, 91, 96, 93, 95, 97, 92, 94, 91, 93],
                    borderColor: 'rgba(75, 192, 192, 1)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {
            scales: {
                x: { 
                    title: { display: true, text: 'Bulan' } 
                },
                y: { 
                    title: { display: true, text: 'Persentase' },
                    min: 70,
                    max: 100
                }
            }
        }
    });
</script>
@endsection
