<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Tambah Produk Baru</h4>
                    </div>
                    <div class="card-body">
                        <a href="#" class="btn btn-secondary mb-3">
                            <i class="bi bi-arrow-left"></i> Kembali ke Data Produk
                        </a>

                        <a href="/admin/dashboard" class="btn btn-primary mb-3">
                            <i class="bi bi-arrow-left"></i> Cek Orderan Masuk
                        </a>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_menu" name="nama_menu" value="{{ old('nama_menu') }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_menu" class="form-label">Jenis Menu <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenis_menu" name="jenis_menu" required>
                                    <option value="">-- Pilih Jenis Menu --</option>
                                    <option value="makanan" {{ old('jenis_menu') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                                    <option value="minuman" {{ old('jenis_menu') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                                    <option value="snack" {{ old('jenis_menu') == 'snack' ? 'selected' : '' }}>Snack</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="harga" name="harga" step="0.01" min="0" value="{{ old('harga') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar Produk <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                                <small class="form-text text-muted">Format: JPG, PNG, JPEG (Max: 2MB)</small>
                            </div>

                            <div class="mb-3">
                                <img id="preview" src="#" alt="Preview Gambar" class="img-thumbnail" style="display: none; max-width: 300px;">
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="reset" class="btn btn-danger">Reset</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-save"></i> Simpan Produk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview gambar sebelum upload
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('preview');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>