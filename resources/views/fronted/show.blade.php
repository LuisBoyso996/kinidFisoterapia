<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $config->site_name}}</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --rosa: #FFC0CB;
            --morado: #800080;
            --azul-cielo: #7e0d8d;
            --blanco: #FFFFFF;
            --gris-claro: #F8F9FA;
        }
      body {
    font-family: 'Roboto', Arial, sans-serif;
    background-color: var(--gris-claro);
}
        
        .navbar {
            background-color: var(--blanco);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand img {
            height: 50px;
        }
     .navbar-nav .nav-link {
  position: relative;
  color: #222222;
  transition: color 0.3s ease;
}

.navbar-nav .nav-link::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0;
  height: 3px;
  background-color: #7c3aed;
  border-radius: 2px;
  transition: width 0.3s ease;
}
.underline-purple {
  border-bottom: 3px solid #7c3aed; /* línea morada */
  display: inline-block; /* para que el ancho se ajuste al texto */
  padding-bottom: 5px; /* espacio entre texto y línea */
}

.navbar-nav .nav-link:hover {
  color: #7c3aed;
}

.navbar-nav .nav-link:hover::after {
  width: 100%;
}

.navbar-nav .nav-link.active {
  color: #7c3aed;
}

.navbar-nav .nav-link.active::after {
  width: 100%;
}

        
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }
        
        .btn-primary {
            background-color: var(--morado);
            border-color: var(--morado);
        }
        
        .btn-primary:hover {
            background-color: #6a0080;
            border-color: #6a0080;
        }
        
        .service-card {
            background-color: var(--blanco);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
        }
        
        .service-icon {
            font-size: 3rem;
            color: var(--morado);
            margin-bottom: 1rem;
        }
        
        .about-section {
            background-color: var(--blanco);
            padding: 5rem 0;
        }
        
        .testimonial-card {
            background-color: var(--gris-claro);
            border-radius: 15px;
            padding: 2rem;
            margin: 1rem;
        }
        
        .testimonial-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--rosa);
        }
        
        .contact-section {
            background: linear-gradient(135deg, var(--azul-cielo) 0%, var(--rosa) 100%);
            color: white;
            padding: 5rem 0;
        }
        
        .footer {
            background-color: var(--morado);
            color: white;
            padding: 3rem 0;
        }
        
       
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-20px) rotate(5deg); }
        }
        
       
        
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .carousel-indicators [data-bs-target] {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    margin: 0 4px;
}

.carousel-indicators .active {
    background-color: var(--morado); /* Usando tu variable */
}

    </style>
</head>
<body>
    <!-- Navbar -->
   <nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="{{ route('welcome') }}">
            <img src="{{ $config->logo_url }}" alt="Logo del Centro" class="hover-scale">
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Inicio</a>
                </li>
              
            </ul>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $config->phone) }}?text={{ urlencode('Hola, me gustaría agendar una cita.') }}" 
               target="_blank" 
               class="btn btn-primary ms-lg-3">
                Reserva una cita
            </a>
        </div>
    </div>
</nav>
<section id="hero" class="position-relative">
    <div id="customCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <!-- Indicadores -->
        <div class="carousel-indicators">
            @foreach($banners as $banner)
                <button type="button" data-bs-target="#customCarousel" data-bs-slide-to="{{ $loop->index }}"
                    class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"
                    aria-label="Slide {{ $loop->iteration }}"></button>
            @endforeach
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            @foreach($banners as $banner)
                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                    <div class="position-relative">
                       <img src="{{ 
    $banner->image_path 
        ? asset('storage/' . $banner->image_path) 
        : ($banner->url_image 
            ? $banner->url_image 
            : asset('images/default-banner.jpg')) 
    }}"
    class="d-block w-100" alt="Banner {{ $loop->iteration }}"
    style="max-height: 600px; object-fit: cover;">

                        <!-- Degradado overlay -->
                        <div class="position-absolute top-0 start-0 w-100 h-100"
                            style="background: linear-gradient(to right, rgba(7, 94, 129, 0.8), rgba(128,0,128,0.8)); z-index: 1;">
                        </div>

                        <!-- Texto -->
                        <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100 text-white text-center"
                            style="z-index: 2;">
                            <h1 class="display-5 fw-bold">{{ $banner->title ?? 'Título no disponible' }}</h1>
                            <p class="lead">{{ $banner->subtitle ?? 'Subtítulo no disponible' }}</p>
                            @if($banner->link)
                                <a href="{{ $banner->link }}" target="_blank" class="btn btn-light text-dark btn-lg mt-2 px-4 py-2 hover-scale">Ver más</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Controles -->
        <button class="carousel-control-prev" type="button" data-bs-target="#customCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#customCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</section>
    


 
 

  <section class="py-5" style="background-color: #f9fafb;">
    <div class="container-fluid px-4 px-md-5">
        <h1 class="mb-4 fw-bold text-secondary text-center " style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            {{ $post->title }}
        </h1>

        <p class="text-muted fst-italic mb-4 text-center" style="font-size: 0.9rem;">
            Publicado hace {{ $post->created_at?->diffForHumans() ?? 'fecha no disponible' }}
        </p>

       
            <img src="{{ 
    $post->image_url 
        ? asset('storage/' . $post->image_url) 
        : ($post->url_image 
            ? $post->url_image 
            : asset('images/default-banner.jpg')) 
    }}" alt="{{ $post->title }}" class="img-fluid rounded shadow-sm mb-4" style="object-fit: cover; max-height: 400px; width: 100%;" />
       

        <article class="mb-5 text-center" style="color: #333; line-height: 1.7; white-space: pre-line; font-size: 1.125rem; font-family: 'Georgia', serif;">
            {{ $post->content }}
        </article>

        <a href="{{ route('welcome')}}" class="btn btn-outline-primary">
            &larr; Volver atrás
        </a>
    </div>
</section>


   
    <!-- Footer -->
  <footer class="footer bg-dark text-white pt-5 pb-4">
    <div class="container">
        <div class="row text-center text-md-start align-items-start">

            <!-- Columna izquierda: Contacto -->
            <div class="col-md-4 mb-4">
                <h5>Contacto</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>{{$config->address}}</li>
                    <li class="mb-2"><i class="fas fa-phone me-2"></i>{{$config->phone}}</li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i>{{$config->email}}</li>
                </ul>
            </div>

            <!-- Columna central: Horario -->
            <div class="col-md-4 mb-4 text-center">
                <h5>Horario</h5>
                <ul class="list-unstyled">
                    @foreach ($horarios as $item)
                        <li class="mb-2">{{$item->day}} - {{$item->hours}}</li>
                    @endforeach
                    
                  
                </ul>
            </div>

            <!-- Columna derecha: Redes Sociales -->
            <div class="col-md-4 mb-4 text-md-end text-center">
                <h5>Síguenos</h5>
                <div>
                    <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white me-3"><i class="fab fa-whatsapp fa-lg"></i></a>
                </div>
            </div>

        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

        <div class="text-center">
    <p class="mb-0">
        © 2025 {{$config->site_name}}. Todos los derechos reservados. <br>
        Desarrollado por <a  class="text-white fw-bold text-decoration-underline">WebSpark</a>
    </p>
</div>
    </div>
</footer>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    
</body>
</html>

