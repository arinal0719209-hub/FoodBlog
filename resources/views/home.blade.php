<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FoodBlog</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- CSS Kustom Dipisah di Atas -->
    <style>
       .hero-banner {
            background:linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),url("{{ asset('asset/back.jpg') }}") no-repeat center center;
            background-size: cover;
            min-height: 450px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-img-custom {
            height: 200px;
            object-fit: cover;
        }

        .galeri-img-custom {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-light shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning" href="/">FoodBlog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="/">Home</a>
                    <a class="nav-link" href="#artikel">Resep</a>
                    <a class="nav-link" href="#tentang">Tentang</a>
                    <a class="nav-link" href="#galeri">Galeri</a>
                    <a class="nav-link" href="#ulasan">Ulasan</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Banner / Hero Section -->
<div class="p-5 mb-4 rounded-3 text-white text-center position-relative overflow-hidden shadow hero-banner">
    <div class="container-fluid py-5 z-1 position-relative">
        <h1 class="display-4 fw-bold mb-3">Selamat Datang di FoodBlog</h1>
        <p class="fs-5 mb-4 col-lg-8 mx-auto">Temukan berbagai resep makanan sederhana dan lezat.</p>
        <a href="#artikel" class="btn btn-warning btn-lg px-4 text-white fw-bold">Lihat Resep</a>
    </div>
</div>

    <!-- Artikel / Resep Terbaru -->
    <div class="container py-4" id="artikel">
        <h2 class="mb-4 text-center fw-bold">Resep Terbaru</h2>
        <div class="row">
            <!-- Card 1: Brownies -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('asset/brownies.jpg') }}" class="card-img-top card-img-custom" alt="Brownies">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Brownies Coklat</h5>
                        <p class="card-text text-muted">Brownies lembut dan enak.</p>
                        <button type="button" class="btn btn-link text-warning fw-bold text-decoration-none p-0 mt-auto text-start" data-bs-toggle="modal" data-bs-target="#modalBrownies">
                            Baca Selengkapnya &rarr;
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 2: Donat -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('asset/donat.jpg') }}" class="card-img-top card-img-custom" alt="Donat">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Donat Empuk</h5>
                        <p class="card-text text-muted">Donat manis untuk cemilan.</p>
                        <button type="button" class="btn btn-link text-warning fw-bold text-decoration-none p-0 mt-auto text-start" data-bs-toggle="modal" data-bs-target="#modalDonat">
                            Baca Selengkapnya &rarr;
                        </button>
                    </div>
                </div>
            </div>

            <!-- Card 3: Pancake -->
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://images.unsplash.com/photo-1528207776546-365bb710ee93?w=600" class="card-img-top card-img-custom" alt="Pancake">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold">Pancake</h5>
                        <p class="card-text text-muted">Pancake untuk sarapan keluarga.</p>
                        <button type="button" class="btn btn-link text-warning fw-bold text-decoration-none p-0 mt-auto text-start" data-bs-toggle="modal" data-bs-target="#modalPancake">
                            Baca Selengkapnya &rarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

   
<!-- Tentang -->
<div class="container text-center py-5" id="tentang">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-3">Tentang FoodBlog</h2>
            <p class="text-muted">
                FoodBlog merupakan website yang dibuat untuk berbagi
                informasi dan inspirasi seputar dunia kuliner.
                Melalui website ini, pengunjung dapat menemukan berbagai
                resep makanan, tips memasak, serta ide hidangan menarik
                yang bisa dicoba di rumah. FoodBlog hadir untuk menambah
                wawasan dan memberikan inspirasi bagi siapa saja
                yang menyukai dunia kuliner.
            </p>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="p-4 shadow-sm rounded h-100">
                <h5 class="fw-bold">🍰 Berbagi Resep</h5>
                <p class="text-muted mb-0">
                    Menyediakan berbagai resep makanan yang mudah
                    dipahami dan dipraktikkan.
                </p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="p-4 shadow-sm rounded h-100">
                <h5 class="fw-bold">🍜 Inspirasi Kuliner</h5>
                <p class="text-muted mb-0">
                    Memberikan ide makanan menarik untuk dicoba
                    bersama keluarga.
                </p>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="p-4 shadow-sm rounded h-100">
                <h5 class="fw-bold">👩‍🍳 Tips Memasak</h5>
                <p class="text-muted mb-0">
                    Berbagi tips sederhana agar kegiatan memasak
                    menjadi lebih mudah dan menyenangkan.
                </p>
            </div>
        </div>
    </div>
</div>


    <!-- Galeri Section -->
    <div class="container py-5" id="galeri">
        <h2 class="mb-4 text-center fw-bold">Galeri Kuliner</h2>
        <div class="row g-3">
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600" class="img-fluid rounded shadow-sm galeri-img-custom" alt="Galeri 2">
            </div>
            <div class="col-md-4">
                <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=600" class="img-fluid rounded shadow-sm galeri-img-custom" alt="Galeri 3">
            </div>
            <div class="col-md-4">
                <img src="{{ asset('asset/sus.jpg') }}" class="img-fluid rounded shadow-sm galeri-img-custom" alt="Pancake">
            </div>
            <div class="col-md-4">
                <img src="{{ asset('asset/kue.jpg') }}" class="img-fluid rounded shadow-sm galeri-img-custom" alt="Kue">
            </div>
            <div class="col-md-4">
                <img src="{{ asset('asset/mochi.jpg') }}" class="img-fluid rounded shadow-sm galeri-img-custom" alt="Mochi">
            </div>
            <div class="col-md-4">
                <img src="{{ asset('asset/pukis.jpg') }}" class="img-fluid rounded shadow-sm galeri-img-custom" alt="Pukis">
            </div>
        </div>
    </div>


<!-- Ulasan -->
<div class="container py-5" id="ulasan">
    <h2 class="text-center fw-bold mb-2">Ulasan Pengunjung</h2>
    <p class="text-center text-muted mb-4">
        Bagikan pendapat dan pengalamanmu tentang FoodBlog.
    </p>

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <!-- Form Ulasan -->
            <div class="card shadow-sm border-0 p-4 mb-4">
                <h5 class="fw-bold mb-3">Berikan Ulasanmu</h5>

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        Periksa kembali data yang kamu masukkan.
                    </div>
                @endif

                <form action="{{ route('ulasan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control"
                            placeholder="Masukkan nama kamu"
                            value="{{ old('nama') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select" required>
                            <option value="">Pilih rating</option>
                            <option value="5">⭐⭐⭐⭐⭐ Sangat Baik</option>
                            <option value="4">⭐⭐⭐⭐ Baik</option>
                            <option value="3">⭐⭐⭐ Cukup</option>
                            <option value="2">⭐⭐ Kurang</option>
                            <option value="1">⭐ Buruk</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ulasan</label>
                        <textarea name="ulasan" class="form-control" rows="4"
                            placeholder="Tuliskan pendapatmu..."
                            required>{{ old('ulasan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-warning text-white fw-bold">
                        Kirim Ulasan
                    </button>
                </form>
            </div>

            <!-- Daftar Ulasan -->
            <h5 class="fw-bold mb-3">Ulasan Terbaru</h5>

            
            @forelse($ulasans as $item)
            <div class="card shadow-sm border-0 p-3 mb-3">
            <h6 class="fw-bold mb-1">{{ $item->nama }}</h6>
                <p class="text-muted small mb-2">
                Dikirim: {{ $item->created_at->format('d-m-Y H:i') }}
                @if($item->updated_at->gt($item->created_at))
                <br>
                Diedit: {{ $item->updated_at->format('d-m-Y H:i') }}
                @endif
                 </p>
                <p class="text-warning mb-2">{{ str_repeat('⭐', $item->rating) }}</p>
                <p class="text-muted mb-0">{{ $item->ulasan }}</p>

            <!-- Tombol Edit dan Hapus -->
            <div class="d-flex gap-2 mt-3">
                <a href="{{ route('ulasan.edit', $item->id) }}"
                    class="btn btn-sm btn-warning text-white">
                    Edit
                </a>
            <form action="{{ route('ulasan.destroy', $item->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-sm btn-danger">
                    Hapus
                </button>
                </form>
                </div>
            </div>
                @empty

                <p class="text-muted text-center">
                    Belum ada ulasan pengunjung.
                </p>
            @endforelse

        </div>
    </div>
</div>


    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3 mt-4">
        <p class="mb-0">&copy; 2026 FoodBlog. All rights reserved.</p>
    </footer>

    <!-- ================= MODAL / POP-UP PENJELASAN RESEP ================= -->

    <!-- Modal 1: Brownies Coklat -->
    <div class="modal fade" id="modalBrownies" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Resep Brownies Coklat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="https://images.unsplash.com/photo-1606313564200-e75d5e30476c?w=600" class="img-fluid rounded mb-3 galeri-img-custom" alt="Brownies">
                    <p><strong>Deskripsi:</strong> Brownies coklat dengan tekstur lembut, legit, dan rasa coklat pekat yang menggugah selera.</p>
                    <h6 class="fw-bold">Bahan-bahan:</h6>
                    <ul>
                        <li>150 gram dark chocolate</li>
                        <li>100 gram mentega</li>
                        <li>2 butir telur</li>
                        <li>120 gram gula pasir</li>
                        <li>100 gram tepung terigu</li>
                    </ul>
                    <h6 class="fw-bold">Cara Membuat:</h6>
                    <ol>
                        <li>Lelehkan dark chocolate bersama mentega.</li>
                        <li>Kocok telur dan gula hingga larut, lalu masukkan campuran coklat leleh.</li>
                        <li>Masukkan tepung terigu, aduk rata. Tuang ke loyang dan panggang selama 30 menit.</li>
                    </ol>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 2: Donat Empuk -->
    <div class="modal fade" id="modalDonat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Resep Donat Empuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="{{ asset('asset/donat.jpg') }}" class="card-img-top card-img-custom" alt="Donat">
                    <p><strong>Deskripsi:</strong> Donat kentang manis dan empuk yang cocok dipadukan dengan berbagai topping pilihan.</p>
                    <h6 class="fw-bold">Bahan-bahan:</h6>
                    <ul>
                        <li>250 gram tepung terigu protein tinggi</li>
                        <li>100 gram kentang kukus (dihaluskan)</li>
                        <li>1 sdt ragi instan</li>
                        <li>2 sdm gula pasir & 1 butir kuning telur</li>
                        <li>Margarin dan sedikit garam</li>
                    </ul>
                    <h6 class="fw-bold">Cara Membuat:</h6>
                    <ol>
                        <li>Campur tepung, kentang, ragi, gula, dan telur. Uleni hingga setengah kalis.</li>
                        <li>Tambahkan margarin dan garam, uleni sampai kalis elastis. Diamkan 45 menit.</li>
                        <li>Bentuk donat, goreng dengan api kecil hingga kuning keemasan.</li>
                    </ol>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal 3: Pancake -->
    <div class="modal fade" id="modalPancake" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Resep Pancake Sarapan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="https://images.unsplash.com/photo-1528207776546-365bb710ee93?w=600" class="img-fluid rounded mb-3 galeri-img-custom" alt="Pancake">
                    <p><strong>Deskripsi:</strong> Pancake lembut dan praktis untuk menu sarapan keluarga bersama sirup madu dan buah segar.</p>
                    <h6 class="fw-bold">Bahan-bahan:</h6>
                    <ul>
                        <li>150 gram tepung terigu</li>
                        <li>1 sdm baking powder</li>
                        <li>1 sdm gula pasir</li>
                        <li>150 ml susu cair & 1 butir telur</li>
                        <li>2 sdm mentega cair</li>
                    </ul>
                    <h6 class="fw-bold">Cara Membuat:</h6>
                    <ol>
                        <li>Campur bahan kering (terigu, baking powder, gula).</li>
                        <li>Masukkan telur, susu cair, dan mentega cair, aduk perlahan menggunakan whisker.</li>
                        <li>Tuang 1 sendok sayur adonan ke teflon antilengket. Balik saat muncul gelembung, masak hingga matang.</li>
                    </ol>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>