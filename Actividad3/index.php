<?php
session_start();
include 'includes/navbar.php';
include 'includes/footer.php';
render_navbar('Inicio - Instituto');
?>
<main class="container-fluid p-0">
  <section>
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
          
        <div class="carousel-item active">
          <img src="img/universidad.png" class="d-block w-100" alt="Vida académica 1" style="max-height: 70vh; object-fit: cover; cursor:pointer"
               data-bs-toggle="modal" data-bs-target="#modal1">
          <div class="carousel-caption d-none d-md-block">
            <h5>Una escuela con amplia experiencia. </h5>
            <p>Nos respaldan mas de 50 años de experiencia, desarrollando las mentes del mañana.</p>
          </div>
        </div>
        
        <div class="carousel-item">
          <img src="img/auditorio.png" class="d-block w-100" alt="Vida académica 2" style="max-height: 70vh; object-fit: cover; cursor:pointer"
               data-bs-toggle="modal" data-bs-target="#modal2">
          <div class="carousel-caption d-none d-md-block">
            <h5>Experiencias de calidad</h5>
            <p>Ofrecemos a nuestros estudiantes conferencias, congresos, seminarios, discursos y charlas, que los preparan para el mañana.</p>
          </div>
        </div>
        
        <div class="carousel-item">
          <img src="img/jardin.png" class="d-block w-100" alt="Vida académica 3" style="max-height: 70vh; object-fit: cover; cursor:pointer"
               data-bs-toggle="modal" data-bs-target="#modal3">
          <div class="carousel-caption d-none d-md-block">
            <h5>Espacios recreativos</h5>
            <p>Ofrecemos espacios y ambientes para que nuestros alumnos, puedan descansar y socializar.</p>
          </div>
        </div>
        
        <div class="carousel-item">
          <img src="img/salon.png" class="d-block w-100" alt="Vida académica 4" style="max-height: 70vh; object-fit: cover; cursor:pointer"
               data-bs-toggle="modal" data-bs-target="#modal4">
          <div class="carousel-caption d-none d-md-block">
            <h5>Instalaciones de primera.</h5>
            <p>Tenemos instalaciones y docentes de primera, para garantizar un aprendizaje de calidad.</p>
          </div>
        </div>
        
        <div class="carousel-item">
          <img src="img/biblioteca.png" class="d-block w-100" alt="Vida académica 5" style="max-height: 70vh; object-fit: cover; cursor:pointer"
               data-bs-toggle="modal" data-bs-target="#modal5">
          <div class="carousel-caption d-none d-md-block">
            <h5>Basta fuente de conocimiento</h5>
            <p>Ofrecemos a nuestros estudiantes una de las 5 mejores bibliotecas del pais.</p>
          </div>
        </div>
        
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Siguiente</span>
        </button>
      </div>
    </section>
    
        <div class="modal fade" id="modal1" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Una escuela con amplia experiencia.</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
              </div>
              <div class="modal-body">
                <img src="img/universidad.png" class="img-fluid mb-3" alt="Vida académica 1">
                <p>Nos respaldan mas de 50 años de experiencia, desarrollando las mentes del mañana. Nuestra meta es que nuestros alumnos alcance su maximo potencial y motivarlos 
                   a alcanzar el exito y la grandeza.</p>            
              </div>
            </div>
          </div>
        </div>
        
        <div class="modal fade" id="modal2" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Experiencias de calidad</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
              </div>
              <div class="modal-body">
                <img src="img/auditorio.png" class="img-fluid mb-3" alt="Vida académica 2">
                <p>Ofrecemos a nuestros estudiantes charlas y consejo de importantes figuras afines a su carrera, para que puedan aprender de primera mano el mundo laboral que les 
                    espera.</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="modal fade" id="modal3" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Espacios recreativos</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
              </div>
              <div class="modal-body">
                <img src="img/jardin.png"class="img-fluid mb-3" alt="Vida académica 3">
                <p>Ofrecemos multiples espacios y ambientes que propician al descanso la recreacion y la socializacion sana para despues de una jornada de aprendizaje y desarrollo.</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="modal fade" id="modal4" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Instalaciones de primera.</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
              </div>
              <div class="modal-body">
                <img src="img/salon.png" class="img-fluid mb-3" alt="Vida académica 4">
                <p>Nuestros salones, docentes trabajadores y herramientas de trabajo cumplen con los mas altos estandares de calidad para proporcionar a nuestros estudiantes una 
                   educacion y desarrollo superiores .</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="modal fade" id="modal5" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Basta fuente de conocimiento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
              </div>
              <div class="modal-body">
                <img src="img/biblioteca.png" class="img-fluid mb-3" alt="Vida académica 5">
                <p>Contamos con una de las 5 bibliotecas mas grandes del pais´, lo que permite ofrecerle a nuestros estudiantes una basta fuente de informacion que se renueva y actualiza 
                  año con año.</p>
              </div>
            </div>
          </div>
        </div>
  <section id="servicios" class="py-5 bg-light">
  <div class="container">
    <h2 class="mb-4 text-center">Servicios del Instituto</h2>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="card h-100 shadow-sm">
          <img src="../img/biblioteca2.png" class="card-img-top" alt="Biblioteca">
          <div class="card-body">
            <h5 class="card-title">Biblioteca</h5>
            <p class="card-text">Recursos digitales y físicos para apoyar tu aprendizaje e investigación.</p>
            <a href="login.php" class="btn btn-primary">Explorar</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="card h-100 shadow-sm">
          <img src="../img/asesoria.png" class="card-img-top" alt="Orientación académica">
          <div class="card-body">
            <h5 class="card-title">Orientación académica</h5>
            <p class="card-text">Asesoría personalizada para tu trayectoria y hábitos de estudio.</p>
            <a href="login.php" class="btn btn-primary">Agendar</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 col-sm-12">
        <div class="card h-100 shadow-sm">
          <img src="../img/proyectosuniversitarios.png" class="card-img-top" alt="Extensión universitaria">
          <div class="card-body">
            <h5 class="card-title">Extensión universitaria</h5>
            <p class="card-text">Vinculación, cultura y proyectos con impacto social.</p>
            <a href="registrarse.php" class="btn btn-primary">Participar</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
  
</main>
<?php render_footer(); ?>
