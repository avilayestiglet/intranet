<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){    
        header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
    }
	include_once('../config/conexionMySql.php');
	include_once("../lib/validacionEntrada.php"); 
	require("../lib/convertfecha.php");
?>

<?php 
	$classconec= new conexion();
    $fecha_actual=date("Y-m-d");
    $hora_actual=date("H:i:s");	
	$cedant=0;
if (isset($_GET['cedant'])){
	$cedant=$_GET['cedant']; }
if (isset($_POST['cedant'])){
    $cedant=$_POST['cedant']; }
	
   	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
		$queryrp2="select cedula, nombre, apellido from usuario where estatus = 'A'order by cedula"; 
	}else{
		$queryrp2="select cedula, nombre, apellido from usuario where estatus = 'A' order by cedula"; 
	}
	$Rqueryrp3=$classconec->consulta_lista($queryrp2);
///////////////////////////////// ///////
//echo $cedant;
								if ($cedant > 0  )	{
									$boton = "Buscar";}
							

?>


<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <div class="panel panel-default">
                  <div class="panel-body">
						<div class="row">
							<div class="col-md-12">
								<h4 class="text-center">
									<strong>Prima de  Antiguedad</strong></h4>
							  <br>
							</div>
						</div>
						<table width='100%' border="1" cellpadding='2' cellspacing='2' class='list'>
        <thead>
          <tr class="tablaformulario">
            <th colspan="8">       

        <div align="center" class="titulo_planilla">FUNCIONARIOS</div>
        <tr class="titulodivision">
          <td width="3%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">N&ordm;</h1></td>
          <td width="22%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37"> NOMBRE Y APELLIDO</h1></td>
          <td width="16%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">FECHA / HORA </h1>
          <td width="13%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">VISITANTE</h1></td>
          <td width="30%" align="center" class='titulodivision Estilo37'><h1 class="Estilo37">UNIDAD DESTINO</h1></td>
         
         
        </tr>

  </tr>
 <?php /* if (isset($_POST['Buscar'])) {

$classconec= new conexion();
$textfield2=$_POST['textfield2'];
$textfield3=$_POST['textfield3'];


$queryconsultavis2="select cedula,nombre,apellido from centinela_visitante"; 
$classlistavis=$classconec->consulta_lista($queryconsultavis);
$MostrarFila=pg_fetch_array($classlistavis);
$cedula=$MostrarFila[0];
$nombre=$MostrarFila[1];
$apellido=$MostrarFila[2];

echo $queryconsultacargo="select * from centinela_historico where nombre LIKE '".trim(strtoupper($_POST['textfield2']))."%' and cedula='".$cedula."' AND apellido LIKE '".trim(strtoupper($_POST['textfield3']))."%'";
$classlista=$classconec->consulta_lista($queryconsultacargo);
$classlista2=$classconec->consulta_lista($queryconsultacargo);
} */
?>  
  <?php //} ?>
      </table>


						<div class="row">
							<div class="col-md-12">
								<?php

                                /* }else{
								    echo $cedula=$cedant;
									$textfield=$cedant;
									$boton = "Buscar";
								}*/
   									
								   if((isset($_POST['boton']))){
    									if ($_POST['boton'] == "Buscar") {
    										if( (!empty($_POST['nombre'])) or (!empty($_POST['apellido'])) or (!empty($_POST['cedula'])) ){
    										$textfield=$_POST['cedula'];
    										//$textfield2=$_POST['nombre'];
    										//$textfield3=$_POST['apellido'];
    										$cedula=strlen($textfield);
								
    										if ($cedula > 0) {
    					                      	if($_SESSION['prima_ant'] == "S" or $_SESSION['usuario'] == "administrador"){
    												$queryconsultacargo="select * from usuario where cedula='".$textfield."'"; 
    											}else{
    												$queryconsultacargo="select * from usuario where cedula='".$textfield."' and estatus='A'"; 
    											}}
    										$in= new Conectar();
    										$classlista=$classconec->consulta_lista($queryconsultacargo);
    										$classlista2=$classconec->consulta_lista($queryconsultacargo);
    										$num_row=pg_fetch_row($classlista2);
    										if ($num_row > 0){
   											if (empty($cedula)) {
    										} else {
    									echo "<br>";
    									echo "<div class='row clearfix'>";
    											while($row=pg_fetch_array($classlista)){
    													$fe5=date("Y"."-"."m"."-"."d"); 
    													$fe2=date("d"); 
    													$fe3=date("F"); 
    													if ($fe3=="January") $fe3="Enero";
    													if ($fe3=="February") $fe3="Febrero";
    													if ($fe3=="March") $fe3="Marzo";
    													if ($fe3=="April") $fe3="Abril";
    													if ($fe3=="May") $fe3="Mayo";
    													if ($fe3=="June") $fe3="Junio";
    													if ($fe3=="July") $fe3="Julio";
    													if ($fe3=="August") $fe3="Agosto";
    													if ($fe3=="September") $fe3="Septiembre";
    													if ($fe3=="October") $fe3="Octubre";
    													if ($fe3=="November") $fe3="Noviembre";
    													if ($fe3=="December") $fe3="Diciembre";

    													$fe4=date("Y");
    													$fe5=date("F"); 
    													if ($fe5=="January") $fe5="12";
    													if ($fe5=="February") $fe5="01";
    													if ($fe5=="March") $fe5="02";
    													if ($fe5=="April") $fe5="03";
    													if ($fe5=="May") $fe5="04";
    													if ($fe5=="June") $fe5="05";
    													if ($fe5=="July") $fe5="06";
    													if ($fe5=="August") $fe5="07";
    													if ($fe5=="September") $fe5="08";
    													if ($fe5=="October") $fe5="09";
    													if ($fe5=="November") $fe5="10";
    													if ($fe5=="December") $fe5="11";

    													if($fe5==12){
    													$fe4=date("Y")-1;}
    													$dianom=0; 
    													if ($fe5=="01") $dianom="31";
    													if ($fe5=="02") $dianom="28";
    													if ($fe5=="03") $dianom="31";
    													if ($fe5=="04") $dianom="30";
    													if ($fe5=="05") $dianom="31";
    													if ($fe5=="06") $dianom="30";
    													if ($fe5=="07") $dianom="31";
    													if ($fe5=="08") $dianom="31";
    													if ($fe5=="09") $dianom="30";
    													if ($fe5=="10") $dianom="31";
    													if ($fe5=="11") $dianom="30";
    													if ($fe5=="12") $dianom="31";
    													$fechnom=$fe4."-".$fe5."-".$dianom;

    												$srp="select nomcar from recibo_pago where cedemp='".$row["cedula"]."' and fecnom='".$fechnom."'"; 
    												$msrc=$in->select($srp);
    												$rmsrp=mysql_fetch_array($msrc);
    												$nomcar=$rmsrp[0];
    												$nomcar= str_replace("”", '"', $nomcar);
    												$nomcar= str_replace("“", '"', $nomcar);
    												$nomcar= str_replace("á", '&aacute;', $nomcar); 
    												$nomcar= str_replace("Á", '&Aacute;', $nomcar);
    												$nomcar= str_replace("à", '&aacute;', $nomcar); 
    												$nomcar= str_replace("À", '&Aacute;', $nomcar);
    												$nomcar= str_replace("é", '&eacute;', $nomcar);
    												$nomcar= str_replace("è", '&eacute;', $nomcar);
    												$nomcar= str_replace("È", '&Eacute;', $nomcar);
    												$nomcar= str_replace("É", '&Eacute;', $nomcar);
    												$nomcar= str_replace("ì", '&iacute;', $nomcar);
    												$nomcar= str_replace("í", '&iacute;', $nomcar);
    												$nomcar= str_replace("Ì", '&Iacute;', $nomcar);
    												$nomcar= str_replace("Í", '&Iacute;', $nomcar);
    												$nomcar= str_replace("ò", '&oacute;', $nomcar);
    												$nomcar= str_replace("ó", '&oacute;', $nomcar);
    												$nomcar= str_replace("Ó", '&Oacute;', $nomcar);
    												$nomcar= str_replace("Ò", '&Oacute;', $nomcar);
    												$nomcar= str_replace("ù", '&uacute;', $nomcar);
    												$nomcar= str_replace("ú", '&uacute;', $nomcar);
    												$nomcar= str_replace("Ù", '&Uacute;', $nomcar);
    												$nomcar= str_replace("Ú", '&Uacute;', $nomcar);
    												$nomcar= str_replace("ñ", '&ntilde;', $nomcar);
    												$nomcar= str_replace("Ñ", '&Ntilde;', $nomcar);
    												$nomcar= str_replace("ü", '&uuml;', $nomcar);
    												$nomcar= str_replace("Ü", '&Uuml;', $nomcar);

    									   echo "<div class='col-md-2 column'>".
    												"<div class='panel panel-sp'>".
    													"<div class='panel-body'>";
    													if (file_exists("../imagenes/fotos/".$row[0].".jpg") ) { 
    														echo "<img src='../imagenes/fotos/".$row[0].".jpg' width='150' height='150' class='img-circle'/>";
    													}else{
    														echo "<img src='../imagenes/fotos/general.jpg' width='150' height='150' class='img-circle'/>";
    													}
    											  echo "</div>".
    										   	    "</div>".
    									   	    "</div>".

    									        "<div class='col-md-10 column'>".
    				                                "<div class='panel panel-sp'>".
    						                     	"<div class='panel-heading'>".
    						                        	"<h3 class='panel-title'>".
    							                        	"<i class='fa fa-street-view fa-lg faa-pulse animated'></i> Datos Personales".
    						                        	"</h3>".
    							                    "</div>".
    								                "<div class='panel-body'>".
    	       											"<div class='form-horizontal'>".
    							                             "<div class='form-group'>".
    								                             "<form method='POST' id='formGuardar'>".
     							                                 "<label class='col-md-2 control-label'>Nombre</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='nombre' id='nombre' type='text' class='form-control' value='".$row[1]."'readonly>".
    							                                 "</div>".

    							                                 "<label class='col-md-2 control-label'>Apellido</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='apellido' id='apellido' type='text' class='form-control' value='".$row[2]."'readonly>".
    							                                 "</div>". 
    							                             "</div>".

    							                             "<div class='form-group'>".
    							                                 "<label class='col-md-2 control-label'>Nº C.I</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input type='text' class='form-control' value='".$row[0]."' readonly>".
    							                                     "<input name='cedula' id='cedula' type='hidden' value='".$row[0]."'>".
    							                                 "</div>". 

    							                                 "<label class='col-md-2 control-label'>Cargo Actual</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='cargo' id='cargo' type='text' class='form-control' value='"; if(empty($nomcar)){echo"SIN CARGO(INACTIVO)";}else{echo $nomcar;} echo "'readonly>".
    							                                 "</div>".
    							                             "</div>".
    	                                                
    							                             "<div class='form-group'>".
    							                                 "<label class='col-md-2 control-label'>Email Personal</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='emailPerson' id='emailPerson' type='email' class='form-control' value='"; if($row['3'] != NULL) echo $row[3]; else echo "notiene@notiene.com"; echo "'readonly>".
    							                                 "</div>". 

    							                                 "<label class='col-md-2 control-label'>Email Inst.</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='emailInstu' id='emailInstu' type='email' class='form-control' value='"; if($row['12'] != NULL) echo $row[12]; else echo "notiene@notiene.com"; echo "'readonly>".
    							                                 "</div>".
    							                             "</div>".

    							                             "<div class='form-group'>".
    							                                 "<label class='col-md-2 control-label'>Tel. Celular</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='tel_cel' id='tel_cel' type='text' class='form-control' value='"; if($row['13'] != NULL) echo $row[13]; else echo "No fue suministrado/No posee"; echo "'readonly>".
    							                                 "</div>".
    							                                 "<label class='col-md-2 control-label'>Tel. Habitacion</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='tel_loc' id='tel_loc' type='text' class='form-control' value='"; if($row['14'] != NULL) echo $row[14]; else echo "No fue suministrado/No posee"; echo "'readonly>".
    							                                 "</div>".
    							                             "</div>".

    							                    
    						                        "</div>".
    					                            "</div>".
    											    "</div>";
										  }   echo  "</div>";
    			                      	if($_SESSION['prima_ant'] == "S" or $_SESSION['usuario'] == "administrador"){
											$inant= new Conectar();	
   											$antigSql="select fecing,fecegr,observ from priantig where cedemp = '".$textfield."'";
											$antig=$inant->select($antigSql);
											$antigfec=$inant->select($antigSql);
											$antignom=$inant->select($antigSql);
											$at=mysql_num_rows($antignom);
											$att=mysql_num_rows($antignom);
													$anot1=0;
													$mest1=0;
													$diat1=0;										   

    									   echo "<div class='col-md-12 column'>".
    				                                "<div class='panel panel-default'>".
    						                     	"<div class='panel-heading'>".
    															"<div class='row'>".
    																"<div class='col-md-4'>".
    										                        	"<h3 class='panel-title'>".
    											                        	"<i class='fa fa-file-text fa-lg faa-pulse animated'></i> <strong>Antiguedad del Usuario</strong>".
    										                        	"</h3>".
    																"</div>".
    																"<div class='col-md-8'>".
    																"</div>".
    														 	"</div>".
    							                    "</div>".


    								                "<div class='panel-body'>".
    	       											"<div class='form-horizontal'>".

		    												 "<table id='tabla_general' class='table table-bordered'>".
		    												 	 "<thead>".
		    														 "<tr>".
		    															 "<th>#</th>".
		    															 "<th>FECHA DE INGRESO</th>".
		    															 "<th>FECHA DE EGRESO</th>".
		    															 "<th >TIEMPO</th>".
		    															 "<th>OBSERVACIONES</th>".
		    															 "<th>ACCIÓN</th>".
		    														 "</tr>".
		    													 "</thead>".
		    													"<tbody>";
 													if($at>0){
													$ida=1;
													while ($ida <= $at) { 
													$rowantiguedad = mysql_fetch_array($antig);
													$fecing=$rowantiguedad[0];
													$fecegr=$rowantiguedad[1];
													$observ=$rowantiguedad[2];
													$fecha1 = new DateTime($fecing);
													$fecha2 = new DateTime($fecegr);
													$fecha = $fecha1->diff($fecha2);
													$ano = ($fecha->y);
													$mes = ($fecha->m);
													$dia = ($fecha->d);
													$tiempo = $ano ."     Años    ". $mes ."    Meses  y  ". $dia ."     Dias   ";
																echo 	"<tr>".
																		"<td>". $ida ."</td>".
																		"<td>". fsalida2($fecing) ."</td>".
																		"<td>". fsalida2($fecegr) ."</td>".
																		"<td>". $tiempo ."</td>".
																		"<td>". $observ ."</td>".
																		"<td align='center'>".
																			"<form method='POST'>".
    																		"<input type='hidden' id='fecing' name='fecing' value='".$fecing."'/>".
    																		"<input type='hidden' id='cedula' name='cedula' value='".$textfield."'/>".
																			
    																		"<p><a href='eli_antiguedad.php?fecing=".$fecing."&& cedula=".$textfield."'>Eliminar</p></form></td>".
													    $ida=$ida+1;
															 }};
 													if($att>0){
													$idacal=1;
													while ($idacal <= $att) { 
													$rowantigfec = mysql_fetch_array($antigfec);
													$fecingfec=$rowantigfec[0];
													$fecegrfec=$rowantigfec[1];
													$fechacal1 = new DateTime($fecingfec);
													$fechacal2 = new DateTime($fecegrfec);
													$fechacal = $fechacal1->diff($fechacal2);
													$anocal = ($fechacal->y);
													$mescal = ($fechacal->m);
													$diacal = ($fechacal->d);
															$anot1=$anot1+$anocal;
															$diat1=$diat1+$diacal;
																	if($diat1 > 30){
																	$diat1=$diat1-30;
																	$mest1=$mest1+1;
																	}
															$mest1=$mest1+$mescal;
																	if($mest1 > 12){
																	$mest1=$mest1-12;
																	$anot1=$anot1+1;
																	}
														    $idacal=$idacal+1;
												    }}
													else{
													$ida=1;}
												$inactual= new Conectar();	
   												$actualSql="select fecing from nphojint where codemp = '".$textfield."' group by codemp";
												$actual=$inactual->select($actualSql);
												$actualnum=$inactual->select($actualSql);
													    $act=mysql_num_rows($actualnum);
 														if($act>0){
														$rowactual = mysql_fetch_array($actual);
														$fecingact=$rowactual[0];
														$feccal1 = new DateTime($fecingact);
														$feccal2 = new DateTime($fecha_actual);
														$fecactual = $feccal1->diff($feccal2);
														$anotrn = ($fecactual->y);
														$mestrn = ($fecactual->m);
														$diatrn = ($fecactual->d);
														$anoact = ($fecactual->y);
														$mesact = ($fecactual->m);
														$diaact = ($fecactual->d);
															$diaact=$diaact+$diat1;
																	if($diaact > 30){
																	$diaact=$diaact-30;
																	$mesact=$mesact+1;
																	}
															$mesact=$mesact+$mest1;
																	if($mesact >= 12){
																	$mesact=$mesact-12;
																	$anoact=$anoact+1;
																	}
																	

														$tiempo2 = $anotrn ."     Años    ". $mestrn ."    Meses  y  ". $diatrn ."     Dias   ";
														$anoactual1= $anot1+$anoact;
														$anoactual= $anoactual1;
														$totalt=$anoactual1 ."     Años    ";
														
														if($anoactual ==1){
														$porcentaje="2%";}
														if($anoactual ==2){
														$porcentaje="4 %";}
														if($anoactual ==3 ){
														$porcentaje="6 %";}
														if($anoactual ==4 ){
														$porcentaje="8 %";}
														if($anoactual ==5 ){
														$porcentaje="10 %";}
														if($anoactual ==6 ){
														$porcentaje="12 %";}
														if($anoactual ==7 ){
														$porcentaje="15 %";}
														if($anoactual ==8){
														$porcentaje="17%";}
														if($anoactual ==9){
														$porcentaje="20%";}
														if($anoactual ==10){
														$porcentaje="22%";}
														if($anoactual ==11){
														$porcentaje="25%";}
														if($anoactual ==12){
														$porcentaje="28%";}
														if($anoactual ==13){
														$porcentaje="30%";}
														if($anoactual ==14){
														$porcentaje="33%";}
														if($anoactual ==15){
														$porcentaje="36%";}
														if($anoactual ==16){
														$porcentaje="39%";}
														if($anoactual ==17){
														$porcentaje="42%";}
														if($anoactual ==18){
														$porcentaje="46%";}
														if($anoactual ==19){
														$porcentaje="49%";}
														if($anoactual ==20){
														$porcentaje="52%";}
														if($anoactual ==21){
														$porcentaje="56%";}
														if($anoactual ==22){
														$porcentaje="59%";}
														if($anoactual >=23){
														$porcentaje="60%";}														
														};
															    echo "<tr>".
																		"<td>". $ida ."</td>".
																		"<td>". fsalida2($fecingact) ."</td>".
																		"<td>ACTIVO</td>".
																		"<td>". $tiempo2 ."</td>".
																		"<td>FUNCIONARIO ACTIVO</td>".
																		"<td></td>".
																	"</tr>";
																	$ida=$ida+1;
															   	    echo "<tr>".
																		"<td>". $ida ."</td>".
																		"<td></td>".
																		"<td align='right'>TOTAL DE AÑOS TRANSCURRIDOS</td>".
																		"<td align='center'>". $totalt ."</td>".
																		"<td>". $porcentaje ."</td>".
																		"<td align='center'>".
																			"<form method='POST'>".
    																		"<input type='hidden' id='cedula' name='cedula' value='".$textfield."'/>".
																			"<p><a href='agre_antiguedad.php?cedula=".$textfield."'>Agregar Antiguedad</p></form></td>".
																	"</tr>".
		    													 "</tbody>".
		    												"</table>".
    								                    "</div>".
    							                    "</div>".
    						                    "</div>";
    											
											  }
    										}
									?>									

		<!--ELSE DEL if($num_row > 0)-->
        <?php 
			 } else {
		?>

		<div class="row">
			<div class="col-md-12">
				<br>
				<div class="jumbotron alert-danger">
					<div class="container">
						<h1>No existe el registro</h1>
						<p>Intente con otros datos</p>
					</div>
				</div>		
			</div>
		</div>
        <?php 
					}
				}}else{
					echo "<div class='row'>".
					"<div class='col-md-12'>".
						"<br>".
						"<div class='jumbotron alert-danger'>".
							"<div class='container'>".
								"<h1>Error ! Campos vacios</h1>".
								"<p>Busque por cedula, nombre o apellido</p>".
							"</div>".
						"</div>".		
						"</div>".
					"</div>";	 	
				}
	}	
	?>
							        </tbody>
							    </table>
							</div>
						</div>



				</div>
			</div>
		</div>
	</div>
</div>



