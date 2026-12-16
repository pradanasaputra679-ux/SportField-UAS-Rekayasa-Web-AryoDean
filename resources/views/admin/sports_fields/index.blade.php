<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lapangan - SportField</title>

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

        .content-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .field-image {
            width: 75px;
            height: 55px;
            object-fit: cover;
            border-radius: 9px;
        }

        .table th {
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-action {
            width: 33px;
            height: 33px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .filter-label {
            font-weight: 600;
            margin-bottom: 7px;
        }

        .pagination {
            margin-bottom: 0;
        }

        @media(max-width: 767px) {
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
                    <h3 class="fw-bold mb-1">
                        Data Lapangan
                    </h3>

                    <p class="text-muted mb-0">
                        Kelola seluruh informasi lapangan olahraga.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-3 mt-md-0">

                    <a href="{{ route('admin.sports-fields.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah Lapangan
                    </a>

                    <a href="{{ route('admin.sports-fields.pdf') }}"
                       class="btn btn-danger"
                       target="_blank">
                        <i class="bi bi-file-earmark-pdf me-1"></i>
                        Cetak PDF
                    </a>

                    <a href="{{ route('admin.sports-fields.export') }}"
                       class="btn btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i>
                        Export Excel
                    </a>

                </div>

            </div>

            {{-- NOTIFIKASI BERHASIL --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}

                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- NOTIFIKASI ERROR --}}
            @if($errors->any())
                <div class="alert alert-danger">

                    <strong>
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Terjadi Kesalahan!
                    </strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            {{-- PENCARIAN DAN FILTER --}}
            <div class="card content-card shadow-sm mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-search text-primary me-2"></i>
                        Pencarian dan Filter Lapangan
                    </h5>

                    <form action="{{ route('admin.sports-fields.index') }}"
                          method="GET">

                        <div class="row g-3">

                            {{-- PENCARIAN --}}
                            <div class="col-md-4">

                                <label class="form-label filter-label">
                                    Cari Lapangan
                                </label>

                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Nama lapangan atau lokasi..."
                                    value="{{ request('search') }}">

                            </div>

                            {{-- FILTER JENIS --}}
                            <div class="col-md-3">

                                <label class="form-label filter-label">
                                    Jenis Olahraga
                                </label>

                                <select name="jenis" class="form-select">

                                    <option value="">
                                        Semua Jenis
                                    </option>

                                    @foreach([
                                        'Futsal',
                                        'Sepak Bola',
                                        'Basket',
                                        'Badminton',
                                        'Tenis',
                                        'Voli',
                                        'Renang',
                                        'Lainnya'
                                    ] as $jenis)

                                        <option value="{{ $jenis }}"
                                            {{ request('jenis') == $jenis ? 'selected' : '' }}>
                                            {{ $jenis }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            {{-- FILTER KONDISI --}}
                            <div class="col-md-3">

                                <label class="form-label filter-label">
                                    Kondisi Lapangan
                                </label>

                                <select name="kondisi" class="form-select">

                                    <option value="">
                                        Semua Kondisi
                                    </option>

                                    <option value="Baik"
                                        {{ request('kondisi') == 'Baik' ? 'selected' : '' }}>
                                        Baik
                                    </option>

                                    <option value="Perlu Perbaikan"
                                        {{ request('kondisi') == 'Perlu Perbaikan' ? 'selected' : '' }}>
                                        Perlu Perbaikan
                                    </option>

                                    <option value="Rusak"
                                        {{ request('kondisi') == 'Rusak' ? 'selected' : '' }}>
                                        Rusak
                                    </option>

                                </select>

                            </div>

                            {{-- TOMBOL CARI DAN RESET --}}
                            <div class="col-md-2 d-flex align-items-end gap-2">

                                <button type="submit"
                                    class="btn btn-primary w-100">
                                    <i class="bi bi-search me-1"></i>
                                    Cari
                                </button>

                                <a href="{{ route('admin.sports-fields.index') }}"
                                   class="btn btn-secondary"
                                   title="Reset Filter">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                </a>

                            </div>

                        </div>

                    </form>

                    {{-- INFORMASI FILTER AKTIF --}}
                    <div class="mt-3 text-muted small">

                        <i class="bi bi-info-circle me-1"></i>

                        Menampilkan
                        <strong>{{ $sportsFields->total() }}</strong>
                        data yang sesuai dengan pencarian dan filter.

                        @if(request()->filled('search') ||
                            request()->filled('jenis') ||
                            request()->filled('kondisi'))

                            <span class="badge bg-primary ms-2">
                                Filter Aktif
                            </span>

                        @endif

                    </div>

                </div>

            </div>

            {{-- TABEL DATA LAPANGAN --}}
            <div class="card content-card shadow-sm">

                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center">

                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-table text-primary me-2"></i>
                                Daftar Lapangan
                            </h5>

                            <p class="text-muted small mb-0">
                                Informasi seluruh lapangan yang terdaftar.
                            </p>
                        </div>

                        <span class="badge bg-primary rounded-pill p-2 mt-2 mt-md-0">
                            Total: {{ $sportsFields->total() }} Lapangan
                        </span>

                    </div>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Gambar</th>
                                    <th>Nama Lapangan</th>
                                    <th>Jenis</th>
                                    <th>Lokasi</th>
                                    <th>Kondisi</th>
                                    <th>Deskripsi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($sportsFields as $index => $field)

                                    <tr>

                                        {{-- NOMOR --}}
                                        <td class="ps-4">
                                            {{ $sportsFields->firstItem() + $index }}
                                        </td>

                                        {{-- GAMBAR --}}
                                        <td>

                                            @if($field->gambar)

                                                <img
                                                    src="{{ asset('storage/' . $field->gambar) }}"
                                                    class="field-image"
                                                    alt="Gambar {{ $field->nama_lapangan }}">

                                            @else

                                                <div class="field-image bg-light d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-image text-muted fs-4"></i>
                                                </div>

                                            @endif

                                        </td>

                                        {{-- NAMA --}}
                                        <td class="fw-semibold">
                                            {{ $field->nama_lapangan }}
                                        </td>

                                        {{-- JENIS --}}
                                        <td>
                                            {{ $field->jenis }}
                                        </td>

                                        {{-- LOKASI --}}
                                        <td>
                                            <i class="bi bi-geo-alt text-danger me-1"></i>
                                            {{ $field->lokasi }}
                                        </td>

                                        {{-- KONDISI --}}
                                        <td>

                                            @if($field->kondisi == 'Baik')

                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>
                                                    Baik
                                                </span>

                                            @elseif($field->kondisi == 'Perlu Perbaikan')

                                                <span class="badge bg-warning text-dark">
                                                    <i class="bi bi-tools me-1"></i>
                                                    Perlu Perbaikan
                                                </span>

                                            @else

                                                <span class="badge bg-danger">
                                                    <i class="bi bi-exclamation-circle me-1"></i>
                                                    Rusak
                                                </span>

                                            @endif

                                        </td>

                                        {{-- DESKRIPSI --}}
                                        <td>
                                            {{ \Illuminate\Support\Str::limit($field->deskripsi, 35) }}
                                        </td>

                                        {{-- TOMBOL AKSI --}}
                                        <td class="text-center">

                                            <div class="d-flex justify-content-center gap-2">

                                                {{-- DETAIL --}}
                                                <a href="{{ route('admin.sports-fields.show', $field->id) }}"
                                                   class="btn btn-info btn-sm text-white btn-action"
                                                   title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                {{-- EDIT --}}
                                                <a href="{{ route('admin.sports-fields.edit', $field->id) }}"
                                                   class="btn btn-warning btn-sm btn-action"
                                                   title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                {{-- HAPUS --}}
                                                <form
                                                    action="{{ route('admin.sports-fields.destroy', $field->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data lapangan ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm btn-action"
                                                        title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    {{-- DATA KOSONG --}}
                                    <tr>
                                        <td colspan="8" class="text-center py-5">

                                            <i class="bi bi-inbox fs-1 text-muted"></i>

                                            <h6 class="fw-bold mt-3">
                                                Data Lapangan Tidak Ditemukan
                                            </h6>

                                            <p class="text-muted mb-3">
                                                Belum ada data yang sesuai dengan pencarian.
                                            </p>

                                            <a href="{{ route('admin.sports-fields.index') }}"
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                                Reset Pencarian
                                            </a>

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

                {{-- PAGINATION --}}
                @if($sportsFields->hasPages())
                    <div class="card-footer bg-white border-0 p-4">

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                            <div class="text-muted small">
                                Menampilkan
                                {{ $sportsFields->firstItem() ?? 0 }}
                                sampai
                                {{ $sportsFields->lastItem() ?? 0 }}
                                dari
                                {{ $sportsFields->total() }}
                                data.
                            </div>

                            <div>
                                {{ $sportsFields->links() }}
                            </div>

                        </div>

                    </div>
                @endif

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
