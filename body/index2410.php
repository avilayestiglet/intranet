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
<div id="fb-root"></div>
<div id="fb-root"></div>
<div id="fb-root"></div>
<p>
  <script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = 'https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v2.11';
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>
  
  <?php } ?>
</p>
<p>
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
<?php 
	
	$MySql = new Conectar();
	$cadenaSql="select * from nphojint where codemp='".$_SESSION['cedula']."'";
	$recurso=$MySql->select($cadenaSql);
	$datos=mysql_fetch_array($recurso);
	$j=0;
	for ($i=0; $i<12; $i++) { 
		if( (empty($datos[$i]) ) or ($datos[$i] != "null") ){
			$datos[$i] == "No fue suministrado/No posee";
		}

		if( ($i == 5) or ($i == 11) or ($i == 12) ){
			$date = explode('-', $datos[$i]);
			$formatoNuevo[$j] = "".$date[2]."-".$date[1]."-".$date[0]."";
			$j++;
		}
	}
?>
</p>
<p>&nbsp;</p>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
              <div class="panel-body">
                      <div class="row">

                        </div>
								<div class="form-group"></div>
							</fieldset>
				  </form>
					</div>
                      <a href="#" class="list-group-item active">
                        <i class="fa fa-plus fa-lg"></i>
                        Enlaces Internos                      </a>
                        <a target="_blank" href="http://www.miranda.gob.ve/sicbim/" class="list-group-item">Servicios información a la comunidad</a>
                        <a target="_blank" href="http://www.miranda.gob.ve/mclbim/" class="list-group-item">Miranda Crece Leyendo</a>-->
                          <!--                            <a target="_blank" href="http://catraiasbiem.com/" class="list-group-item">CATRAIASBIEM</a> -->
                          <!--<a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1935" class="list-group-item">Gestión Transparente</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1198" class="list-group-item">Contacto Salud</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1205" class="list-group-item">Contacto Seguridad</a>
                            <a target="_blank" href="http://www.miranda.gob.ve/sicbim/index.php?option=com_content&amp;view=article&amp;id=1270" class="list-group-item">Tips para padres</a>
                            </p>
                            <p>&nbsp;   </p>
                          </div>
                        </div>

                        <div class="col-md-6">
                            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="false">

                              <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingOne">
                                  <h5 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                      Como tener & mantener limpia tu computadora
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
                                  <div class="panel-body">
                                    Esto es muy importante principalmente para el rendimiento de tu computadora, la velocidad, el orden y otras cosas, si deseas que tu computadora funcione a la perfección.
                                    
                                    <a href='../rincon/udt.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                              </div>

                              <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingTwo">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                      10 Formas de Optimizar Windows XP
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                                  <div class="panel-body">
                                    Algo que debemos tener en cuenta, es que cuando compramos una PC nueva, esta tiende a ser muy veloz (dependiendo del hardware).<br>
                                    
                                    <a href='../rincon/udt2.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                              </div>

                            <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingThree">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                      Como Configurar el APN o Servicio de Internet Para Operadores M&oacute;viles M&oacute;vilnet, Digitel y Movistar
                                    </a>
                                  </h5>
                                </div>
                                <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                                  <div class="panel-body">
                                    APN o Access Point Name es el nombre de un punto de acceso para GPRS que debe configurarse en el tel&eacute;fono m&oacute;vil para que pueda acceder a Internet.<br>
                                    
                                    <a href='../rincon/udt3.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
                                  </div>
                                </div>
                              </div>

                            <div class="panel panel-special">
                                <div class="panel-heading" role="tab" id="headingFive">
                                  <h5 class="panel-title">
                                    <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    Recomendaciones para El Inventario de Colecciones Bibliogr&aacute;ficas</a>
                                  </h5>
                                </div>
                                <div id="collapseFive" class="panel-collapse collapse" role="tabpanel" aria-labelledby="collapseFive">
                                  <div class="panel-body">
                                    Durante el proceso de organización de las colecciones es importante seguir una serie de recomendaciones para garantizar la preservación adecuada de los mismos.<br>
                                    <a href='../rincon/uptn1.pdf'><span class='glyphicon glyphicon-plus'></span> Informacion</a>                                    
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
                            </div>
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
