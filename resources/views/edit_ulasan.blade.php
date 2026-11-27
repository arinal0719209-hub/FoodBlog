
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Ulasan - FoodBlog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm border-0 p-4">
                    <h3 class="fw-bold mb-4">Edit Ulasan</h3>

                    <form action="{{ route('ulasan.update', $ulasan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control"
                                value="{{ old('nama', $ulasan->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-select" required>
                                <option value="5" {{ $ulasan->rating == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ Sangat Baik</option>
                                <option value="4" {{ $ulasan->rating == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ Baik</option>
                                <option value="3" {{ $ulasan->rating == 3 ? 'selected' : '' }}>⭐⭐⭐ Cukup</option>
                                <option value="2" {{ $ulasan->rating == 2 ? 'selected' : '' }}>⭐⭐ Kurang</option>
                                <option value="1" {{ $ulasan->rating == 1 ? 'selected' : '' }}>⭐ Buruk</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ulasan</label>
                            <textarea name="ulasan" class="form-control" rows="4" required>{{ old('ulasan', $ulasan->ulasan) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-warning text-white">
                            Simpan Perubahan
                        </button>

                        <a href="/#ulasan" class="btn btn-secondary">
                            Kembali
                        </a>
                    </form>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
