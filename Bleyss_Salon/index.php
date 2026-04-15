<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bleyss Salón</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Estilos generales */
        body { font-family: 'Segoe UI', sans-serif; background-color: #fff; color: #000; }

        /* Navbar estilo boceto */
        .navbar { border-bottom: 2px solid #000; padding: 1rem 2rem; background: #fff !important; }
        .navbar-brand { font-weight: bold; font-size: 1.8rem; text-transform: uppercase; }

        /* Sección Hero */
        .hero-section {
            position: relative;
            height: 70vh;
            background-image: url('https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1374&q=80');
            background-size: cover;
            background-position: center;
        }
        .hero-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex; align-items: center; justify-content: center;
        }

        /* Secciones del boceto */
        .section-title {
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 40px;
            text-decoration: underline;
        }

        .service-card {
            border: 2px solid #000;
            border-radius: 0;
            transition: 0.3s;
        }
        .service-card img {
            border-bottom: 2px solid #000;
            height: 200px;
            object-fit: cover;
        }

        /* Footer / Info según boceto */
        .info-footer {
            border-top: 2px solid #000;
            background: #f8f9fa;
            padding: 50px 0;
        }
        .info-box {
            border: 2px solid #000;
            padding: 20px;
            height: 100%;
        }
        .map-placeholder {
            width: 100%;
            height: 200px;
            background: #eee;
            border: 2px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Bleyss</a>
            <div class="ms-auto">
                <a href="#servicios" class="btn btn-link text-dark text-decoration-none fw-bold me-3">Servicios</a>
                <button type="button" class="btn btn-dark px-4" onclick="window.location.href='login.php'">
                    Acceder
                </button>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="hero-overlay">
            <div class="container text-center text-white">
                <h1 class="display-2 fw-bold">Bienvenidos a <br> Bleyss Salón</h1>
            </div>
        </div>
    </header>

    <section id="servicios" class="container py-5">
        <h2 class="section-title">Nuestros Servicios</h2>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card service-card">
                    <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=500&q=80" alt="Corte">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Corte de Cabello</h5>
                        <p class="card-text">Estilo y tendencia para tu cabello.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card service-card">
                    <img src="https://images.unsplash.com/photo-1620331311520-246422fd82f9?auto=format&fit=crop&w=500&q=80" alt="Color">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Colorimetría</h5>
                        <p class="card-text">Tintes y efectos de color premium.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card service-card">
                    <img src="https://images.unsplash.com/photo-1521590832167-7bcbfaa6381f?auto=format&fit=crop&w=500&q=80" alt="Uñas">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Manicura</h5>
                        <p class="card-text">Cuidado y diseño para tus uñas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card service-card">
                    <img src="https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=500&q=80" alt="Facial">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Tratamientos</h5>
                        <p class="card-text">Limpieza facial y masajes.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="info-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-box">
                        <h4 class="fw-bold mb-3">Horarios de atención</h4>
                        <ul class="list-unstyled lead">
                            <li><i class="bi bi-clock me-2"></i> Lunes a Viernes: 9am - 6pm</li>
                            <li><i class="bi bi-clock me-2"></i> Sábados: 9am - 1pm</li>
                            <li class="text-muted"><i class="bi bi-x-circle me-2"></i> Domingos: Cerrado</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-box">
                        <h4 class="fw-bold mb-3">Contacto y Ubicación</h4>
                        <p><i class="bi bi-telephone-fill me-2"></i> Teléfono: 4701-2204</p>
                        <p><i class="bi bi-geo-alt-fill me-2"></i> Ubicación: Ciudad de Guatemala</p>
                        <div class="mb-3">
                            <span class="fw-bold me-2">Redes sociales:</span>
                            <a href="#" class="text-dark me-2"><i class="bi bi-facebook fs-4"></i></a>
                            <a href="#" class="text-dark"><i class="bi bi-instagram fs-4"></i></a>
                        </div>
                        <div class="map-placeholder">
                            <span class="text-muted fw-bold">[ MAPA AQUÍ ]</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <small>© 2026 Bleyss Salón - Todos los derechos reservados.</small>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>