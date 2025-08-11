<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fisioterapia y Estimulación</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
        --rosa: {{ $config->color_one ?? '#7c136b' }};
        --morado: {{ $config->color_two ?? '#3fced3' }};
        --azul-cielo: {{ $config->color_tree ?? '#7e0d8d' }};
        --blanco: {{ $config->color_four ?? '#FFFFFF' }};
        --gris-claro: {{ $config->color_five ?? '#F8F9FA' }};
        --color-seis: {{ $config->color_six ?? '#1866b4ff' }};
        --color-siete: {{ $config->color_seven ?? '#1866b4ff' }};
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
  background-color:{{ $config->color_six ?? '#1866b4ff' }};
  border-radius: 2px;
  transition: width 0.3s ease;
}
.underline-purple {
  border-bottom: 3px solid {{ $config->color_six ?? '#1866b4ff' }}; /* línea morada */
  display: inline-block; /* para que el ancho se ajuste al texto */
  padding-bottom: 5px; /* espacio entre texto y línea */
}

.navbar-nav .nav-link:hover {
  color:{{ $config->color_six ?? '#1866b4ff' }};
}

.navbar-nav .nav-link:hover::after {
  width: 100%;
}

.navbar-nav .nav-link.active {
  color: {{ $config->color_six ?? '#1866b4ff' }};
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
            color: {{ $config->color_four ?? '#1866b4ff' }};
        }
        
        .btn-primary:hover {
            background-color: {{ $config->color_two ?? '#1866b4ff' }};
            border-color: #0eafaf;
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
           
            object-fit: cover;
           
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
        <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
   <img 
  src="{{ !empty($config->logo_url) ? $config->logo_url : asset('images/default-logo.png') }}" 
  alt="Logo del Centro" 
  class="hover-scale" 
  style="height: 80px; width: auto;">
    <span class="ms-2 fw-bold" style="color: {{ $config->color_six ?? '#1866b4ff' }}; font-size: 1.25rem;">
  {{ !empty($config->site_name) ? $config->site_name : 'Nombre por defecto' }}
</span>
</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('welcome') ? 'active' : '' }}" href="{{ route('welcome') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('servicios*') ? 'active' : '' }}" href="#servicios">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('nosotros*') ? 'active' : '' }}" href="#nosotros">Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('blog*') ? 'active' : '' }}" href="#blog">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('testimonios*') ? 'active' : '' }}" href="#testimonios">Testimonios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark {{ request()->is('contacto*') ? 'active' : '' }}" href="#contacto">Contacto</a>
                </li>
            </ul>
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $config->phone) ? $config->phone : '1111111111'}}?text={{ urlencode('Hola, me gustaría agendar una cita.') }}" 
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
                                <a href="{{ $banner->link }}" target="_blank" class="btn btn-light  btn-lg mt-2 px-4 py-2 hover-scale" style="background-color: {{ $config->color_two }} ; color:{{ $config->color_seven }}">{{$banner->name_button}}</a>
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









    <!-- Services Section -->
    <section id="servicios" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-3 underline-purple" style="color: {{ $config->color_tree ?? '#000' }}">Nuestros Servicios</h2>
            <p class="text-muted">Ofrecemos tratamientos especializados para diversas necesidades infantiles</p>
        </div>
        
        <div class="row">
            @forelse ($services as $service)
                <div class="col-md-4">
                    <div class="service-card">
                        <div class="service-icon mb-3 text-center" style="font-size: 2.5rem; color: {{ $config->color_tree}};">
                            <i class="{{ $service->icon }}"></i>
                        </div>

                        @if($service->image_path)
                            <img src="{{ asset('storage/' . $service->image_path) }}" 
                                 alt="{{ $service->description ?? 'Imagen del servicio' }}" 
                                 class="img-fluid rounded mb-3" 
                                 style="width: 100%; height: 200px; object-fit: cover;">
                        @elseif($service->url_image)
                            <img src="{{ $service->url_image }}" 
                                 alt="{{ $service->description ?? 'Imagen del servicio' }}" 
                                 class="img-fluid rounded mb-3" 
                                 style="width: 100%; height: 200px; object-fit: cover;">
                        @else
                            <!-- Imagen por defecto o espacio vacío -->
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center mb-3" 
                                 style="width: 100%; height: 200px; border-radius: 0.25rem;">
                                Sin imagen
                            </div>
                        @endif

                       <h2 class="text-center">{{ $service->category->name ?? 'Sin categoría' }}</h2>
                        <p>{{ $service->description ?? '' }}</p>

                        @if($service->link && $service->name_button)
    <a href="{{ $service->link }}" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
        {{ $service->name_button }}
    </a>
@endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">No hay servicios disponibles por el momento.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>


    <!-- About Section -->
    @if (!empty($nosotros) && $nosotros->title)
    <section id="nosotros" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="{{ 
    $nosotros->image_path 
        ? asset('storage/' . $nosotros->image_path) 
        : ($nosotros->url_image 
            ? $nosotros->url_image 
            : asset('images/default-banner.jpg')) 
    }}" alt="Equipo de terapeutas sonrientes en el centro de rehabilitación infantil" class="img-fluid rounded floating" style="width: 100%;">
                 </div>
                <div class="col-lg-6">
                    <h2 class="mb-3 underline-purple" style="color: {{ $config->color_tree}}">{{$nosotros->title}}</h2>
                    <p>{{$nosotros->description}}</p>
                    
                    
                </div>
            </div>
        </div>
    </section>
 @endif

   @if ($posts->isNotEmpty())
        <section id="blog" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="mb-3 underline-purple" style="color: {{ $config->color_tree}}">Últimas Publicaciones</h2>
            <p class="text-muted">Consejos y artículos sobre el desarrollo y bienestar infantil</p>
        </div>

       <div class="row">
    @foreach ($posts as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm hover-scale">
                <img src="{{ 
    $item->image_path 
        ? asset('storage/' . $item->image_path) 
        : ($item->url_image 
            ? $item->url_image 
            : asset('images/default-banner.jpg')) 
    }}" class="card-img-top" alt="{{ $item->title }}">
                <div class="card-body">
                    <h5 class="card-title text-center" style="color: {{ $config->color_seven}}">{{ $item->title }}</h5>
                    <p class="card-text">{{ $item->excerpt }}</p>
                   <a href="{{ route('posts.show', $item->slug) }}" class="text-morado">
    Leer más <i class="fas fa-arrow-right"></i>
</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

    </div>
</section>
    @endif
    <!-- Blog Section -->


    @if($commets->count() > 0)
    <!-- Testimonials Section -->
    <section id="testimonios" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="mb-3 underline-purple" style="color: {{ $config->color_tree }}">Lo que dicen las familias</h2>
                <p class="text-muted">Experiencias reales de nuestros pequeños pacientes y sus familias</p>
            </div>
            
            <div class="row">
                @foreach ($commets as $commet)
                    <div class="col-md-4">
                        <div class="testimonial-card">
                            <div class="d-flex align-items-center mb-3">
                                <img src="https://cdn-icons-png.flaticon.com/512/1230/1230203.png" alt="" class="testimonial-img me-3">
                               <div>
    <h5 class="mb-0 fw-bold text-uppercase">{{ $commet->name }}</h5>
</div>
                            </div>
                            <p class="mb-0">{{ $commet->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

    


    <!-- Contact Section -->
    @if (!empty($config) && $config->address)
    <section id="contacto" class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-3 underline-purple"style="color: {{ $config->color_four ?? '#7e0d8d' }}">Contáctanos</h2>
                    <p class="mb-4">Estamos aquí para responder tus preguntas y ayudarte en lo que necesites para el bienestar de tu pequeño.</p>
                    <div class="mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-map-marker-alt me-3" style="font-size: 1.5rem;"></i>
                            <p class="mb-0">{{$config->address}}</p>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone-alt me-3" style="font-size: 1.5rem;"></i>
                            
                            <p class="mb-0">{{$config->phone}}</p>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope me-3" style="font-size: 1.5rem;"></i>
                            <p class="mb-0">{{$config->email}}</p>
                        </div>
                    </div>
                    <div class="social-icons">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-6">
                   <div class="card p-4">
    <h4 class="mb-4">Agenda una cita</h4>
    <span id="whatsapp-data" data-phone="{{ preg_replace('/[^0-9]/', '', $config->phone) }}"></span>
    <form id="whatsappForm" method="POST" action="{{route('contacto.store')}}">
        @csrf
      <div class="mb-3">
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nombre completo" value="{{ old('name') }}" required maxlength="255">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Correo electrónico" value="{{ old('email') }}" required maxlength="255">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
   <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Teléfono" 
       value="{{ old('phone') }}" required pattern="[0-9]{10}" title="Debe contener exactamente 10 números">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <select name="service" class="form-select @error('service') is-invalid @enderror" required>
        <option value="" disabled {{ old('service') ? '' : 'selected' }}>Selecciona un servicio</option>

        @foreach($categories as $category)
            <option value="{{ $category->name }}" {{ old('service') == $category->name ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('service')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<div class="mb-3">
    <textarea name="message" class="form-control @error('message') is-invalid @enderror" rows="3" placeholder="Mensaje" maxlength="1000">{{ old('message') }}</textarea>
    @error('message')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
        <button type="submit" class="btn btn-primary w-100 hover-scale">Enviar mensaje</button>
    </form>
</div>
                </div>
            </div>
        </div>
    </section>
 @endif


<script>
document.getElementById('whatsappForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Limpiar formulario
        form.reset();

        // Abrir WhatsApp en nueva pestaña
        window.open(data.url, '_blank');
    })
    .catch(error => {
        console.error('Error al enviar el formulario:', error);
        alert('Ocurrió un error al enviar el mensaje.');
    });
});
</script>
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
           @if (!empty($horarios) && $horarios->isNotEmpty())
    <div class="col-md-4 mb-4 text-center">
        <h5>Horario</h5>
        <ul class="list-unstyled">
            @foreach ($horarios as $item)
                <li class="mb-2">{{ $item->day }} - {{ $item->hours }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <!-- Columna derecha: Redes Sociales -->
            <div class="col-md-4 mb-4 text-center">
  <h5 class="mb-3">Síguenos</h5>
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

