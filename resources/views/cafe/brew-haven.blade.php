<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brew Haven - JakBar Cafe Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-banner {
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=1200');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .gallery-img {
            height: 250px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.3s;
        }
        .gallery-img:hover {
            transform: scale(1.05);
        }
        .menu-item {
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            transition: box-shadow 0.3s;
        }
        .menu-item:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .menu-image {
            height: 200px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
        }
        .booking-form {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-coffee"></i> JakBar Cafe Hub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#booking">Booking</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu">Menu</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Banner -->
    <div class="hero-banner">
        <div class="text-center">
            <h1 class="display-3 fw-bold">Brew Haven</h1>
            <p class="lead">
                <i class="fas fa-map-marker-alt"></i> Kebon Jeruk, Jakarta Barat
            </p>
        </div>
    </div>

    <!-- Profile Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2 class="mb-4">Tentang Kami</h2>
                    <p class="lead">Brew Haven adalah surga bagi pencinta kopi artisan dan brunch. Dengan konsep yang cozy dan modern, kami menghadirkan pengalaman kuliner yang unik di tengah kesibukan kota.</p>
                    <p>Terletak di area Kebon Jeruk yang strategis, cafe kami menawarkan berbagai menu brunch all-day yang lezat, dikombinasikan dengan kopi artisan berkualitas tinggi. Tempat yang sempurna untuk meeting, hangout, atau sekedar menikmati me-time Anda.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5><i class="fas fa-clock text-primary"></i> Jam Operasional</h5>
                            <p>Senin - Kamis: 07:00 - 23:00<br>
                            Jumat - Minggu: 07:00 - 00:00</p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-phone text-primary"></i> Kontak</h5>
                            <p>Telepon: (021) 5555-5678<br>
                            Email: hello@brewhaven.id</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Fasilitas</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-wifi text-success"></i> High-Speed WiFi</li>
                                <li><i class="fas fa-plug text-success"></i> Coworking Space</li>
                                <li><i class="fas fa-music text-success"></i> Live Music (Weekend)</li>
                                <li><i class="fas fa-parking text-success"></i> Valet Parking</li>
                                <li><i class="fas fa-baby text-success"></i> Kids Corner</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">Galeri</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <img src="https://images.unsplash.com/photo-1517487881594-2787fef5ebf7?w=500" class="img-fluid gallery-img" alt="Interior">
                    <p class="text-center mt-2"><strong>Ruang Interior - Lantai 1</strong></p>
                </div>
                <div class="col-md-4">
                    <img src="https://images.unsplash.com/photo-1556909212-d5b604d0c90d?w=500" class="img-fluid gallery-img" alt="Coworking">
                    <p class="text-center mt-2"><strong>Coworking Space - Lantai 2</strong></p>
                </div>
                <div class="col-md-4">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=500" class="img-fluid gallery-img" alt="Bar">
                    <p class="text-center mt-2"><strong>Coffee Bar - Lantai 1</strong></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Menu Section -->
    <section id="menu" class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">Menu Kami</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="menu-item">
                        <img src="https://images.unsplash.com/photo-1525610553991-2bede1a236e2?w=500" class="menu-image w-100" alt="Pour Over">
                        <div class="p-3">
                            <h5>V60 Pour Over Coffee</h5>
                            <p class="text-muted mb-2">Metode manual brewing untuk hasil kopi yang clean dan complex</p>
                            <h4 class="text-primary">Rp 42.000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-item">
                        <img src="https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=500" class="menu-image w-100" alt="Cold Brew">
                        <div class="p-3">
                            <h5>Signature Cold Brew</h5>
                            <p class="text-muted mb-2">Cold brew 12 jam dengan rasa smooth dan less acidic</p>
                            <h4 class="text-primary">Rp 38.000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-item">
                        <img src="https://images.unsplash.com/photo-1497534446932-c925b458314e?w=500" class="menu-image w-100" alt="Breakfast">
                        <div class="p-3">
                            <h5>All Day Breakfast</h5>
                            <p class="text-muted mb-2">Scrambled eggs, bacon, sausage, hash brown, dan toast</p>
                            <h4 class="text-primary">Rp 65.000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-item">
                        <img src="https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=500" class="menu-image w-100" alt="Pancakes">
                        <div class="p-3">
                            <h5>Fluffy Pancakes</h5>
                            <p class="text-muted mb-2">Pancake lembut dengan maple syrup dan fresh berries</p>
                            <h4 class="text-primary">Rp 48.000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-item">
                        <img src="https://images.unsplash.com/photo-1482049016688-2d3e1b311543?w=500" class="menu-image w-100" alt="Salad">
                        <div class="p-3">
                            <h5>Caesar Salad Bowl</h5>
                            <p class="text-muted mb-2">Salad segar dengan grilled chicken dan caesar dressing</p>
                            <h4 class="text-primary">Rp 55.000</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="menu-item">
                        <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=500" class="menu-image w-100" alt="Pizza">
                        <div class="p-3">
                            <h5>Margherita Pizza</h5>
                            <p class="text-muted mb-2">Pizza klasik dengan mozzarella, tomato, dan basil</p>
                            <h4 class="text-primary">Rp 72.000</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Section -->
    <section id="booking" class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="booking-form">
                        <h2 class="text-center mb-4">Reservasi Meja</h2>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal & Waktu</label>
                                <input type="datetime-local" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jumlah Orang</label>
                                <select class="form-select" required>
                                    <option value="">Pilih...</option>
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                    <option value="5">5+ Orang</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Meja (Opsional)</label>
                                <select class="form-select">
                                    <option value="">Pilih Meja...</option>
                                    <option value="B01">Meja B01 (Max 2 orang)</option>
                                    <option value="B02">Meja B02 (Max 4 orang)</option>
                                    <option value="B03">Meja B03 (Max 6 orang)</option>
                                    <option value="CW01">Coworking CW01 (Max 4 orang)</option>
                                    <option value="CW02">Coworking CW02 (Max 8 orang)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Catatan Khusus</label>
                                <textarea class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <i class="fas fa-calendar-check"></i> Reservasi Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Jakarta Barat Cafe Hub. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>