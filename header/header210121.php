<?php
include_once("../config/class_funciones.php");
session_start();
if(empty($_SESSION['usuario'])){  
    header("location:../index.php");
//    header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
}

if(isset($_POST['boton'])){
    if ($_POST['boton'] == "salirSesion") {
        session_unset();
        session_destroy();
        header("location:../index.php");
    }
    if ($_POST['boton'] == "iniciarSesion") {
        $Conexion = New conexion();
        $usuario = $Conexion->validarUsuario($_POST['usuario'], $_POST['clave']);
        if($usuario['usuario'] == TRUE) {
            //cargo los datos en las variables de session para poder hacer uso de ellas
            //en cualquier lado y en todo momento
            $Conexion->validarTipoUsuario($_SESSION['cedula']);        
            header("location:../index.php");
        }
        unset($Conexion);
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Intranet IABIM</title>
    <meta charset="utf-8">
    <meta name="description" content="Intranet del cecilio acosta gobierno de miranda, venezuela">
    <meta name="keywords" content="Intranet, Intranet Miranda, Gobierno de Miranda">
    <meta name="author" content="Unidad Tecnologica Iabim">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/bootstrap-select.css">
    <link rel="stylesheet" href="../css/daterangepicker.css">
    <link rel="stylesheet" href="../js/DataTables-1.10.7/media/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="../css/font-awesome-animate.css">
    <link rel="stylesheet" href="../css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="../css/fuelux.css">
    <link href="../imagenes/favicon.png" rel="shortcut icon" type="image/png">

    <!--LIBRERIA INDEPENDIENTE-->
        <link rel="stylesheet" href="../font-awesome-4.4.0/css/font-awesome.css">
    <!---->
    <script src="../js/jquery-1.11.1.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/bootstrap-select.js"></script>
    <script src="../js/DataTables-1.10.7/media/js/jquery.dataTables.min.js"></script>
    <script src="../js/moment.js"></script>
    <script src="../js/daterangepicker.js"></script>
    <script src="../js/jquery-mask.js"></script>
    <script src="../js/wizard.js"></script>
    <script src="../js/script.js"></script>

    <script src="../lib/galleria/galleria-1.4.2.js"></script>

    <script>window.twttr = (function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0],
        t = window.twttr || {};
      if (d.getElementById(id)) return t;
      js = d.createElement(s);
      js.id = id;
      js.src = "https://platform.twitter.com/widgets.js";
      fjs.parentNode.insertBefore(js, fjs);
     
      t._e = [];
      t.ready = function(f) {
        t._e.push(f);
      };
     
      return t;
    }(document, "script", "twitter-wjs"));</script>


    <script>!function(d,s,id){var js,fjs=d.getElementsByTagName(s)[0],p=/^http:/.test(d.location)?'http':'https';if(!d.getElementById(id)){js=d.createElement(s);js.id=id;js.src=p+"://platform.twitter.com/widgets.js";fjs.parentNode.insertBefore(js,fjs);}}(document,"script","twitter-wjs");</script>
    <script type="text/javascript">
        function salir(){
            document.getElementById("salir").submit();      
        }
    </script>

    <!--bloqueo de click derecho-->
    <script type='text/javascript'>
//        document.oncontextmenu = function(){return false;}
    </script>
</head>

<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
                <div class="navbar-header">
                     <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1"> <span class="sr-only">Toggle navigation</span><span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span></button> <a class="navbar-brand" href="index.php">INTRANET IABIM</a>
                </div>                
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav navbar-left">
                         <li>
                            <a href='#' class='dropdown-toggle' data-toggle='dropdown'><span class='glyphicon glyphicon-home'></span> Institución</a>
                            <ul class='dropdown-menu'>
                                 <li>
                                    <a href='mision_vision.php'><span class='glyphicon glyphicon-asterisk'></span> Mision Y Vision</a>
                                 </li>
                                 <?php if ($_SESSION['nivel'] == '1' or $_SESSION['nivel'] == '2') {?> 
                                     <li>
<!--                                        <a href='directorios.php'><span class='glyphicon glyphicon-asterisk'></span> Directorios</a> -->
                                     </li>
                                     <li>
                                        <a href='estructura_organizativa.php'><span class='glyphicon glyphicon-asterisk'></span> Estructura Organizativa</a>
                                     </li>                                     
                                     <li>
                                        <a href='funcionarios.php'><span class='glyphicon glyphicon-asterisk'></span> Funcionarios</a>
                                     </li>
 <?php if ( ($_SESSION['recibo'] == "S") or ($_SESSION['usuario'] == "administrador") or ($_SESSION['usuario'] =="jianni" )) {?>
                                       <!--<li>
                                        <a href='funcionariosarc.php'><span class='glyphicon glyphicon-asterisk'></span> ARC Funcionarios</a>
                                     </li>-->
                                     <?php }?>
                                     <li>
                                        <a href='documentos.php'><span class='glyphicon glyphicon-asterisk'></span> Documentos Internos</a>
                                     </li>

                                     <li>
                                        <a href='contactos_externos.php'><span class='glyphicon glyphicon-asterisk'></span> Contactos Externos</a>
                                     </li>
                                 <?php }?>
                            </ul>
                         </li>                       

                             <?php if ($_SESSION['nivel'] == '1' or $_SESSION['nivel'] == '2') {?> 
                             <li>
                                <a href='#' class='dropdown-toggle' data-toggle='dropdown'><i class='fa fa-money fa-lg'></i> Tramites</a>
                                <ul class='dropdown-menu'>
                                     <?php if ($_SESSION['nivel'] == '1' or $_SESSION['nivel'] == '2') {?> 
                                         <li>
                                            <a href="datos_personales.php?cedula=<?php echo $_SESSION['cedula'];?>"><span class='glyphicon glyphicon-asterisk'></span> Datos Personales</a>
                                         </li>
                                         <li>
                                            <a href="recibo_de_pago.php?cedula=<?php echo $_SESSION['cedula'];?>"><span class='glyphicon glyphicon-asterisk'></span> Recibo de pago</a>
                                         </li>                                           
                                         <li>
                                            <a href="solicitud_constancia_trabajo.php?cedula=<?php echo $_SESSION['cedula'];?>" ><span class='glyphicon glyphicon-asterisk'></span> Constancia de Trabajo</a>
                                         </li>
                                            <li>
                                            <a  target="_blank" href="../lib/MPDF57/examples/arc.php?cedula=<?php echo $_SESSION['cedula'];?>" ><span class='glyphicon glyphicon-asterisk'></span> ARC 2019</a>
                                         </li>
                                    <?php }?>
                                    <?php if ( ($_SESSION['recibo'] == "S") or ($_SESSION['usuario'] == "administrador") ) {?>    
                                         <li>
                                            <a href="verificar_recibo_pago.php?cedula=<?php echo $_SESSION['cedula']; ?>" ><span class='glyphicon glyphicon-asterisk'></span> Validar Constancia/Recibo</a>
                                         </li>
                                    <?php }?>
                                    <?php if ( ($_SESSION['prima_ant'] == "S") or ($_SESSION['usuario'] == "administrador") ) {?>    
                                         <li>
                                            <a href="calculo_antiguedad.php" ><span class='glyphicon glyphicon-asterisk'></span> Calculo Antiguedad</a>
                                         </li>
                                    <?php }?>
                                    <?php if ( ($_SESSION['prima_ant'] == "S") or ($_SESSION['usuario'] == "administrador") ) {?>    
                                         <li>
                                            <a href="calculo_antiguedad2019.php" ><span class='glyphicon glyphicon-asterisk'></span> Calculo Antiguedad 2018</a>
                                         </li>
                                    <?php }?>
                                    <?php if ( ($_SESSION['prima_ant'] == "S") or ($_SESSION['usuario'] == "administrador") ) {?>    
                                         <!--<li>
                                            <a href="../lib/MPDF57/examples/prima_antgen.php" ><span class='glyphicon glyphicon-asterisk'></span> Reporte Total 2018</a>
                                         </li>-->
                                    <?php }?>

                                </ul>
                             </li>                       
                             <?php } ?> 
<!--
                         <li>
                            <a href='#' class='dropdown-toggle' data-toggle='dropdown'><span class='glyphicon glyphicon-earphone'></span> Comunicaciónes</a>
                            <ul class='dropdown-menu'>
                                 <li>
                                    <a href='bibliored.php'><span class='glyphicon glyphicon-asterisk'></span> Biblio Red</a>
                                 </li>
                                 <li>
                                    <a href='http://mail.iabim.gob.ve'><span class='glyphicon glyphicon-asterisk'></span> Correo Electronico (Interno)</a>
                                 </li>
                            </ul>
                          </li>                       
-->

                         <?php if ( ($_SESSION['biometrico'] == true) or ($_SESSION['sigebip'] == "S") or ($_SESSION['sigestec'] == "S") or ($_SESSION['sigeseg'] == "S") or ($_SESSION['sigecop'] == "S") or ($_SESSION['sigi'] == "S") or ($_SESSION['centinela'] == "S") or ($_SESSION['oac'] == "S")){?> 
                         <li>
                            <a href='#' class='dropdown-toggle' data-toggle='dropdown'><span class=' glyphicon glyphicon-folder-close'></span> Sistemas Internos</a>
                            <ul class='dropdown-menu'>
                                <?php if (($_SESSION['biometrico'] == true) or ($_SESSION['usuario'] == "administrador")){?>         
                                    <li>
                                        <a target="_blank" href='biometrico.php?cedula=<?php echo $_SESSION['cedula']; ?>'><span class='glyphicon glyphicon-asterisk'></span> Record de Asistencia</a>
                                    </li>
                                <?php } if ( ($_SESSION['sigebip'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
                                    <li>
<!--                                        <a target="_blank" href='../../sigebip/principal.php'><span class='glyphicon glyphicon-asterisk'></span> Sigebip</a>-->
                                        <a target="_blank" href='http://www.iabim.gob.ve/pmb/'><span class='glyphicon glyphicon-asterisk'></span>Catalogo Miranda "Pmb"</a>
                                    </li>
                                <?php } if ( ($_SESSION['sigestec'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
                                    <li>
                                        <a target="_blank" href='../../sigestec/principal.php'><span class='glyphicon glyphicon-asterisk'></span> Sigestec</a>
                                    </li>
                                <?php } if ( ($_SESSION['sigeseg'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
                                    <li>
                                        <a target="_blank" href='../../sigeseg/principal.php'><span class='glyphicon glyphicon-asterisk'></span> Sigeseg</a>
                                    </li>
                                <?php } if ( ($_SESSION['sigecop'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
                                    <li>
                                        <a target="_blank" href='../../sigecop/principal.php'><span class='glyphicon glyphicon-asterisk'></span> Sigecop</a>
                                    </li>
                                <?php } if ( ($_SESSION['sigi'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
<!--
                                    <li>
                                        <a target="_blank" href='construccion.php'><span class='glyphicon glyphicon-asterisk'></span> Sigi</a>
                                    </li>
-->
                                <?php } if ( ($_SESSION['centinela'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
                                    <li>
                                        <a target="_blank" href='../../centinela/principal.php'><span class='glyphicon glyphicon-asterisk'></span> Centinela</a>
                                    </li>
                                <?php } if ( ($_SESSION['oac'] == "S") or ($_SESSION['usuario'] == "administrador")) {?>         
<!--
                                    <li>
                                       <a target="_blank" href='../../project_oac/oac_login.php'><span class='glyphicon glyphicon-asterisk'></span> Oac (Atencion al ciudadano)</a>
                                    </li>
-->
                                <?php } ?>            
<!--
                                    <li>
                                       <a href='http://iabim.gob.ve/pmb/'><span class='glyphicon glyphicon-asterisk'></span>Pmb</a>
                                    </li>
-->
                            </ul>
                         </li>                       
                         <?php } ?>

                        <?php if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){?>    
                            <li>
                            <a href='#' class='dropdown-toggle' data-toggle='dropdown'><span class='glyphicon glyphicon-cog'></span> Panel de Ctrl</a>
                                <ul class='dropdown-menu'>
                                    <li>
                                        <a href='ingreso_usuario.php'><span class='glyphicon glyphicon-asterisk'></span> Ingreso Usuarios</a>
                                    </li>
                                    <li>
                                        <a href='uniDepend.php'><span class='glyphicon glyphicon-asterisk'></span> Unidad / Dependencia</a>
                                    </li>
                                    <li>
                                        <a href='galeria.php'><span class='glyphicon glyphicon-asterisk'></span> Galeria de Imagenes</a>
                                    </li>
                                    <li>
                                        <a href='calculo_antiguedad.php'><span class='glyphicon glyphicon-asterisk'></span> Calculo Antiguedad</a>
                                    </li>                                 
                                </ul>
                            </li>                       
                        <?php } ?>
                         <li>
                         </li>
                    </ul>

                    <ul class="nav navbar-nav navbar-right">
                        <li>
                        <div class="dropdown">
                          <?php if(!empty($_SESSION['usuario'])){ ?>
                              <form method="POST" id="salir">
                                <input type="hidden" name="boton" id="boton" value="salirSesion">
                              </form>
                          <?php } ?>
                          <button type="button" class="btn btn-sp navbar-btn" data-toggle="dropdown" onClick="salir()">
                            <?php  
                                if(!empty($_SESSION['usuario'])){
                                    echo "<i class='fa fa-user fa-lg text-success'></i> Salir";
                                }
                            ?>                            
                          </button>
                        </div>
                         </li>

                         <li>                             
                             <a href='#'><span class='glyphicon glyphicon-time'></span> <?php echo ''.date("g:i:s:A");?><?php if(!empty($_SESSION['usuario'])){echo " User: ".$_SESSION['nombre']; } ?>.</a>
                         </li>
                    </ul>

                </div>
            </nav>
        </div>
    </div>
</div>













