<?php 
  //header
  include_once('../header/header.php');
  if(empty($_SESSION['usuario'])){  
    header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
  }
?>


<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
            <div class="panel panel-default">
                  <div class="panel-body">
            <div class="row">
              <div class="col-md-12">
                <h3 class="text-center">
                  <strong>Validar Constancia de Trabajo / Recibo de Pago</strong>
                </h3>
                <br>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <div class="col-md-4 bar-progresss">
                    <div class="progress progress-striped active">
                        <div class="bar progress-bar progress-bar-warning" style="width: 0%;"></div>
                    </div>
                </div>

                <form class='form-horizontal' method='POST'>
                  <label class='col-md-2 control-label'>Codigo a Buscar</label>
                  <div class="col-md-2">
                    <input type="number" id="codigo" name="codigo" class="form-control"/>
                  </div>
                  <div class="col-md-2">
                    <button id="boton" name="boton" value="Buscar" type="submit" class="btn btn-other">Buscar</button>
                  </div>
                </form>
              </div>
            </div>

            <br>
            <div class="row">
              <div class="col-md-5">
                <?php
                  if($_POST['boton'] == "Buscar"){
                    if (!empty($_POST['codigo'])) {
                      include_once("../lib/convertfecha.php");
                      $classconec= new conexion();
                      $_POST['codigo'] = trim($_POST['codigo']);
                      $queryconsultacargo="select * from segbitaco where codigo='".$_POST['codigo']."'";
                      $classlista=$classconec->consulta_lista($queryconsultacargo);
                      $classlista2=$classconec->consulta_lista($queryconsultacargo);
                      $MostrarFila=pg_num_rows($classlista2);
                      $num_row=pg_fetch_row($classlista2);
                      if ($num_row > 0){
                        $row=pg_fetch_array($classlista);
                         if ($row["item"] == 'RECIBO'){
                            $item = "recibo_pago.php";
                         }elseif($row["item"] == 'CONSTANCIA B'){
                            $item = "constancia.php";
                         }elseif($row["item"] == 'CONSTANCIA I'){
                            $item = "constancia_integral.php";
                         }

                         $fe=fsalida($row["fecharecib"]);
                            echo "<div class='panel panel-sp'>".
                                  "<div class='panel-heading'><i class='fa fa-street-view fa-lg'></i> Info de la Solicitud</div>".
                                    "<div class='panel-body'>".
                                        "<div class='row'>".
                                            "<div class='col-md-4 col-md-offset-1'>";
                                              if (file_exists("../imagenes/fotos/".$row['cedula'].".jpg") ) { 
                                                echo "<img src='../imagenes/fotos/".$row['cedula'].".jpg' width='150' height='150' class='img-circle'/>";
                                              }else{ 
                                                echo "<img src='../imagenes/fotos/general.jpg' width='150' height='150' class='img-circle'/>";
                                              }
                                       echo "</div>".
                                          "<div class='col-md-7'>".
                                            "<fieldset disabled>".
                                              "<form class='form-horizontal' role='form' method='POST'>".
                                                  "<div class='form-group'>".
                                                      "<label class='col-md-5 control-label'><i class='fa fa-user fa-2x'></i> Cedula</label>".
                                                      "<div class='col-md-7'>".
                                                        "<input type='text' class='form-control' id='nombres' value='".$row['cedula']."'>".                                                
                                                      "</div>".
                                                  "</div>".
                                                  "<div class='form-group'>".
                                                      "<label class='col-md-5 control-label'><i class='fa fa-calendar fa-2x'></i> Fecha</label>".
                                                      "<div class='col-md-7'>".
                                                        "<input type='text' class='form-control' id='nombres' value='".$fe."'>".                                                
                                                      "</div>".
                                                  "</div>".

                                                  "<div class='form-group'>".
                                                      "<label class='col-md-5 control-label'><i class='fa fa-qrcode fa-2x'></i> Codigo</label>".
                                                      "<div class='col-md-7'>".
                                                        "<input type='text' class='form-control' id='nombres' value='".$row['codigo']."'>".                                                
                                                      "</div>".
                                                  "</div>".
                                              "</form>".
                                            "</fieldset>".

                                            "<form method='GET' target='doc' action='../lib/MPDF57/examples/".$item."'>".
                                                "<div class='form-group'>".
                                                    "<label class='col-md-5 control-label'>Ver Doc <i class='fa fa-arrow-right fa-lg'></i> </label>".
                                                    "<div class='col-md-7'>".
                                                        "<input type='hidden' name='cedula' id='cedula' value='".$row['cedula']."'>".
                                                        "<input type='hidden' name='bus' id='bus' value='".$fe."'>".
                                                        "<input type='hidden' name='codigo' id='codigo' value='".$row['codigo']."'>".
                                                        "<button type='submit' class='btn btn-other' name='boton-fecha'><i class='fa fa-file fa-5x'></i></button>".
                                                        //<a href='../lib/MPDF57/examples/".$item."?codemp=".$row['cedula']."&&bus=".$fe."&&codigo=".$row['codigo']."'><i ></i></a>".
                                                    "</div>".
                                                "</div>".
                                            "</form>".

                                          "</div>".//COL-MD-7
                                        "</div>".//ROW
                                    "</div>".//BODY
                              "</div>";//PANEL
                      }else{
                        echo "<div class='jumbotron alert-danger'>".
                                "<h2>".
                                "</h2>".
                                "<p>".
                                    "Posible Solucion".
                                "</p>".
                                "<ul class='list-group'>".
                                    "<li class='list-group-item'><span class='glyphicon glyphicon-asterisk'></span> Introdujo el codigo mal</li>".
                                    "<li class='list-group-item'><span class='glyphicon glyphicon-asterisk'></span> Este codigo no existe</li>".
                                "</ul>".
                             "</div>";                        
                      }
                    }
                  }
              ?>
              </div><!--col-md-5-->
              <div class="col-md-7" id="verDoc">
              </div>
            </div><!--row-->
        </div><!--body panel white-->
    </div><!--panel default-->
  </div><!--col-md-12-->
 </div><!--row-->
</div><!--container-->


<?php
  //footer
  include_once('../footer/footer.php');
?>
