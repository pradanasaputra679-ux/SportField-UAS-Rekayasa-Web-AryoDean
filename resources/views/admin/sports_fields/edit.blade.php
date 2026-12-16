<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lapangan - SportField</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fb;
            font-family: Arial, sans-serif;
            color: #172033;
        }

        .page-header {
            background: linear-gradient(135deg, #172033, #263b60);
            color: white;
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0,0,0,.05);
            border: 1px solid #edf0f5;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 22px;
            color: #172033;
        }

        .form-label {
            font-weight: 600;
            color: #26344d;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            padding: 11px 13px;
            border-radius: 9px;
            border-color: #dce2ec;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4778d9;
            box-shadow: 0 0 0 .2rem rgba(71,120,217,.12);
        }

        .preview-image {
            width: 220px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid #edf0f5;
        }

        .image-box {
            background: #f7f9fc;
            border: 1px solid #e8edf5;
            border-radius: 12px;
            padding: 18px;
        }

        .upload-info {
            background: #f4f7fc;
            border: 1px dashed #b9c8df;
            border-radius: 10px;
            padding: 12px;
            margin-top: 10px;
        }

        .btn-save {
            background: #16a36a;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 22px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: #128353;
            color: white;
        }

        .btn-back {
            border-radius: 9px;
            padding: 10px 18px;
        }

        .required {
            color: #dc3545;
        }

        .footer-text {
            color: #8a94a6;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="container py-4 py-md-5">

    <!-- Header -->
    <div class="page-header">

        <a href="{{ route('admin.sports-fields.index') }}"
           class="btn btn-outline-light btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

        <h3 class="fw-bold mb-2">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Data Lapangan
        </h3>

        <p class="mb-0 text-white-50">
            Perbarui informasi dan kondisi lapangan olahraga.
        </p>

    </div>

    <!-- Form Card -->
    <div class="form-card">

        <div class="section-title">
            <i class="bi bi-card-list me-2 text-primary"></i>
            Informasi Lapangan
        </div>

        <!-- Error Validation -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Perubahan belum berhasil disimpan!</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.sports-fields.update', $sportsField->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- Nama Lapangan -->
            <div class="mb-4">

                <label class="form-label">
                    Nama Lapangan <span class="required">*</span>
                </label>

                <input type="text"
                       name="nama_lapangan"
                       class="form-control @error('nama_lapangan') is-invalid @enderror"
                       value="{{ old('nama_lapangan', $sportsField->nama_lapangan) }}"
                       placeholder="Masukkan nama lapangan"
                       required>

                @error('nama_lapangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Gambar Saat Ini -->
            <div class="mb-4">

                <label class="form-label">Gambar Lapangan Saat Ini</label>

                <div class="image-box">

                    @if ($sportsField->gambar)
                        <img src="{{ asset('storage/'.$sportsField->gambar) }}"
                             class="preview-image"
                             alt="Gambar {{ $sportsField->nama_lapangan }}">
                    @else
                        <div class="text-muted py-3">
                            <i class="bi bi-image fs-1 d-block mb-2"></i>
                            Belum ada gambar lapangan.
                        </div>
                    @endif

                    <div class="mt-3">
                        <small class="text-muted">
                            Gambar yang tersimpan saat ini.
                        </small>
                    </div>

                </div>

            </div>

            <!-- Ganti Gambar -->
            <div class="mb-4">

                <label class="form-label">Ganti Gambar (Opsional)</label>

                <input type="file"
                       name="gambar"
                       class="form-control @error('gambar') is-invalid @enderror"
                       accept="image/jpeg,image/png,image/webp">

                <div class="upload-info">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Kosongkan jika tidak ingin mengganti gambar.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </small>
                </div>

                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <div class="row">

                <!-- Jenis Olahraga -->
                <div class="col-md-6 mb-4">

                    <label class="form-label">
                        Jenis Olahraga <span class="required">*</span>
                    </label>

                    <select name="jenis"
                            class="form-select @error('jenis') is-invalid @enderror"
                            required>

                        @foreach(['Futsal', 'Sepak Bola', 'Basket', 'Badminton', 'Tenis', 'Voli', 'Renang', 'Lainnya'] as $jenis)

                            <option value="{{ $jenis }}"
                                {{ old('jenis', $sportsField->jenis) == $jenis ? 'selected' : '' }}>
                                {{ $jenis }}
                            </option>

                        @endforeach

                    </select>

                    @error('jenis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

                <!-- Kondisi -->
                <div class="col-md-6 mb-4">

                    <label class="form-label">
                        Kondisi Lapangan <span class="required">*</span>
                    </label>

                    <select name="kondisi"
                            class="form-select @error('kondisi') is-invalid @enderror"
                            required>

                        @foreach(['Baik', 'Perlu Perbaikan', 'Rusak'] as $kondisi)

                            <option value="{{ $kondisi }}"
                                {{ old('kondisi', $sportsField->kondisi) == $kondisi ? 'selected' : '' }}>
                                {{ $kondisi }}
                            </option>

                        @endforeach

                    </select>

                    @error('kondisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                </div>

            </div>

            <!-- Lokasi -->
            <div class="mb-4">

                <label class="form-label">
                    Lokasi Lapangan <span class="required">*</span>
                </label>

                <input type="text"
                       name="lokasi"
                       class="form-control @error('lokasi') is-invalid @enderror"
                       value="{{ old('lokasi', $sportsField->lokasi) }}"
                       placeholder="Contoh: Tangerang Selatan"
                       required>

                @error('lokasi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <!-- Deskripsi -->
            <div class="mb-4">

                <label class="form-label">Deskripsi Lapangan</label>

                <textarea name="deskripsi"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          rows="5"
                          placeholder="Masukkan informasi tambahan mengenai lapangan...">{{ old('deskripsi', $sportsField->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <hr class="my-4">

            <!-- Buttons -->
            <div class="d-flex flex-wrap gap-2 justify-content-end">

                <a href="{{ route('admin.sports-fields.index') }}"
                   class="btn btn-outline-secondary btn-back">
                    <i class="bi bi-x-circle me-1"></i>
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

    <!-- Footer -->
    <div class="text-center mt-4 footer-text">
        © {{ date('Y') }} SportField - Sistem Informasi Manajemen Lapangan Olahraga
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
