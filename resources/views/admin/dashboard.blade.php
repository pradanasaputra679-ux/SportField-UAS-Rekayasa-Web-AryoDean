<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SportField</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #172033;
            min-height: 100vh;
        }

        .brand {
            color: #ffffff;
            font-size: 23px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 16px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 14px;
            font-size: 25px;
        }

        .content-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .table th {
            white-space: nowrap;
        }

        .field-image {
            width: 65px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
        }

        .chart-container {
            position: relative;
            min-height: 280px;
        }

        @media (max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        {{-- SIDEBAR --}}
        <div class="col-md-3 col-lg-2 sidebar p-3">

            <div class="brand mb-4 mt-2">
                <i class="bi bi-trophy-fill text-warning"></i>
                SportField
            </div>

            <p class="text-secondary small fw-bold">
                MENU UTAMA
            </p>

            <a href="{{ route('admin.dashboard') }}" class="active">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.sports-fields.index') }}">
                <i class="bi bi-building me-2"></i>
                Data Lapangan
            </a>

            <hr class="border-secondary">

            <p class="text-secondary small fw-bold">
                AKUN
            </p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="btn btn-outline-danger w-100 text-start">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>

            <div class="text-secondary small mt-5">
                SportField Management System
                <br>
                Version 1.0
            </div>

        </div>

        {{-- MAIN CONTENT --}}
        <div class="col-md-9 col-lg-10 main-content">

            {{-- HEADER --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                <div>
                    <h3 class="fw-bold mb-1">
                        Dashboard Admin
                    </h3>

                    <p class="text-muted mb-0">
                        Selamat datang di Sistem Manajemen SportField.
                    </p>
                </div>

                <div class="mt-3 mt-md-0">
                    <span class="badge bg-primary p-2">
                        <i class="bi bi-person-circle me-1"></i>
                        Administrator
                    </span>
                </div>

            </div>

            {{-- STATISTIK --}}
            <div class="row g-3 mb-4">

                {{-- TOTAL LAPANGAN --}}
                <div class="col-md-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-2">
                                        Total Lapangan
                                    </p>

                                    <h2 class="fw-bold mb-1">
                                        {{ $totalLapangan }}
                                    </h2>

                                    <small class="text-muted">
                                        Seluruh data lapangan
                                    </small>
                                </div>

                                <div class="stat-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-building"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KONDISI BAIK --}}
                <div class="col-md-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-2">
                                        Kondisi Baik
                                    </p>

                                    <h2 class="fw-bold text-success mb-1">
                                        {{ $lapanganBaik }}
                                    </h2>

                                    <small class="text-muted">
                                        Lapangan siap digunakan
                                    </small>
                                </div>

                                <div class="stat-icon bg-success-subtle text-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PERLU PERBAIKAN --}}
                <div class="col-md-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-2">
                                        Perlu Perbaikan
                                    </p>

                                    <h2 class="fw-bold text-warning mb-1">
                                        {{ $lapanganPerbaikan }}
                                    </h2>

                                    <small class="text-muted">
                                        Lapangan dalam perbaikan
                                    </small>
                                </div>

                                <div class="stat-icon bg-warning-subtle text-warning">
                                    <i class="bi bi-tools"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KONDISI RUSAK --}}
                <div class="col-md-6 col-xl-3">
                    <div class="card stat-card shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-muted mb-2">
                                        Kondisi Rusak
                                    </p>

                                    <h2 class="fw-bold text-danger mb-1">
                                        {{ $lapanganRusak }}
                                    </h2>

                                    <small class="text-muted">
                                        Lapangan tidak siap digunakan
                                    </small>
                                </div>

                                <div class="stat-icon bg-danger-subtle text-danger">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- GRAFIK STATISTIK --}}
            <div class="row g-4 mb-4">

                {{-- GRAFIK JENIS LAPANGAN --}}
                <div class="col-lg-7">
                    <div class="card content-card shadow-sm h-100">

                        <div class="card-header bg-white border-0 p-4">
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                                Lapangan Berdasarkan Jenis
                            </h5>

                            <p class="text-muted small mb-0">
                                Jumlah lapangan berdasarkan kategori olahraga.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="jenisChart"></canvas>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- GRAFIK KONDISI LAPANGAN --}}
                <div class="col-lg-5">
                    <div class="card content-card shadow-sm h-100">

                        <div class="card-header bg-white border-0 p-4">
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-pie-chart-fill text-success me-2"></i>
                                Kondisi Lapangan
                            </h5>

                            <p class="text-muted small mb-0">
                                Ringkasan kondisi seluruh lapangan.
                            </p>
                        </div>

                        <div class="card-body">
                            <div class="chart-container">
                                <canvas id="kondisiChart"></canvas>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            {{-- TABEL LAPANGAN TERBARU --}}
            <div class="card content-card shadow-sm">

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center">

                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-clock-history text-primary me-2"></i>
                                Lapangan Terbaru
                            </h5>

                            <p class="text-muted small mb-0">
                                Daftar lima data lapangan terakhir ditambahkan.
                            </p>
                        </div>

                        <a href="{{ route('admin.sports-fields.index') }}"
                           class="btn btn-primary btn-sm mt-3 mt-md-0">

                            <i class="bi bi-eye me-1"></i>
                            Lihat Semua

                        </a>

                    </div>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Gambar</th>
                                    <th>Nama Lapangan</th>
                                    <th>Jenis</th>
                                    <th>Lokasi</th>
                                    <th>Kondisi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($lapanganTerbaru as $field)

                                    <tr>

                                        <td class="ps-4">

                                            @if($field->gambar)

                                                <img
                                                    src="{{ asset('storage/' . $field->gambar) }}"
                                                    class="field-image"
                                                    alt="Gambar lapangan">

                                            @else

                                                <div class="field-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image text-muted"></i>
                                                </div>

                                            @endif

                                        </td>

                                        <td class="fw-semibold">
                                            {{ $field->nama_lapangan }}
                                        </td>

                                        <td>
                                            {{ $field->jenis }}
                                        </td>

                                        <td>
                                            <i class="bi bi-geo-alt text-danger me-1"></i>
                                            {{ $field->lokasi }}
                                        </td>

                                        <td>

                                            @if($field->kondisi == 'Baik')

                                                <span class="badge bg-success">
                                                    Baik
                                                </span>

                                            @elseif($field->kondisi == 'Perlu Perbaikan')

                                                <span class="badge bg-warning text-dark">
                                                    Perlu Perbaikan
                                                </span>

                                            @else

                                                <span class="badge bg-danger">
                                                    Rusak
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-5">

                                            <i class="bi bi-inbox fs-1 text-muted"></i>

                                            <p class="text-muted mt-2 mb-0">
                                                Belum ada data lapangan.
                                            </p>

                                            <a href="{{ route('admin.sports-fields.create') }}"
                                               class="btn btn-primary btn-sm mt-3">
                                                Tambah Lapangan
                                            </a>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="text-center text-muted small mt-4">
                © {{ date('Y') }} SportField Management System.
                All Rights Reserved.
            </div>

        </div>

    </div>
</div>

{{-- JAVASCRIPT --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // DATA GRAFIK BERDASARKAN JENIS LAPANGAN
    const jenisLabels = @json($lapanganPerJenis->pluck('jenis')->values());
    const jenisData = @json($lapanganPerJenis->pluck('total')->values());

    new Chart(document.getElementById('jenisChart'), {
        type: 'bar',

        data: {
            labels: jenisLabels,

            datasets: [{
                label: 'Jumlah Lapangan',
                data: jenisData,
                backgroundColor: '#2563eb',
                borderRadius: 7
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });


    // DATA GRAFIK BERDASARKAN KONDISI LAPANGAN
    new Chart(document.getElementById('kondisiChart'), {
        type: 'doughnut',

        data: {
            labels: [
                'Baik',
                'Perlu Perbaikan',
                'Rusak'
            ],

            datasets: [{
                data: [
                    {{ $lapanganBaik }},
                    {{ $lapanganPerbaikan }},
                    {{ $lapanganRusak }}
                ],

                backgroundColor: [
                    '#16a34a',
                    '#f59e0b',
                    '#dc2626'
                ],

                borderWidth: 2
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

</body>
</html>
