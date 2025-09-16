<?php 
  //header
  include_once('../header/header.php');
?>
<?php if(!empty($_SESSION['nivel'])){ ?>
<link rel="stylesheet" href="../css/shadowbox.css">
<script type="text/javascript" src="../js/shadowbox.js"></script>
<script type="text/javascript">Shadowbox.init({ language: "es", players:  ['img', 'html', 'iframe', 'qt', 'wmp', 'swf', 'flv'] });</script>
<script type="text/javascript">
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
<style type="text/css">
<!--
body {
	background-image: url(../../../wamp/www/intranet/imagenes/Biblioteca3.jpg);
	background-repeat: no-repeat;
	background-position:center
}
-->
</style><div id="fb-root">
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = 'https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v2.11';
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

<?php } ?>
<script>
  Galleria.loadTheme('../lib/galleria/themes/classic/galleria.classic.js');
	Galleria.run('.galleria', {
	    autoplay: 4000, // will move forward every 7 seconds
	});

	Galleria.configure({
	  lightbox: true,
		layerFollow: false,
		showCounter: false,
		pause_on_interaction: false,
		transition: 'fade',
	});
</script>

<?php
	include_once("../config/conexionMySql.php"); 
	$conexionMySql= new Conectar();
	$resource = $conexionMySql->select("SELECT * FROM  `actividad_diaria` where activo = 1 ORDER BY  `actividad_diaria`.`fecha` DESC LIMIT 0,10");	
?>

<p>&nbsp;</p>
<p>&nbsp;</p>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                  <div class="panel-body">
                      <div class="row">

                        <div class="col-md-3">
                          <div class="list-group">
                            <a href="#" class="list-group-item active">
                              <i class="fa fa-plus fa-lg"></i>
                              Enlaces Internos
                            </a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/" class="list-group-item">Servicios información a la comunidad</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/mclbim/" class="list-group-item">Miranda Crece Leyendo</a>
<!--                            <a target="_blank" href="http://catraiasbiem.com/" class="list-group-item">CATRAIASBIEM</a> -->
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1935" class="list-group-item">Gestión Transparente</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1198" class="list-group-item">Contacto Salud</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1205" class="list-group-item">Contacto Seguridad</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1270" class="list-group-item">Tips para padres</a>
                          </div>
                        </div>

                        <div class="col-md-6">
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="false">

                              <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingOne">
                                  <h5 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Llegó la navidad  a la Casa de la Cultura Cecilio Acosta 
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                  <div class="panel-body">
                                    Este 21 de noviembre la Casa de la Cultura Cecilio Acosta de Los Teques dio la bienvenida a la navidad, con cantos de parranda, aguinaldos y la presentación del nacimiento viviente, los niños, niñas y adolescentes de las instituciones educativas aledañas a este centro cultural disfrutaron de una mañana amena y divertida llena de alegría y mucha ilusión.
                                    
                                    <a href='../rincon/nota1.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                              </div>

                              <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingTwo">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Iabim y Cultura Miranda celebra la navidad con los niños y niñas de petare
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                  <div class="panel-body">
                                    Entre aplausos, risas, alegría, fotos, videos y mucha diversión, llegó la navidad a la Unidad Educativa Nacional Negro Primero, de la parroquia Caucaguita en el eje Metropolitano y es que, con el apoyo de la Secretaría de Cultura del estado Bolivariano de Miranda y la Biblioteca Pública de Caucaguita, los estudiantes, personal administrativo, niños, niñas y grupos musicales de la comunidad y de la zona de Petare realizó el Parrandón Navideño Institucional y Comunitario 2018.<br>
                                    
                                    <a href='../rincon/nota2.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                              </div>

                           <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingThree">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    Casa Museo Arturo Michelena, lugar de historias y vivencias
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                  <div class="panel-body">
                                    En el marco de los jueves patrimoniales, la Secretaría de Cultura del estado Bolivariano de Miranda realizó homenaje a la Casa Museo Arturo Michelena con la proyección de un video sobre la vida y obra de Arturo Michelena.<br>
                                    
                                    <a href='../rincon/nota3.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                              </div>

<!--                            <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingFive">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    Red de Bibliotecas inicia ciclo de taller promoción de lectura Miranda Lee</a>
                                  </h5>
                                </div>
                                <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="collapseFive">
                                  <div class="panel-body">
                                    La Biblioteca Central Cecilio de Los Teques llevó a cabo este lunes 12 de noviembre el taller de promoción de lectura Miranda Lee, dirigida al personal Participan personal bibliotecario, educadores, cultura y comunidad. Actividad que se realizará en le Red de Bibliotecas del estado Miranda.<br>
                                    <a href='../rincon/nota3.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                            </div>

                              <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingSix">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                      Fomentar el Amor a la Lectura
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseSix" class="panel-collapse collapse" role="tabpanel" aria-labelledby="collapseSix">
                                  <div class="panel-body">
                                    Hoy cuesta creer que hace unos siglos, el libro era un elemento al que se miraba con recelo y los padres teníanconversaciones similares a las que hoy tenemos sobre los contenidos audiovisuales que ven nuestros hijos. 
                                    
                                    <a href='../rincon/sic.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                            </div>-->
                          </div>
                        </div>

                        <div class="col-md-3">
                        <div class="fb-page" data-href="https://www.facebook.com/HectorRodriguezCastro/" data-tabs="timeline" data-width="390" data-height="310" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="false"><blockquote cite="https://www.facebook.com/HectorRodriguezCastro/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/HectorRodriguezCastro/">Héctor Rodríguez Castro</a></blockquote></div>
<!--                        <a class="twitter-timeline" width="390" height="210" href="https://twitter.com/BiblioMiranda" data-widget-id="566303334957846530" id="twitter-biblio">Tweets por el @BiblioMiran150</a>--> 
                                              
<!--                          <a class="twitter-timeline" width="390" height="330" href="https://twitter.com/MHermosoBM" data-widget-id="565605701465415681">Tweets por el @MHermosoBM.</a>-->
                        </div>

                      </div>
                      <div class="row">
                        <div class="col-md-3">
                          <div class="list-group">
                            <a href="#" class="list-group-item active">
                              <i class="fa fa-plus-circle fa-lg"></i>
                              Enlaces Externos
                            </a>
                            <a target="_blank" href="http://www.banavih.gob.ve/" class="list-group-item"><i class="fa fa-newspaper-o fa-lg"></i> Banavih</a>
                            <a target="_blank" href="http://www.bancodevenezuela.com" class="list-group-item"><i class="fa fa-university fa-lg"></i> Banco Venezuela</a>
                            <a target="_blank" href="http://www.banesco.com" class="list-group-item"><i class="fa fa-university fa-lg"></i> Banesco</a>
                            <a target="_blank" href="http://www.cgr.gob.ve/index.php/" class="list-group-item"><i class="fa fa-external-link fa-lg"></i> Contraloria General</a>
                            <a target="_blank" href="http://www.ivss.gov.ve" class="list-group-item"><i class="fa fa-external-link fa-lg"></i> Ivss</a>
                            <a target="_blank" href="http://declaraciones.seniat.gob.ve/portal/page/portal/PORTAL_SENIAT" class="list-group-item"><i class="fa fa-external-link fa-lg"></i> Seniat</a>
                            <a target="_blank" href="https://www.todoticket.com.ve/irj/portal/anonymous" class="list-group-item"><i class="fa fa-credit-card fa-lg"></i> TodoTicket</a>
                            <a target="_blank" href="https://www.facebook.com/bibliotecasmiranda.iabim?fref=ts" class="list-group-item"><i class="fa fa-facebook-official fa-lg"></i> Siguenos</a>
                          </div>
                        </div>
                        <div class="col-md-6">
            							<div class="galleria" id="gallery">
            								<?php
            									if(mysql_num_rows($resource) !== 0){
            										while($row=mysql_fetch_array($resource)){
            											echo "<img src='../imagenes/images_actividad_diaria/".$row['url_image']."' data-title='".$row['titulo']."' data-description='".$row['descripcion']."'>";
            										}
            									}
            								?>
            							</div>
                        </div><!--Final del col-md-6 -->
                        <div class="col-md-3">
<a class="twitter-timeline" width="390" height="360" href="https://twitter.com/HectoRodriguez" data-widget-id="566303334957846530" id="twitter-biblio">Tweets por el @HectorRodriguez</a>
                        </div>
                      </div>          
                  </div>
            </div>
        </div>
    </div>
</div>


<?php

  //footer
  include_once('../footer/footer.php');
?>
