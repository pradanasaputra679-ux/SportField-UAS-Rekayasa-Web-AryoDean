<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lapangan - SportField</title>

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
            color: white;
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
            transition: .3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            padding: 30px;
        }

        .detail-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .field-photo {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 15px;
        }

        .photo-placeholder {
            width: 100%;
            height: 390px;
            background: #e9eef5;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .info-box {
            background: #f8fafc;
            border: 1px solid #e8edf4;
            border-radius: 12px;
            padding: 17px;
            height: 100%;
        }

        .info-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .info-value {
            font-weight: 600;
            color: #172033;
            margin-bottom: 0;
            word-break: break-word;
        }

        .description-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            line-height: 1.8;
            color: #475569;
            white-space: pre-line;
        }

        .section-title {
            font-weight: bold;
            color: #172033;
        }

        .page-heading {
            font-weight: bold;
            color: #172033;
        }

        @media(max-width: 767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 18px;
            }

            .field-photo,
            .photo-placeholder {
                height: 240px;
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

            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard
            </a>

            <a href="{{ route('admin.sports-fields.index') }}" class="active">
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

        {{-- KONTEN UTAMA --}}
        <div class="col-md-9 col-lg-10 main-content">

            {{-- HEADER --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

                <div>
                    <h3 class="page-heading mb-1">
                        <i class="bi bi-card-list text-primary me-2"></i>
                        Detail Lapangan
                    </h3>

                    <p class="text-muted mb-0">
                        Informasi lengkap data lapangan olahraga.
                    </p>
                </div>

                <a href="{{ route('admin.sports-fields.index') }}"
                   class="btn btn-secondary mt-3 mt-md-0">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

            </div>

            {{-- DETAIL LAPANGAN --}}
            <div class="card detail-card shadow-sm">

                <div class="card-body p-4 p-lg-5">

                    <div class="row g-4">

                        {{-- FOTO LAPANGAN --}}
                        <div class="col-lg-5">

                            @if($sportsField->gambar)

                                <img
                                    src="{{ asset('storage/' . $sportsField->gambar) }}"
                                    class="field-photo shadow-sm"
                                    alt="Gambar {{ $sportsField->nama_lapangan }}">

                            @else

                                <div class="photo-placeholder">
                                    <div class="text-center">
                                        <i class="bi bi-image fs-1 text-secondary"></i>
                                        <p class="text-muted mt-2 mb-0">
                                            Gambar belum tersedia
                                        </p>
                                    </div>
                                </div>

                            @endif

                            <div class="mt-3 text-muted small">
                                <i class="bi bi-camera me-1"></i>
                                Foto fasilitas lapangan olahraga
                            </div>

                        </div>

                        {{-- INFORMASI LAPANGAN --}}
                        <div class="col-lg-7">

                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">

                                <div>
                                    <p class="text-primary small fw-bold mb-2">
                                        INFORMASI LAPANGAN
                                    </p>

                                    <h3 class="fw-bold mb-2">
                                        {{ $sportsField->nama_lapangan }}
                                    </h3>
                                </div>

                                {{-- BADGE KONDISI --}}
                                <div>

                                    @if($sportsField->kondisi == 'Baik')

                                        <span class="badge bg-success p-2">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Kondisi Baik
                                        </span>

                                    @elseif($sportsField->kondisi == 'Perlu Perbaikan')

                                        <span class="badge bg-warning text-dark p-2">
                                            <i class="bi bi-tools me-1"></i>
                                            Perlu Perbaikan
                                        </span>

                                    @else

                                        <span class="badge bg-danger p-2">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Rusak
                                        </span>

                                    @endif

                                </div>

                            </div>

                            <hr class="my-4">

                            {{-- INFORMASI UTAMA --}}
                            <h6 class="section-title mb-3">
                                <i class="bi bi-info-circle text-primary me-2"></i>
                                Informasi Utama
                            </h6>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <div class="info-box">

                                        <p class="info-label">
                                            <i class="bi bi-dribbble text-primary me-1"></i>
                                            Jenis Olahraga
                                        </p>

                                        <p class="info-value">
                                            {{ $sportsField->jenis }}
                                        </p>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box">

                                        <p class="info-label">
                                            <i class="bi bi-geo-alt text-danger me-1"></i>
                                            Lokasi Lapangan
                                        </p>

                                        <p class="info-value">
                                            {{ $sportsField->lokasi }}
                                        </p>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box">

                                        <p class="info-label">
                                            <i class="bi bi-calendar-plus text-success me-1"></i>
                                            Tanggal Dibuat
                                        </p>

                                        <p class="info-value">
                                            {{ $sportsField->created_at?->format('d-m-Y H:i') ?? '-' }}
                                        </p>

                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-box">

                                        <p class="info-label">
                                            <i class="bi bi-calendar-check text-warning me-1"></i>
                                            Terakhir Diperbarui
                                        </p>

                                        <p class="info-value">
                                            {{ $sportsField->updated_at?->format('d-m-Y H:i') ?? '-' }}
                                        </p>

                                    </div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <hr class="my-4">

                    {{-- DESKRIPSI --}}
                    <div class="mb-4">

                        <h5 class="section-title mb-3">
                            <i class="bi bi-file-text text-primary me-2"></i>
                            Deskripsi Lapangan
                        </h5>

                        <div class="description-box">

                            {{ $sportsField->deskripsi ?: 'Belum ada deskripsi lapangan.' }}

                        </div>

                    </div>

                    {{-- TOMBOL AKSI --}}
                    <div class="d-flex flex-wrap gap-2 mt-4">

                        <a href="{{ route('admin.sports-fields.edit', $sportsField->id) }}"
                           class="btn btn-warning">
                            <i class="bi bi-pencil-square me-1"></i>
                            Edit Lapangan
                        </a>

                        <a href="{{ route('admin.sports-fields.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali ke Data
                        </a>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
