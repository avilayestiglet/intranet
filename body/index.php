<?php   
  //header  
  include_once('../header/header.php');  
  
   // Consulta para el carrusel de galería
  include_once("../config/conexionMySql.php");
  $conexionMySql = new Conectar();
  $resource = $conexionMySql->select("SELECT url_image, titulo, descripcion FROM actividad_diaria WHERE activo = 1");
?>


<?php if(!empty($_SESSION['nivel'])){ ?>  
<link rel="stylesheet" href="../css/shadowbox.css">  

<script type="text/javascript" src="../js/shadowbox.js"></script>  
<script type="text/javascript">
    Shadowbox.init({ language: "es", players:  ['img', 'html', 'iframe', 'qt', 'wmp', 'swf', 'flv'] });
    $(document).ready(function() {  
        setTimeout(function() {  
            Shadowbox.open({  
                content:    "../imagenes/nota.php",  
                player:     "iframe",  
                title:      "",  
                width:      800,  
                height:     475  
            });  
        }, 50);  
    });  
</script>
<div id="fb-root"></div>
<script>
(function(d, s, id) {  
  var js, fjs = d.getElementsByTagName(s)[0];  
  if (d.getElementById(id)) return;  
  js = d.createElement(s); js.id = id;  
  js.src = 'https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v2.11';  
  fjs.parentNode.insertBefore(js, fjs);  
}(document, 'script', 'facebook-jssdk'));
</script>
<?php } ?>  


<style>
@import url("./index.css");
</style>

   <!-- --------------------------- -->
       <!-- PARTE DE BIENVENIDO  -->
   <!-- --------------------------- -->

    <?php if(!empty($_SESSION['nivel'])): ?>
    <div class="intranet-container">
        <!-- Puedes mantener tu imagen de fondo si lo deseas -->
        <div class="main-content">
            <h1 class="text-center mb-5">Bienvenid@</h1> 
            
            <div class="carrusel" id="miCarrusel">
                <!-- Cuadro 1 -->
                <div class="cuadro1">
                    <h3>Biblioteca Pública</h3>
                    <p>La biblioteca pública es una organización apoyada y financiada por la comunidad, asegurando acceso al conocimiento y la información.</p>
                </div>
                
                <!-- Cuadro 2 -->
                <div class="cuadro2">
                    <h3>Objetivo General</h3>
                    <p>Bibliotecas Miranda (IABIM) es la institución responsable de promover, planificar, coordinar y ejecutar, a nivel estadal, el desarrollo y funcionamiento de los servicios de bibliotecas de información y documentación.</p>
                </div>
                
                <!-- Cuadro 3 -->
                <div class="cuadro3">
                    <h3>Visión</h3>
                    <p>Ser la institución estadal líder en el desarrollo de los servicios de biblioteca y de información, extensión cultural y programas que promueven la lectura, la escritura.</p>
                </div>

                <!-- Cuadro 4 -->
                <div class="cuadro4">
                    <h3>Misión</h3>
                    <p>Facilitar a toda la población acceso a la lectura y a la información, apoyando la investigación y la generación del conocimiento, contribuyendo así a la formación de mejores ciudadanos.</p>
                </div>

                <!-- Cuadro 5 -->
                <div class="cuadro5">
                    <h3>Bibliotecas Públicas de Miranda</h3>
                    <p>La red de Bibliotecas Públicas del Estado Miranda ofrece acceso libre al conocimiento, la cultura y la información a todos los miembros de la comunidad.</p>
                </div>
            </div>
        </div>
    </div>



 


  <!-- -------------------------------------- -->
  <!-- PARTE De LA IMAGEN DE LA SEDE  -->
  <!-- -------------------------------------- -->

  <!-- Video a pantalla completa antes de la imagen y el mensaje -->
  <div style="position: relative; left: 50%; right: 50%; width: 100vw; margin-left: -50vw; margin-bottom: 0px; overflow: hidden;">
    <img src="../css/images/video-bienvenido.gif" alt="Bienvenido" style="width: 100vw; max-width: 100vw; display: block; object-fit: cover;">
  </div>


  <!-- Contenedor en fila -->
  <div class="historia-carrusel-row">
    <div class="container-historia">
      <div class="historia-img">
        <img src="../css/images/biblioteca.png" alt="Historia IABIM">
      </div>
      <h2>INSTITUTO AUTÓNOMO DE BIBLIOTECAS E INFORMACIÓN DE MIRANDA</h2>
      <p>Desde su creación en 1997, la institución ha pasado de ser un simple ente bibliotecario, enfocado en la consulta de materiales, a convertirse en un espacio de participación activa para los ciudadanos. A través de la provisión de medios tecnológicos y acceso a la información, la institución fomenta la colaboración en la elaboración y ejecución de proyectos comunitarios. Estos proyectos buscan soluciones a problemas en los ámbitos educativo, cultural, económico y social, fortaleciendo así a las comunidades de Miranda.</p>
      
    </div>

    <div class="galeria-carrusel-v2-container" id="galeriaCarruselV2">
      <?php
        $imagenesGaleriaV2 = [];
        if($resource && $resource->num_rows > 0){
          while($row = $resource->fetch_assoc()){
            $imagenesGaleriaV2[] = [
              'url' => '../imagenes/images_actividad_diaria/'.$row["url_image"],
              'titulo' => $row["titulo"],
              'descripcion' => $row["descripcion"]
            ];
          }
        }
        if(count($imagenesGaleriaV2) > 0){
          echo '<img class="galeria-carrusel-v2-img" id="galeriaCarruselV2Img" src="'.$imagenesGaleriaV2[0]['url'].'" alt="'.htmlspecialchars($imagenesGaleriaV2[0]['titulo']).'">';
          echo '<div class="galeria-carrusel-v2-caption" id="galeriaCarruselV2Caption"><strong>'.htmlspecialchars($imagenesGaleriaV2[0]['titulo']).'</strong><br>'.htmlspecialchars($imagenesGaleriaV2[0]['descripcion']).'</div>';
        }else{
          echo '<img class="galeria-carrusel-v2-img" src="https://via.placeholder.com/800x380?text=Sin+imagenes" alt="Sin imagenes">';
          echo '<div class="galeria-carrusel-v2-caption">No hay imágenes en la galería.</div>';
        }
      ?>
      <div class="galeria-carrusel-v2-controls">
        <button class="galeria-carrusel-v2-btn" id="galeriaCarruselV2PrevBtn">&#10094;</button>
        <button class="galeria-carrusel-v2-btn" id="galeriaCarruselV2NextBtn">&#10095;</button>
      </div>
    </div>
  </div>

    <script>
      // Carrusel JS independiente
      const galeriaImgsV2 = <?php echo json_encode($imagenesGaleriaV2); ?>;
      let galeriaIndexV2 = 0;
      const imgElV2 = document.getElementById('galeriaCarruselV2Img');
      const captionElV2 = document.getElementById('galeriaCarruselV2Caption');
      document.getElementById('galeriaCarruselV2PrevBtn').onclick = function() {
        galeriaIndexV2 = (galeriaIndexV2 - 1 + galeriaImgsV2.length) % galeriaImgsV2.length;
        actualizarCarruselV2();
      };
      document.getElementById('galeriaCarruselV2NextBtn').onclick = function() {
        galeriaIndexV2 = (galeriaIndexV2 + 1) % galeriaImgsV2.length;
        actualizarCarruselV2();
      };

      function actualizarCarruselV2() {
        if(galeriaImgsV2.length > 0){
          imgElV2.src = galeriaImgsV2[galeriaIndexV2].url;
          imgElV2.alt = galeriaImgsV2[galeriaIndexV2].titulo;
          captionElV2.innerHTML = "<strong>" + galeriaImgsV2[galeriaIndexV2].titulo + "</strong><br>" + galeriaImgsV2[galeriaIndexV2].descripcion;
        }
      }

      // --- Carrusel automático cada 3 segundos ---
      setInterval(function() {
        galeriaIndexV2 = (galeriaIndexV2 + 1) % galeriaImgsV2.length;
        actualizarCarruselV2();
      }, 3000);
    </script>






    <!-- ------------------------------------------------------- -->
       <!-- PARTE DEL CARRUSEL DE LA SALAS TECNOLOGICAS   -->
   <!-- ---------------------------------------------------------- -->

 


 <div class="fondo-carrusel">
  <div class="carrusel-tarjeta">
    <div class="carrusel-logo">
      <img src="../imagenes/logo-salas.png" alt="Salas Digitales Miranda">
    </div>
    <div class="carrusel-contenido">
      <h2 class="carrusel-titulo">Salas Digitales Miranda</h2>
      <div class="carousel" id="miCarrusel">
        <div class="carousel-item active">
          <img src="../imagenes/carrusel1.png" alt="Carrusel 1">
          <div class="carousel-caption">
            <strong>Don Luis y Misia Viginia</strong><br>
            Municipio: Zamora<br>
            Parroquia: Guatire
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel2.png" alt="Carrusel 2">
          <div class="carousel-caption">
            <strong>Tirso Quiaro</strong><br>
            Municipio: Zamora<br>
            Parroquia: Guatire
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel3.png" alt="Carrusel 3">
          <div class="carousel-caption">
            <strong>Antonio María Piñate</strong><br>
            Municipio: Plaza<br>
            Parroquia: Guarenas
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel4.png" alt="Carrusel 4">
          <div class="carousel-caption">
            <strong>Francisco De Miranda</strong><br>
            Municipio: Páez<br>
            Parroquia: Rio Chico
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel5.png" alt="Carrusel 5">
          <div class="carousel-caption">
            <strong>Cupira</strong><br>
            Municipio: Pedro Gual<br>
            Parroquia: Cupira
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel6.png" alt="Carrusel 6">
          <div class="carousel-caption">
            <strong>Miguel Acevedo</strong><br>
            Municipio: Acevedo<br>
            Parroquia: Capaya
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel7.png" alt="Carrusel 7">
          <div class="carousel-caption">
            <strong>Eulalia Buruz</strong><br>
            Municipio: Buroz<br>
            Parroquia: Mamporal
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel8.png" alt="Carrusel 8">
          <div class="carousel-caption">
            <strong>Don Luis Correa</strong><br>
            Municipio: Brion<br>
            Parroquia: Higuerote
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel9.png" alt="Carrusel 9">
          <div class="carousel-caption">
            <strong>Nelson Mandela</strong><br>
            Municipio: Tomas Lander<br>
            Parroquia: Santa Bárbara
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel10.png" alt="Carrusel 10">
          <div class="carousel-caption">
            <strong>Victorino Santaella</strong><br>
            Municipio: Guicaipuro<br>
            Parroquia: Los Teques
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel11.png" alt="Carrusel 11">
          <div class="carousel-caption">
            <strong>Las Minas</strong><br>
            Municipio: Los Salias<br>
            Parroquia: San Antonio
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel12.png" alt="Carrusel 12">
          <div class="carousel-caption">
            <strong>Epoima</strong><br>
            Municipio: Carrizal<br>
            Parroquia: Carrizal
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel13.png" alt="Carrusel 13">
          <div class="carousel-caption">
            <strong>Campo Rico</strong><br>
            Municipio: Sucre<br>
            Parroquia: Petare
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel14.png" alt="Carrusel 14">
          <div class="carousel-caption">
            <strong>UEN Juan Escalona</strong><br>
            Municipio: El Hatillo<br>
            Parroquia: El Hatillo
          </div>
        </div>
        <div class="carousel-item">
          <img src="../imagenes/carrusel15.png" alt="Carrusel 15">
          <div class="carousel-caption">
            <strong>Ana Misia De Infante</strong><br>
            Municipio: Sucre<br>
            Parroquia: Petare
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

  <script>
  const items = document.querySelectorAll('.carousel-item');
  let currentIndex = 0;

  function showSlide(index) {
    items.forEach((item, i) => {
      item.classList.remove('active');
      if (i === index) item.classList.add('active');
    });
  }

  function nextSlide() {
    currentIndex = (currentIndex + 1) % items.length;
    showSlide(currentIndex);
  }

  showSlide(currentIndex);
  setInterval(nextSlide, 4000);
  </script>
  
 <!-- -------------------------------------- -->
         <!-- PARTE DE NOTICIAS   -->
 <!-- -------------------------------------- -->

  <!-- Imagen de Miranda arriba de las noticias -->
   <div style="width:100vw; max-width:100vw; margin: 30px 0px 0px 0px; position: relative; left: 50%; right: 50%; transform: translateX(-50%); overflow: hidden;">
    <img src="../css/images/miranda.png" alt="Miranda" style="width:100vw; max-width:100vw; min-width:100vw; display:block;">
    </div>


 <!-- Sección de noticias con fondo blanco -->
<div class="contenedor-noticias">
  <?php
    $noticias = $conexionMySql->select("SELECT titulo, descripcion, url_imagen FROM noticias WHERE activo = 1 ORDER BY fecha DESC LIMIT 4");
    if ($noticias && $noticias->num_rows > 0):
      while($noticia = $noticias->fetch_assoc()):
  ?>
    <div class="tarjeta">
      <img src="../imagenes/noticias/<?php echo htmlspecialchars($noticia['url_imagen']); ?>">
      <div class="contenido">
        <h3><?php echo htmlspecialchars($noticia['titulo']); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($noticia['descripcion'])); ?></p>
      </div>
    </div>
  <?php endwhile; else: ?>
    <p>No hay noticias disponibles.</p>
  <?php endif; ?>
</div>


<script>

  <!-- ------------------------------------- -->
   <!-- PARTE DE JavaScript DE BIENVENIDO  -->
   <!-- ------------------------------------- -->


  const items = document.querySelectorAll('.carousel-item');
  let currentIndex = 0;

  function showSlide(index) {
    items.forEach((item, i) => {
      item.classList.remove('active');
      if (i === index) {
        item.classList.add('active');
      }
    });
  }

  document.getElementById('prevBtn').addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + items.length) % items.length;
    showSlide(currentIndex);
  });

  document.getElementById('nextBtn').addEventListener('click', () => {
    currentIndex = (currentIndex + 1) % items.length;
    showSlide(currentIndex);
  });

  // Opcional: autoplay
  setInterval(() => {
    currentIndex = (currentIndex + 1) % items.length;
    showSlide(currentIndex);
  }, 5000);




 




   
   

  
</script>




</div>

<?php endif; ?>

<?php  
  //footer  
  include_once('../footer/footer.php');  
?>