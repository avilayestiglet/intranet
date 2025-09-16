<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){    
        header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
    }
	include_once('../config/conexionMySql.php');
	include_once("../lib/validacionEntrada.php"); 
?>
<?php 
	$classconec= new conexion();
    $fecha_actual=date("Y-m-d");
    $hora_actual=date("H:i:s");	
   	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
		$queryrp2="select cedula, nombre, apellido from usuario order by cedula"; 
	}else{
		$queryrp2="select cedula, nombre, apellido from usuario where estatus = 'A' order by cedula"; 
	}
	$Rqueryrp3=$classconec->consulta_lista($queryrp2);

    if(isset($_POST['boton'])){
    	if($_POST['boton'] == "guardar"){
    		if(comprobarValoresPOST($_POST)){			
    			foreach ($_POST as $key => $valoresNull) {
    				if($valoresNull == "No fue suministrado/No posee"){
    					$_POST[$key] = null;
    				}
    			}
    			$cadenaSql="update usuario set ".
    								"nombre='".strtoupper($_POST['nombre'])."', ".
    								"apellido='".strtoupper($_POST['apellido'])."', ".
    								"correo='".strtoupper($_POST['emailInstu'])."', ".
    								"usuario='".strtolower($_POST['usuario'])."', ".
    								"clave='".$_POST['claveUsuario']."', ".
    								"estatus='".$_POST['estatus']."', ".
    								"correoper='".strtoupper($_POST['emailPerson'])."', ".
    								"telef1='".$_POST['tel_cel']."', ".
    								"telef2='".$_POST['tel_loc']."' ".
    								"where cedula='".$_POST['cedula']."' ";
    			$conexionPgSql= new conexion();
    			if ($conexionPgSql->envia_registroweb($cadenaSql) == true){
    				$ejecucion['proceso'] = TRUE;
    				$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Modificado con exito los datos";
    			}else{	
    				$ejecucion['proceso'] = FALSE;
    				$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de insertar, datos incorrectos";
    			}
    		}else{
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Algunos valores se encuentran vacios";
    		}
    	}
    }

	//OPCION PARA GUARDAR EL ACCESO A LOS SITEMAS INTERNOS
    if(isset($_POST['accion'])){
        if ($_POST['accion'] == "insertarSistemasI"){
            $queryregistroweb="insert into usuario_sistemas (cedula, ".
            				                                "sigebip, ".
            				                                "sigestec, ".
            				                                "sigeseg, ".
            				                                "sigecop, ".
            				                                "sigi, ".
            				                                "centinela, ".
            				                                "oac, ".
            				                                "fec_reg, ".
            				                                "hora) ".
    															"values ".
    														"('".$_POST['cedula']."', ".
    														 "'".$_POST['sigebip']."', ".
    														 "'".$_POST['sigestec']."', ".
    														 "'".$_POST['sigeseg']."', ".
    														 "'".$_POST['sigecop']."', ".
    														 "'".$_POST['sigi']."', ".
    														 "'".$_POST['centinela']."', ".
    														 "'".$_POST['oac']."', ".
    														 "'".$fecha_actual."', ".
    														 "'".$hora_actual."')";
            if ($classconec->envia_registroweb($queryregistroweb) == true){
    			$ejecucion['proceso'] = TRUE;
    			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Actualizacion de sistemas Internos realizada con exito";
    		}else{	
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de actualizar accesos a Sistemas Internos";
    		}
        }//LLAVE FINAL INSERTAR OPCIONES ACCESO SISTEMAS

        if ($_POST['accion'] == "modificarSistemasI"){
            $queryregistroweb="UPDATE usuario_sistemas set ".
            										  "sigebip='".$_POST['sigebip']."', ".
            										  "sigestec='".$_POST['sigestec']."',  ".
            										  "sigeseg='".$_POST['sigeseg']."', ".
            										  "sigi='".$_POST['sigi']."', ".
            										  "centinela='".$_POST['centinela']."', ".
            										  "oac='".$_POST['oac']."', ".
            										  "recibo='".$_POST['rdp']."', ".
            										  "prima_ant='".$_POST['prima_ant']."', ".
            										  "fec_reg='".$fecha_actual."' , ".
            										  "hora='".$hora_actual."' ".
            										  "where ".
            										  "cedula='".$_POST['cedula']."'";
            if ($classconec->envia_registroweb($queryregistroweb) == true){
    			$ejecucion['proceso'] = TRUE;
    			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Actualizacion de acceso a Sistemas Internos con exito";
    		}else{	
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de actualizar accesos a Sistemas Internos";
    		}
        }//LLAVE FINAL MODIFICAR OPCIONES ACCESO SISTEMAS

        if ($_POST['accion'] == "insertarRecordAsi"){
            $queryregistroweb2="insert into biometrico (cedula, ".
    												   "dbi, ".
    												   "dga, ".
    												   "dst, ".
    												   "pre, ".
    												   "ube, ".
    												   "uaf, ".
    												   "udt, ".
    												   "upp, ".
    												   "upt, ".
    												   "urh, ".
    												   "cah, ".
    												   "cju, ".
    												   "oac, ".
    												   "fec_reg, ".
    												   "hora, ".
    												   "lsg) ".
        											   		"values ".
        											   "('".$_POST['cedula']."', ".
        											    "'".$_POST['dicBiblio']."', ".
        											    "'".$_POST['dirGestionAdm']."', ".
        											    "'".$_POST['dirServicioTec']."', ".
        											    "'".$_POST['presidencia']."', ".
        											    "'".$_POST['unidadBiblioteca']."', ".
        											    "'".$_POST['unidadAdmin']."', ".
        											    "'".$_POST['unidadDesTecno']."', ".
        											    "'".$_POST['unidadPlan']."', ".
        											    "'".$_POST['unidadProcTec']."', ".
        											    "'".$_POST['unidadRecursos']."', ".
        											    "'".$_POST['cajaAhorro']."', ".
        											    "'".$_POST['consulJuridica']."', ".
        											    "'".$_POST['oficAtencion']."', ".
        											    "'".$fecha_actual."', ".
        											    "'".$hora_actual."', ".
        											    "'".$_POST['uniRedBiblio']."')";
            if ($classconec->envia_registroweb($queryregistroweb2) == true){
    			$ejecucion['proceso'] = TRUE;
    			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Actualizacion accesos a Record de Asistencia con exito";
    		}else{	
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de actualizar accesos a Record de Asistencia";
    		}
        }//


        if ($_POST['accion'] == "modificarRecordAsi"){
            $queryregistroweb2="UPDATE biometrico set ".
            									 "dbi='".$_POST['dicBiblio']."', ".
            									 "dga='".$_POST['dirGestionAdm']."', ".
            									 "dst='".$_POST['dirServicioTec']."', ".
            									 "pre='".$_POST['presidencia']."', ".
            									 "ube='".$_POST['unidadBiblioteca']."', ".
            									 "uaf='".$_POST['unidadAdmin']."', ".
            									 "udt='".$_POST['unidadDesTecno']."', ".
            									 "upp='".$_POST['unidadPlan']."', ".
            									 "upt='".$_POST['unidadProcTec']."', ".
            									 "urh='".$_POST['unidadRecursos']."', ".
            									 "cah='".$_POST['cajaAhorro']."', ".
            									 "cju='".$_POST['consulJuridica']."', ".
            									 "oac='".$_POST['oficAtencion']."', ".
            									 "fec_reg='".$fecha_actual."', ".
            									 "hora='".$hora_actual."', ".
            									 "urb='".$_POST['uniRedBiblio']."' ".
            									 "where ".
            									 "cedula='".$_POST['cedula']."'";
            if ($classconec->envia_registroweb($queryregistroweb2) == true){
    			$ejecucion['proceso'] = TRUE;
    			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Actualizacion accesos a Record de Asistencia con exito";
    		}else{	
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de actualizar accesos a Record de Asistencia";
    		}
        }


        /**
        EJECUCION DE HABILITAR/INHABILITAR ARCHIVOS Y FORMATOS
        **/
        if ($_POST['accion'] == "inhabilitarArchivo"){
            $cadenaSql="Delete from archivo_descarga ".
            		   "where ".
            		   "id_archivo='".$_POST['archivosQuePosee']."' ".
            		   "and ".
            		   "cedula='".$_POST['cedula']."'";
            if ($classconec->envia_registroweb($cadenaSql) == true){
    			$ejecucion['proceso'] = TRUE;
    			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Documento inhabilitado con exito";
    		}else{	
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de inhabilitar el documento";
    		}
        }

        if ($_POST['accion'] == "habilitarArchivo"){
            $queryregad="insert into archivo_descarga (cedula, ".
            										  "id_archivo, ".
            										  "fec_reg, ".
            										  "hora) ".
        											  "values ".
        											  "('".$_POST['cedula']."', ".
        											   "'".$_POST['archivosTodos']."', ".
        											   "'".$fecha_actual."', ".
        											   "'".$hora_actual."')"; 
            if ($classconec->envia_registroweb($queryregad) == true){
    			$ejecucion['proceso'] = TRUE;
    			$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Archivo Habilitado con exito";
    		}else{	
    			$ejecucion['proceso'] = FALSE;
    			$ejecucion['mensaje'] = "<i class='fa fa-times fa-lg text-danger'></i> Error al momento de Habilitar el archivo";
    		}
        }

        if($_POST['accion'] == "inhabilitarTodos"){
        	echo "<pre>";
        	var_dump($_POST);
        	echo "</pre>";
    		$cadenaConsultaPosee= "select id, nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$_POST['cedula']."' and tipo= '".$_POST['tipoDoc']."' order by nombre";
    		$recursoArchivosPosee=$classconec->consulta_lista($cadenaConsultaPosee); 	
    		while ($comad2=pg_fetch_array($recursoArchivosPosee)){
    	        $cadenaSql="Delete from archivo_descarga where cedula='".$_POST['cedula']."' and id_archivo ='".$comad2['0']."'";
    	        $classconec->envia_registroweb($cadenaSql);
    		} 
    		$ejecucion['proceso'] = TRUE;
    		$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Documentos Inhabilitados con exito";
        }

        if ($_POST['accion'] == "habilitarTodosFormatos"){
            $cadenaSql="SELECT id FROM archivos where tipo = 'FORMATOS INSTITUCIONALES' ORDER BY nombre";
            $Resqueryudt2=$classconec->consulta_lista($cadenaSql);
            while ($combo2=pg_fetch_array($Resqueryudt2)){	
                $usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_POST['cedula']."'";
                $clas_usua_intra=$classconec->consulta_lista($usua_intra);
                $res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
                if ($res_clas_usua_intra == 0){		 
                    $queryregad="insert into archivo_descarga (cedula, ".
                    										  "id_archivo, ".
                    										  "fec_reg, ".
                    										  "hora) ".
                    										  "values ".
                    										  "('".$_POST['cedula']."', ".
                    										   "'".$combo2['0']."', ".
                    										   "'".$fecha_actual."', ".
                    										   "'".$hora_actual."')";
                    $classconec->envia_registroweb($queryregad);
                } 
            }	
    		$ejecucion['proceso'] = TRUE;
    		$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Todos los Formatos Habilitados con exito";
        }

        if ($_POST['accion'] == "habilitarTodosArchivo"){
            $cadenaSql="SELECT id FROM archivos where tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY nombre";
            $Resqueryudt2=$classconec->consulta_lista($cadenaSql);
            while ($combo2=pg_fetch_array($Resqueryudt2))
            {	
                $usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_POST['cedula']."'";
                $clas_usua_intra=$classconec->consulta_lista($usua_intra);
                $res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
                if ($res_clas_usua_intra == 0){		 
                    $queryregad="insert into archivo_descarga (cedula, ".
                    										  "id_archivo, ".
                    										  "fec_reg, ".
                    										  "hora) ".
                    										  "values ".
                    										  "('".$_POST['cedula']."', ".
                    										   "'".$combo2['0']."', ".
                    										   "'".$fecha_actual."', ".
                    										   "'".$hora_actual."')";
                    $classconec->envia_registroweb($queryregad);
                } 
            }	
    		$ejecucion['proceso'] = TRUE;
    		$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Todos los Archivos Habilitados con exito";
        }

        if($_POST['accion']== "habilitarTodosArchivosV"){
            $cadenaSql="SELECT id FROM archivos where tipo = 'ARCHIVOS VARIOS' ORDER BY nombre";
            $Resqueryudt2=$classconec->consulta_lista($cadenaSql);
            while ($combo2=pg_fetch_array($Resqueryudt2))
            {	
                $usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$_POST['cedula']."'";
                $clas_usua_intra=$classconec->consulta_lista($usua_intra);
                $res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
                if ($res_clas_usua_intra == 0){		 
                    $queryregad="insert into archivo_descarga (cedula, ".
                    										  "id_archivo, ".
                    										  "fec_reg, ".
                    										  "hora) ".
                    										  "values ".
                    										  "('".$_POST['cedula']."', ".
                    										   "'".$combo2['0']."', ".
                    										   "'".$fecha_actual."', ".
                    										   "'".$hora_actual."')";
                    $classconec->envia_registroweb($queryregad);
                } 
            }	
    		$ejecucion['proceso'] = TRUE;
    		$ejecucion['mensaje'] = "<i class='fa fa-check fa-lg text-success'></i> Todos los Archivos Habilitados con exito";
        }
    }
    /**
	FINAL DE LOS MODIFICADORES DE ARCHIVOS/FORMATOS
    **/
?>

<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <div class="panel panel-default">
                  <div class="panel-body">
						<div class="row">
							<div class="col-md-3">
								<h4 class="text-center">
									<strong>Busqueda de Usuarios</strong>
								</h4>
								<br>
							</div>

							<div class="col-md-5 col-md-offset-4">
								<h4>
									<?php
                                        if(isset($_POST['boton'])){
    										if( $_POST['boton'] == "guardar"){
                                                $mensaje = true;
    										}else{
                                                $mensaje = false;
                                            }
                                        }
                                        if(isset($_POST['accion'])){
                                            if(($_POST['accion'] == "insertarSistemasI") or ( $_POST['accion'] == "modificarSistemasI") or ($_POST['accion'] == "modificarRecordAsi") or ($_POST['accion'] == "insertarRecordAsi") or ($_POST['accion'] == "habilitarArchivo") or ($_POST['accion'] == "inhabilitarArchivo") or($_POST['accion'] == "inhabilitarTodos") or ($_POST['accion'] == "habilitarTodosFormatos") or ($_POST['accion'] == "habilitarTodosArchivo") or ($_POST['accion'] == "habilitarTodosArchivosV")){
                                                $mensaje = true;
                                            }else{
                                                $mensaje= false;
                                            }

                                        }

                                        if(isset($_POST['accion'])){
                                            if($mensaje == true){
                                                echo $ejecucion['mensaje'];
                                            }else{
                                                echo $ejecucion['mensaje'];
                                            }
                                        }
									?>
								</h4>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<form class='form-horizontal' method='POST'>
								    <label class='col-md-1 control-label'>Cedula</label>
								    <div class='col-md-5'>
									    <select id="cedula" name="cedula" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="auto">
											<option value="">SELECCIONE</option>
											<?php								
												while ($combo2=pg_fetch_array($Rqueryrp3))
												{
													print '<option value="'.$combo2['0'].'">'.$combo2['0'].',  '.$combo2['1'].' '.$combo2['2'].'</option>';
												}
											?>
										</select> 					
								    </div>
									<div class="col-md-2">
										<input type="text" id="nombre" name="nombre" class="form-control" placeholder="Buscar por nombre"/>
									</div>
									<div class="col-md-2">
										<input type="text" id="apellido" name="apellido" class="form-control" placeholder="Buscar por apellido"/>
									</div>
									<div class="col-md-2">
										<button id="boton" name="boton" value="Buscar" type="submit" class="btn btn-other">Buscar</button>
									</div>

								</form>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<?php
                                    if((isset($_POST['boton']))){
    									if ($_POST['boton'] == "Buscar") {
    										if( (!empty($_POST['nombre'])) or (!empty($_POST['apellido'])) or (!empty($_POST['cedula'])) ){
    										$textfield=$_POST['cedula'];
    										$textfield2=$_POST['nombre'];
    										$textfield3=$_POST['apellido'];
    										$cedula=strlen($textfield);
    										if ($cedula > 0) {
    					                      	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
    												$queryconsultacargo="select * from usuario where cedula='".$textfield."'"; 
    											}else{
    												$queryconsultacargo="select * from usuario where cedula='".$textfield."' and estatus='A'"; 
    											}
    										} else {
    					                      	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
    												$queryconsultacargo="select * from usuario where nombre LIKE '".trim(strtoupper($_POST['nombre']))."%' AND apellido LIKE '".trim(strtoupper($_POST['apellido']))."%'";
    											}else{
    												$queryconsultacargo="select * from usuario where estatus='A' and nombre LIKE '".trim(strtoupper($_POST['nombre']))."%' AND apellido LIKE '".trim(strtoupper($_POST['apellido']))."%'";
    											}
    										}
    										$in= new Conectar();
    										$classlista=$classconec->consulta_lista($queryconsultacargo);
    										$classlista2=$classconec->consulta_lista($queryconsultacargo);
    										$num_row=pg_fetch_row($classlista2);
    										if ($num_row > 0){
    											if (empty($cedula)) {
    											echo "<br>".
    												 "<table id='tabla_general' class='table table-bordered'>".
    												 	 "<thead>".
    														 "<tr>".
    															 "<th>#</th>".
    															 "<th>Cedula</th>".
    															 "<th>Nombre</th>".
    															 "<th>Apellido</th>".
    															 "<th>Cargo</th>";
    							                      	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
    							                      		echo "<th>Usuario</th>".
    							                      			 "<th>Activo/Inactivo</th>";
    													}		 
    														echo "<th><i class='fa fa-eye fa-lg'></i></th>".
    														 "</tr>".
    													 "</thead>".
    													 "<tbody>";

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
    													//--------------------------------------					
    													//INSTANCIA DE LA CLASE QUE SE CONECTA CON SIGA EN ORACLE
    													//$r=new conect();
    													//INSTANCIA DE LA CLASE QUE SE CONECTA CON MYSQL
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
    										   $id = $id + 1;
    										   echo "<tr>".
    										          "<td>". $id ."</td>".
    										          "<td>".$row["cedula"]."</td>".
    										          "<td>".$row["nombre"]."</td>".
    										          "<td>".$row["apellido"]."</td>";
    										          if(empty($nomcar)){
    										          	echo "<td>SIN CARGO(INACTIVO)</td>";
    										          }else{										          	
    										          	echo "<td>".$nomcar."</td>";
    										          }
    							                      	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
    										       			echo "<td>".$row["usuario"]."</td>";
    										       			if($row["estatus"] == "A"){
    										       				echo "<td class='alert alert-success'><i class='fa fa-check fa-2x text-success'></i> Activo</td>";
    										       			}else{
    										       				echo "<td class='alert alert-danger'><i class='fa fa-close fa-2x text-danger'></i> Inactivo</td>";										       				
    										       			}
    										       		}
    										       echo "<td>".
    													"<form method='POST'>".
    															"<input type='hidden' id='cedula' name='cedula' value='".$row["cedula"]."'/>".
    															"<button id='boton' name='boton' value='Buscar' type='submit' class='btn btn-other'><i class='fa fa-street-view fa-lg'></i> Ver</button>".
    													"</form>".
    										          "</td>".
    										        "</tr>";
    										   }//END DEL WHILE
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
    							                                 "<label class='col-md-2 control-label'>Nº C.I</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input type='text' class='form-control' value='".$row[0]."' disabled>".
    							                                     "<input name='cedula' id='cedula' type='hidden' value='".$row[0]."'>".
    							                                 "</div>". 

     							                                 "<label class='col-md-2 control-label'>Nombre</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='nombre' id='nombre' type='text' class='form-control' value='".$row[1]."'/>".
    							                                 "</div>".
    							                             "</div>".

    							                             "<div class='form-group'>".
    							                                 "<label class='col-md-2 control-label'>Apellido</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='apellido' id='apellido' type='text' class='form-control' value='".$row[2]."'/>".
    							                                 "</div>". 

    							                                 "<label class='col-md-2 control-label'>Cargo</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='cargo' id='cargo' type='text' class='form-control' value='"; if(empty($nomcar)){echo"SIN CARGO(INACTIVO)";}else{echo $nomcar;} echo "'/>".
    							                                 "</div>".
    							                             "</div>".
    	                                                
    							                             "<div class='form-group'>".
    							                                 "<label class='col-md-2 control-label'>Email Personal</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='emailPerson' id='emailPerson' type='email' class='form-control' value='"; if($row['3'] != NULL) echo $row[3]; else echo "notiene@notiene.com"; echo "'/>".
    							                                 "</div>". 

    							                                 "<label class='col-md-2 control-label'>Email Inst.</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='emailInstu' id='emailInstu' type='email' class='form-control' value='"; if($row['12'] != NULL) echo $row[12]; else echo "notiene@notiene.com"; echo "'/>".
    							                                 "</div>".
    							                             "</div>".

    							                             "<div class='form-group'>".
    							                                 "<label class='col-md-2 control-label'>Tel. Celular</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='tel_cel' id='tel_cel' type='text' class='form-control' value='"; if($row['13'] != NULL) echo $row[13]; else echo "No fue suministrado/No posee"; echo "'/>".
    							                                 "</div>".
    							                                 "<label class='col-md-2 control-label'>Tel. Habitacion</label>".
    							                                 "<div class='col-md-4'>".
    							                                     "<input name='tel_loc' id='tel_loc' type='text' class='form-control' value='"; if($row['14'] != NULL) echo $row[14]; else echo "No fue suministrado/No posee"; echo "'/>".
    							                                 "</div>".
    							                             "</div>";

    								                      	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
    									                        echo "<div class='form-group'>".
    									                                 "<label class='col-md-2 control-label'>Usuario</label>".
    									                                 "<div class='col-md-4'>".
    									                                     "<input name='usuario' id='usuario' type='text' class='form-control' value='"; if($row['4'] != NULL) echo $row[4]; else echo "No fue suministrado/No posee"; echo "'/>".
    									                                 "</div>".

    																     "<label class='control-label col-md-2'>Clave</label>".
    																	 "<div class='col-md-4'>".
    																		 "<div class='input-group'>".
    																			"<div class='input-group-addon'><i class='fa fa-lock fa-lg faa-shake animated text-danger' id='key'></i></div>".
    																		 	"<input type='password' class='form-control' id='claveUsuario' name='claveUsuario' value=".$row['5'].">".
    																			"<div class='input-group-addon'><i class='fa fa-eye-slash fa-lg faa-pulse animated text-danger' id='eye'></i></div>".
    																		 "</div>".
    																	 "</div>".
    									                             "</div>".								                      		

    									                            "<div class='form-group'>".
    									                                 "<label class='col-md-2 control-label'>Estatus</label>".
    									                                 "<div class='col-md-4'>".
    									                                     "<select name='estatus' id='estatus' class='selectpicker' data-width='270'>";
    									                                     if($row['6'] == "A"){
    									                                     	echo "<option value='A' selected>Activo</option>".
    									                                     		 "<option value='N'>Inactivo</option>";
    									                                     }else{
    									                                     	echo "<option value='A'>Activo</option>".
    									                                     		 "<option value='N' selected>Inactivo</option>";
    									                                     }
    									                                echo "</select>".
    							                                        "<input name='boton' id='boton' type='hidden' class='form-control' value='guardar'/>".
    							                             "</form>";

    									                            echo "</div>".
    																	 "<div class='col-md-1 col-md-offset-3'>".
     																		"<a href='#' data-toggle='tooltip' data-placement='bottom' title='MODIFICAR' id='guardarModificacion' name='guardarModificacion'><i class='fa fa-wrench fa-3x faa-wrench animated'></i></a>".
    																	 "</div>".
																		 "<div class='col-md-1'>".
     																		"<a href='../lib/MPDF57/examples/arc.php?cedula=".$row['0']."' data-toggle='tooltip' data-placement='bottom' title='ARC'><i class='fa fa-file-o fa-3x faa-float animated'></i></a>".
    																	 "</div>".
    																	 "<div class='col-md-1'>".
     																		"<a href='recibo_de_pago.php?cedula=".$row['0']."' data-toggle='tooltip' data-placement='bottom' title='RECIBO DE PAGO'><i class='fa fa-file-o fa-3x faa-float animated'></i></a>".
    																	 "</div>".
    																	 "<div class='col-md-1'>".
     																		"<a href='solicitud_constancia_trabajo.php?cedula=".$row['0']."' data-toggle='tooltip' data-placement='bottom' title='CONSTANCIA'><i class='fa fa-file-text-o fa-3x faa-float animated'></i></a>".
    																	 "</div>".
    									                             "</div>";								                      		
    									                             $cedulaFuncionario = $row['0'];
    								                      	}
    							                    	}
    						                       echo "</div>".
    					                            "</div>".
    										    "</div>".
    									     "</div>";
    			                      	if($_SESSION['nivel'] == 1 or $_SESSION['usuario'] == "administrador"){
    										$cadenaSql="select * from usuario_sistemas where cedula = '".$cedulaFuncionario."'";
    										$recurso=$classconec->consulta_lista($cadenaSql);
    										$row = pg_fetch_assoc($recurso);


    										$cadenaSql="select * from biometrico where cedula =  '".$cedulaFuncionario."'";
    										$recurso=$classconec->consulta_lista($cadenaSql);
    										$rowSistemas = pg_fetch_assoc($recurso);

    										$cadenaConsultaTodos="SELECT id,nombre FROM archivos where tipo = 'DOCUMENTOS NORMATIVOS' ORDER BY nombre";
    										$recursoArchivosTodos=$classconec->consulta_lista($cadenaConsultaTodos);
    										
    										$cadenaConsultaPosee= "select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$cedulaFuncionario."' and tipo= 'DOCUMENTOS NORMATIVOS' order by nombre";
    										$recursoArchivosPosee=$classconec->consulta_lista($cadenaConsultaPosee); 	

    										$cadenaConsultaTodos="SELECT id,nombre FROM archivos where tipo = 'FORMATOS INSTITUCIONALES' ORDER BY nombre";
    										$recursoFormatoTodos=$classconec->consulta_lista($cadenaConsultaTodos);

    										$cadenaConsultaPosee= "select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$cedulaFuncionario."' and tipo='FORMATOS INSTITUCIONALES' order by nombre";
    										$recursoFormatoPosee=$classconec->consulta_lista($cadenaConsultaPosee); 	

     										$cadenaConsultaTodos="select * from archivos where tipo='ARCHIVOS VARIOS'";
    										$recursoArchivosVTodos=$classconec->consulta_lista($cadenaConsultaTodos); 	

     										$cadenaConsultaPosee="select id,nombre from archivos, archivo_descarga b  where id=b.id_archivo and cedula='".$cedulaFuncionario."' and tipo='ARCHIVOS VARIOS' ORDER BY nombre";
    										$recursoArchivosVPosee=$classconec->consulta_lista($cadenaConsultaPosee); 	


    									   echo "<div class='col-md-12 column'>".
    				                                "<div class='panel panel-sp'>".
    						                     	"<div class='panel-heading'>".
    															"<div class='row'>".
    																"<div class='col-md-2'>".
    										                        	"<h3 class='panel-title'>".
    											                        	"<i class='fa fa-file-text fa-lg faa-pulse animated'></i> Acceso al Sistema".
    										                        	"</h3>".
    																"</div>".
    																"<div class='col-md-4 col-md-offset-1'>".
    																	"Opciones de Acceso <strong>(Click sobre los iconos)</strong> ".
    																	"<i class='fa fa-long-arrow-right fa-lg'></i>".
    																"</div>".
    																"<div class='col-md-1'>".
    																	"<i class='hover-icon fa fa-cogs fa-lg text-success' data-toggle='tooltip' data-placement='bottom' title='SISTEMAS INTERNOS'></i>".
    																"</div>".
    																"<div class='col-md-1'>".
    																	"<i class='hover-icon fa fa-desktop fa-lg text-danger' data-toggle='tooltip' data-placement='bottom' title='RECORD DE ASISTENCIA'></i>".
    																"</div>".

    																"<div class='col-md-1'>".
    																	"<i class='hover-icon fa fa-sticky-note fa-lg text-danger' data-toggle='tooltip' data-placement='bottom' title='DOCUMENTOS NORMATIVOS'></i>".
    																"</div>".

    																"<div class='col-md-1'>".
    																	"<i class='hover-icon fa fa-file fa-lg text-danger' data-toggle='tooltip' data-placement='bottom' title='FORMULARIOS INSTITUCIONALES'></i>".
    																"</div>".

    																"<div class='col-md-1'>".
    																	"<i class='hover-icon fa fa-files-o fa-lg text-danger' data-toggle='tooltip' data-placement='bottom' title='ARCHIVOS VARIOS'></i>".
    																"</div>".
    														 	"</div>".
    							                    "</div>".


    								                "<div class='panel-body'>".
    	       											"<div class='form-horizontal'>".
    								                             /**
    																OPCIONES PARA RECORD ASISTENCIA
    								                             **/
    								                             "<div id='recordAsistencia' class='fuelux'>".
    															   	    "<div class='wizard' data-initialize='wizard' id='pestañasOpcionesSistema'>".
    																	  "<div class='steps-container'>".
    																	    "<ul class='steps'>".
    																	      "<li data-step='1' class='active'>".
    																	      		"<span class='badge'>1</span>Opciones Sistemas Internos<span class='chevron'></span>".
    																	      "</li>".
    																	      "<li data-step='2'>".
    																	      		"<span class='badge'>2</span>Opciones Sistemas Internos<span class='chevron'></span>".
    																	      "</li>".
    																	    "</ul>".
    																	  "</div>".

    																	  "<div class='actions'>".
    																	    "<button type='button' class='btn btn-primary btn-prev'><span class='glyphicon glyphicon-arrow-left'></span>Regresar</button>".
    																	    "<button type='button' class='btn btn-primary btn-next' data-last='Guardar'>Siguiente<span class='glyphicon glyphicon-arrow-right'></span></button>".
    																	  "</div>".


    																"<form method='POST' id='modificarSistemasInternos'>".
    							                               	    "<input name='cedula' id='cedula' type='hidden' value='".$cedulaFuncionario."'>";
    														if ($row != FALSE) {
    							                               echo "<input name='accion' id='accion' type='hidden' value='modificarSistemasI'>";
    						                                }else{
    							                               echo "<input name='accion' id='accion' type='hidden' value='insertarSistemasI'>";
    														}
    																 echo "<div class='step-content'>".
    																	    "<div class='step-pane active sample-pane alert' data-step='1'>".
    													                             "<div class='form-group'>".
    														                                "<label class='col-md-2 control-label'>SIGEBIP </label>".
    														                                "<div class='col-md-1'>".
    																                            "<div class='radio radio-success radio-inline'>".
    																                                "<input type='radio' name='sigebip' id='radio3' value='S'"; if($row['sigebip'] == "S"){ echo "checked";} echo">".
    																                                "<label for='radio3'>".
    																                                "</label>".
    																                            "</div>".
    																                            "<div class='radio radio-danger radio-inline'>".
    																                               "<input type='radio' name='sigebip' id='radio4' value='N'"; if(($row['sigebip'] == "N") or ($row == FALSE)  or ($row['sigebip'] == null)){ echo "checked";} echo">".
    																                               "<label for='radio4'>".
    																                                "</label>".
    																                            "</div>".
    															                            "</div>".

    														                                "<label class='col-md-2 control-label'>SIGI</label>".
    														                                "<div class='col-md-1'>".
    																                            "<div class='radio radio-success radio-inline'>".
    																                                "<input type='radio' name='sigi' id='radio3' value='S'"; if($row['sigi'] == "S"){ echo "checked";} echo">".
    																                                "<label for='radio3'>".
    																                                "</label>".
    																                            "</div>".
    																                            "<div class='radio radio-danger radio-inline'>".
    																                               "<input type='radio' name='sigi' id='radio4' value='N'"; if(($row['sigi'] == "N") or ($row == FALSE)  or ($row['sigi'] == null)){ echo "checked";} echo">".
    																                               "<label for='radio4'>".
    																                                "</label>".
    																                            "</div>".
    															                            "</div>".

    														                                "<label class='col-md-2 control-label'>SIGESTEC</label>".
    														                                "<div class='col-md-1'>".
    																                            "<div class='radio radio-success radio-inline'>".
    																                                "<input type='radio' name='sigestec' id='radio3' value='S'"; if($row['sigestec'] == "S"){ echo "checked";} echo">".
    																                                "<label for='radio3'>".
    																                                "</label>".
    																                            "</div>".
    																                            "<div class='radio radio-danger radio-inline'>".
    																                               "<input type='radio' name='sigestec' id='radio4' value='N'"; if(($row['sigestec'] == "N") or ($row == FALSE)  or ($row['sigestec'] == null)){ echo "checked";} echo">".
    																                               "<label for='radio4'>".
    																                                "</label>".
    																                            "</div>".
    															                            "</div>".

    														                                "<label class='col-md-2 control-label'>CENTINELA</label>".
    														                                "<div class='col-md-1'>".
    																                            "<div class='radio radio-success radio-inline'>".
    																                                "<input type='radio' name='centinela' id='radio3' value='S'"; if($row['centinela'] == "S"){ echo "checked";} echo">".
    																                                "<label for='radio3'>".
    																                                "</label>".
    																                            "</div>".
    																                            "<div class='radio radio-danger radio-inline'>".
    																                               "<input type='radio' name='centinela' id='radio4' value='N'"; if(($row['centinela'] == "N") or ($row == FALSE)  or ($row['centinela'] == null)){ echo "checked";} echo">".
    																                               "<label for='radio4'>".
    																                                "</label>".
    																                            "</div>".
    															                            "</div>".
    														                             "</div>".
    																	    "</div>".


    																	    "<div class='step-pane sample-pane alert' data-step='2'>".
    													                             "<div class='form-group'>".
    															                                "<label class='col-md-2 control-label'>SIGESEG</label>".
    															                                "<div class='col-md-1'>".
    																	                            "<div class='radio radio-success radio-inline'>".
    																	                                "<input type='radio' name='sigeseg' id='radio3' value='S'"; if($row['sigeseg'] == "S"){ echo "checked";} echo">".
    																	                                "<label for='radio3'>".
    																	                                "</label>".
    																	                            "</div>".
    																	                            "<div class='radio radio-danger radio-inline'>".
    																	                               "<input type='radio' name='sigeseg' id='radio4' value='N'"; if(($row['sigeseg'] == "N") or ($row == FALSE)  or ($row['sigeseg'] == null)){ echo "checked";} echo">".
    																	                               "<label for='radio4'>".
    																	                                "</label>".
    																	                            "</div>".
    																                            "</div>".

    															                                "<label class='col-md-2 control-label'>OAC</label>".
    															                                "<div class='col-md-1'>".
    																	                            "<div class='radio radio-success radio-inline'>".
    																	                                "<input type='radio' name='oac' id='radio3' value='S'"; if($row['oac'] == "S"){ echo "checked";} echo">".
    																	                                "<label for='radio3'>".
    																	                                "</label>".
    																	                            "</div>".
    																	                            "<div class='radio radio-danger radio-inline'>".
    																	                               "<input type='radio' name='oac' id='radio4' value='N'"; if(($row['oac'] == "N") or ($row == FALSE)  or ($row['oac'] == null)){ echo "checked";} echo">".
    																	                               "<label for='radio4'>".
    																	                                "</label>".
    																	                            "</div>".
    																                            "</div>".

    															                                "<label class='col-md-2 control-label'>Calculo de Antiguedad</label>".
    															                                "<div class='col-md-1'>".
    																	                            "<div class='radio radio-success radio-inline'>".
    																	                                "<input type='radio' name='prima_ant' id='radio3' value='S'"; if($row['prima_ant'] == "S"){ echo "checked";} echo">".
    																	                                "<label for='radio3'>".
    																	                                "</label>".
    																	                            "</div>".
    																	                            "<div class='radio radio-danger radio-inline'>".
    																	                               "<input type='radio' name='prima_ant' id='radio4' value='N'"; if(($row['prima_ant'] == "N") or ($row == FALSE) or ($row['prima_ant'] == null)){ echo "checked";} echo">".
    																	                               "<label for='radio4'>".
    																	                                "</label>".
    																	                            "</div>".
    																                            "</div>".

    															                                "<label class='col-md-2 control-label'>Validad Constancias</label>".
    															                                "<div class='col-md-1'>".
    																	                            "<div class='radio radio-success radio-inline'>".
    																	                                "<input type='radio' name='rdp' id='radio3' value='S'"; if($row['recibo'] == "S"){ echo "checked";} echo">".
    																	                                "<label for='radio3'>".
    																	                                "</label>".
    																	                            "</div>".
    																	                            "<div class='radio radio-danger radio-inline'>".
    																	                               "<input type='radio' name='rdp' id='radio4' value='N'"; if(($row['recibo'] == "N") or ($row == FALSE) or ($row['recibo'] == null)){ echo "checked";} echo">".
    																	                               "<label for='radio4'>".
    																	                                "</label>".
    																	                            "</div>".
    																                            "</div>".
    															                             "</div>".
    													                             "</div>".

    																	    "</div>".
    																	  "</div>".
    																	"</div>".
    											                    "</form>".														

    								                             /**
    																OPCIONES PARA SISTEMAS INTERNOS
    								                             **/
    								                             "<div id='sistemasInternos' class='fuelux hidden'>".
    															      "<div class='wizard' data-initialize='wizard' id='pestañasOpcionesRecord'>".
    																	  "<div class='steps-container'>".
    																	    "<ul class='steps'>".
    																	      "<li data-step='1' class='active'>".
    																	      		"<span class='badge'>1</span> Area Asistencia <span class='chevron'></span>".
    																	      "</li>".
    																	      "<li data-step='2'>".
    																	      		"<span class='badge'>2</span> Area Asistencia <span class='chevron'></span>".
    																	      "</li>".
    																	      "<li data-step='3'>".
    																	      		"<span class='badge'>3</span> Area Asistencia <span class='chevron'></span>".
    																	      "</li>".
    																	      "<li data-step='4'>".
    																	      		"<span class='badge'>4</span> Area Asistencia <span class='chevron'></span>".
    																	      "</li>".
    																	    "</ul>".
    																	  "</div>".

    																	  "<div class='actions'>".
    																	    "<button type='button' class='btn btn-primary btn-prev'><span class='glyphicon glyphicon-arrow-left'></span>Regresar</button>".
    																	    "<button type='button' class='btn btn-primary btn-next' data-last='Guardar'>Siguiente<span class='glyphicon glyphicon-arrow-right'></span></button>".
    																	  "</div>".

    																"<form method='POST' id='modificarRecordAsistencia'>".
    							                                    "<input name='cedula' id='cedula' type='hidden' value='".$cedulaFuncionario."'>";
    														if ($rowSistemas != FALSE) {
    							                               echo "<input name='accion' id='accion' type='hidden' value='modificarRecordAsi'>";
    						                                }else{
    							                               echo "<input name='accion' id='accion' type='hidden' value='insertarRecordAsi'>";
    														}
    																 echo "<div class='step-content'>".
    																	    "<div class='step-pane active sample-pane alert' data-step='1'>".
    													                            "<div class='form-group'>".
    													                                "<label class='col-md-2 control-label'>Dic. Biblio e Inf.</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='dicBiblio' id='radio3' value='S'"; if($rowSistemas['dbi'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='dicBiblio' id='radio4' value='N'"; if(($rowSistemas['dbi'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['dbi'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Dir. Gestión Adm. Fin</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='dirGestionAdm' id='radio3' value='S'"; if($rowSistemas['dga'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='dirGestionAdm' id='radio4' value='N'"; if(($rowSistemas['dga'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['dga'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Unidad Planifi</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='unidadPlan' id='radio3' value='S'"; if($rowSistemas['upp'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='unidadPlan' id='radio4' value='N'"; if(($rowSistemas['upp'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['upp'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Unidad Proc. Tec.</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='unidadProcTec' id='radio3' value='S'"; if($rowSistemas['upt'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='unidadProcTec' id='radio4' value='N'"; if(($rowSistemas['upt'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['upt'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".								                             
    													                            "</div>".								                             
    																	    "</div>".


    																	    "<div class='step-pane sample-pane alert' data-step='2'>".
    													                            "<div class='form-group'>".
    													                                "<label class='col-md-2 control-label'>Dir. Servicio Tec. Norm</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='dirServicioTec' id='radio3' value='S'"; if($rowSistemas['dst'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='dirServicioTec' id='radio4' value='N'"; if(($rowSistemas['dst'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['dst'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Unidad Recursos RRHH</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='unidadRecursos' id='radio3' value='S'"; if($rowSistemas['urh'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='unidadRecursos' id='radio4' value='N'"; if(($rowSistemas['urh'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['urh'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Presidencia</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='presidencia' id='radio3' value='S'"; if($rowSistemas['pre'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='presidencia' id='radio4' value='N'"; if(($rowSistemas['pre'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['pre'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Caja de Ahorro</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='cajaAhorro' id='radio3' value='S'"; if($rowSistemas['cah'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='cajaAhorro' id='radio4' value='N'"; if(($rowSistemas['cah'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['cah'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".								                             
    			 																    "</div>".
    																	    "</div>".


    																	    "<div class='step-pane sample-pane alert' data-step='3'>".
    													                            "<div class='form-group'>".
    													                                "<label class='col-md-2 control-label'>Unidad Biblioteca</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='unidadBiblioteca' id='radio3' value='S'"; if($rowSistemas['ube'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='unidadBiblioteca' id='radio4' value='N'"; if(($rowSistemas['ube'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['ube'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Consultoria Juridica</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='consulJuridica' id='radio3' value='S'"; if($rowSistemas['cju'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='consulJuridica' id='radio4' value='N'"; if(($rowSistemas['cju'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['cju'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Unidad Administracion</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='unidadAdmin' id='radio3' value='S'"; if($rowSistemas['uaf'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='unidadAdmin' id='radio4' value='N'"; if(($rowSistemas['uaf'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['uaf'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Ofic Atencion al C</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='oficAtencion' id='radio3' value='S'"; if($rowSistemas['oac'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='oficAtencion' id='radio4' value='N'"; if(($rowSistemas['oac'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['oac'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".								                             
    													                            "</div>".								                             
    																	    "</div>".


    																	    "<div class='step-pane sample-pane alert' data-step='4'>".
    													                            "<div class='form-group'>".
    													                                "<label class='col-md-2 control-label'>Unidad Desarrollo Tec</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='unidadDesTecno' id='radio3' value='S'"; if($rowSistemas['udt'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='unidadDesTecno' id='radio4' value='N'"; if(($rowSistemas['udt'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['udt'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".

    													                                "<label class='col-md-2 control-label'>Unidad Red Biblio</label>".
    													                                "<div class='col-md-1'>".
    															                            "<div class='radio radio-success radio-inline'>".
    															                                "<input type='radio' name='uniRedBiblio' id='radio3' value='S'"; if($rowSistemas['urb'] == "S"){ echo "checked"; } echo">".
    															                                "<label for='radio3'>".
    															                                "</label>".
    															                            "</div>".
    															                            "<div class='radio radio-danger radio-inline'>".
    															                               "<input type='radio' name='uniRedBiblio' id='radio4' value='N'"; if(($rowSistemas['urb'] == "N") or ($rowSistemas == FALSE) or ($rowSistemas['urb'] == null)){ echo "checked";} echo">".
    															                               "<label for='radio4'>".
    															                                "</label>".
    															                            "</div>".
    														                            "</div>".
    													                            "</div>".								                             
    																	    "</div>".
    																	"</div>".
    										                        "</div>".
    															"</form>".
    							                            "</div>".
    															
    								                             /**
    																OPCIONES PARA DOCUMENTOS INTERNOS
    								                             **/
    								                             "<div id='docInternos' class='hidden'>".
    										                            "<form method='POST'>".
    											                            "<input type='hidden' name='cedula' id='cedula' value='".$cedulaFuncionario."'>".
    											                            "<div class='form-group'>".
    											                                "<label class='col-md-3 control-label'>Archivos para ser Habilitados<br>(Darle Vista del Archivo) <i class='fa fa-list-ol fa-lg'></i></label>".
    											                                "<div class='col-md-5'>";
    											                                $inhabilitarBtnArchivos = 0;
    											                                if( (pg_num_rows($recursoArchivosPosee)) != (pg_num_rows($recursoArchivosTodos)) ){
    											                                	$inhabilitarBtnArchivos++;
    																                echo "<select id='archivosTodos' name='archivosTodos' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-success' data-dropup-auto='true'>";
    																				while ($combo2=pg_fetch_array($recursoArchivosTodos)){	
    																					$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$cedulaFuncionario."'"; 
    																					$clas_usua_intra=$classconec->consulta_lista($usua_intra);
    																					$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
    																					if ($res_clas_usua_intra == 0){
    																						echo "<option value='".$combo2['0']."'>".substr($combo2['1'], 0, 78)."</option>'";
    																					} 
    																				}							
    											                                }
    											                                if( (pg_num_rows($recursoArchivosPosee)) == (pg_num_rows($recursoArchivosTodos)) ){
    																	            $inhabilitarBtnArchivos--;
    																                echo "<select id='archivosTodos' name='archivosTodos' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-danger' data-dropup-auto='true' disabled>".
    																				     "<option value='nan'>No posee Archivos para Habilitar</option>'";
    											                                }
    																             echo "</select>".
    												                            "</div>".

    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='habilitarArchivo' class='btn btn-default' "; if($inhabilitarBtnArchivos < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-check-circle lg text-success'></i> Habilitar Seleccionado".
    																				"</button>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='habilitarTodosArchivo' class='btn btn-default' "; if($inhabilitarBtnArchivos < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-bars lg text-primary'></i> Habilitar Todos".
    																				"</button>".
    												                            "</div>".
    											                            "</div>".
    										                            "</form>".

    										                            "<form method='POST'>".
    											                            "<input type='hidden' name='cedula' id='cedula' value='".$cedulaFuncionario."'>".
    											                            "<div class='form-group'>".
    											                                "<label class='col-md-3 control-label'>Archivos a Inhabilitar<br>(Quitarle Vista del Archivo) <i class='fa fa-list fa-lg'></i></label>".
    											                                "<div class='col-md-5'>";
    																			$inhabilitarBtnArchivos = 0;
    											                                if( pg_num_rows($recursoArchivosPosee) > 0 ){
    																				 $inhabilitarBtnArchivos++;
    																	             echo "<select id='archivosQuePosee' name='archivosQuePosee' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-success' data-dropup-auto='true'>";
    																		 		 while ($comad2=pg_fetch_array($recursoArchivosPosee)){
    																					 echo "<option value='".$comad2['0']."'>".substr($comad2['1'], 0, 78)."</option>'";
    																				 } 
    											                                }else{
    																				 $inhabilitarBtnArchivos--;
    																	             echo "<select id='archivosQuePosee' name='archivosQuePosee' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-danger' data-dropup-auto='true' disabled>".
    																				      "<option value='nan'>No posee Archivos para Inhabilitar</option>'";
    											                                }
    																             echo "</select>".
    												                            "</div>".

    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='inhabilitarArchivo' class='btn btn-default' "; if($inhabilitarBtnArchivos < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-times-circle lg text-warning'></i> Inhabilitar Seleccionado".
    																				"</button>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='inhabilitarTodos' class='btn btn-default' "; if($inhabilitarBtnArchivos < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-bars lg text-danger'></i> Inhabilitar Todos".
    																				"</button>".
    												                            "</div>".
    											                            "</div>".
    											                            "<input type='hidden' name='tipoDoc' id='tipoDoc' value='DOCUMENTOS NORMATIVOS'>".
    										                            "</form>".
    								                            "</div>".

    								                             /**
    																OPCIONES PARA FORMATOS INSTITUCIONALES
    								                             **/
    								                             "<div id='formInstitucionales' class='hidden'>".
    										                            "<form method='POST'>".
    											                            "<input type='hidden' name='cedula' id='cedula' value='".$cedulaFuncionario."'>".
    											                            "<div class='form-group'>".
    											                                "<label class='col-md-3 control-label'>Formatos para ser Habilitados<br>(Darle Vista del Archivo) <i class='fa fa-list-ol fa-lg'></i></label>".
    											                                "<div class='col-md-5'>";
    																			$inhabilitarBtnFormatos = 0;
    											                                if( (pg_num_rows($recursoFormatoPosee)) != (pg_num_rows($recursoFormatoTodos)) ){
    																				$inhabilitarBtnFormatos++;
    																                echo "<select id='archivosTodos' name='archivosTodos' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-success' data-dropup-auto='true'>";
    																				while ($combo2=pg_fetch_array($recursoFormatoTodos)){	            
    																					$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$cedulaFuncionario."'"; 
    																					$clas_usua_intra=$classconec->consulta_lista($usua_intra);
    																					$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
    																					if ($res_clas_usua_intra == 0){		 
    																						print '<option value="'.$combo2['0'].'">  '.substr($combo2['1'] , 0, 78).'</option>';
    																					} 
    																				}							
    											                                }
    											                                if( (pg_num_rows($recursoFormatoPosee)) == (pg_num_rows($recursoFormatoTodos)) ){
    																				$inhabilitarBtnFormatos--;
    																                echo "<select id='archivosTodos' name='archivosTodos' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-danger' data-dropup-auto='true' disabled>".
    																				     "<option value=''>No posee Formatos para Habilitar</option>'";
    											                                }
    																             echo "</select>".
    												                            "</div>".

    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='habilitarArchivo' class='btn btn-default' "; if($inhabilitarBtnFormatos < 0){echo "disabled";} echo ">".
    																				  "<i class='fa fa-check-circle lg text-success'></i> Habilitar Seleccionado".
    																				"</button>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='habilitarTodosFormatos' class='btn btn-default' "; if($inhabilitarBtnFormatos < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-bars lg text-primary'></i> Habilitar Todos".
    																				"</button>".
    												                            "</div>".
    											                            "</div>".
    										                            "</form>".

    										                            "<form method='POST'>".
    											                            "<input type='hidden' name='cedula' id='cedula' value='".$cedulaFuncionario."'>".
    											                            "<div class='form-group'>".
    											                                "<label class='col-md-3 control-label'>Formatos a Inhabilitar<br>(Quitarle Vista del Archivo) <i class='fa fa-list fa-lg'></i></label>".
    											                                "<div class='col-md-5'>";
    																			$inhabilitarBtnFormatos = 0;   
    											                                if( pg_num_rows($recursoFormatoPosee) > 0 ){
    																				$inhabilitarBtnFormatos++;
    																	            echo "<select id='archivosQuePosee' name='archivosQuePosee' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-success' data-dropup-auto='true'>";
    																		 		while ($comad2=pg_fetch_array($recursoFormatoPosee)){
    																					echo "<option value='".$comad2['0']."'>".substr($comad2['1'], 0, 78)."</option>'";
    																				} 
    											                                }else{
    																			     $inhabilitarBtnFormatos--;
    																	             echo "<select id='archivosQuePosee' name='archivosQuePosee' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-danger' data-dropup-auto='true' disabled>".
    																				      "<option value=''>No posee Formatos para Inhabilitar</option>'";
    											                                }
    																             echo "</select>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='inhabilitarArchivo' class='btn btn-default' ";if($inhabilitarBtnFormatos < 0) {echo "disabled";} echo ">".
    																				  "<i class='fa fa-times-circle lg text-warning'></i> Inhabilitar Seleccionado".
    																				"</button>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='inhabilitarTodos' class='btn btn-default' "; if($inhabilitarBtnFormatos < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-bars lg text-danger'></i> Inhabilitar Todos".
    																				"</button>".
    												                            "</div>".
    											                            "</div>".
    											                            "<input type='hidden' name='tipoDoc' id='tipoDoc' value='FORMATOS INSTITUCIONALES'>".
    										                            "</form>".
    								                             "</div>".//FINAL DEL formInstitucuionales
    /**
    															OPCIONES PARA ARCHIVOS VARIOS
    **/
    								                             "<div id='archivosVarios' class='hidden'>".
    										                            "<form method='POST'>".
    											                            "<input type='hidden' name='cedula' id='cedula' value='".$cedulaFuncionario."'>".
    											                            "<div class='form-group'>".
    											                                "<label class='col-md-3 control-label'>Archivos Varios para ser Habilitados<br>(Darle Vista del Archivo) <i class='fa fa-list-ol fa-lg'></i></label>".
    											                                "<div class='col-md-5'>";
    																			$inhabilitarBtnArchivosV = 0;
    											                                if( (pg_num_rows($recursoArchivosVPosee)) != (pg_num_rows($recursoArchivosVTodos)) ){
    																				$inhabilitarBtnArchivosV++;
    																                echo "<select id='archivosTodos' name='archivosTodos' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-success' data-dropup-auto='true'>";
    																				while ($combo2=pg_fetch_array($recursoArchivosVTodos)){	            
    																					$usua_intra="SELECT id_archivo FROM archivo_descarga where id_archivo = '".$combo2['0']."' and cedula = '".$cedulaFuncionario."'"; 
    																					$clas_usua_intra=$classconec->consulta_lista($usua_intra);
    																					$res_clas_usua_intra=pg_num_rows($clas_usua_intra);								
    																					if ($res_clas_usua_intra == 0){		 
    																						print '<option value="'.$combo2['0'].'">  '.substr($combo2['1'] , 0, 78).'</option>';
    																					} 
    																				}							
    											                                }
    											                                if( (pg_num_rows($recursoArchivosVPosee)) == (pg_num_rows($recursoArchivosVTodos)) ){
    																				$inhabilitarBtnArchivosV--;
    																                echo "<select id='archivosTodos' name='archivosTodos' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-danger' data-dropup-auto='true' disabled>".
    																				     "<option value=''>No posee Formatos para Habilitar</option>'";
    											                                }
    																             echo "</select>".
    												                            "</div>".

    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='habilitarArchivo' class='btn btn-default' "; if($inhabilitarBtnArchivosV < 0){echo "disabled";} echo ">".
    																				  "<i class='fa fa-check-circle lg text-success'></i> Habilitar Seleccionado".
    																				"</button>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='habilitarTodosArchivosV' class='btn btn-default' "; if($inhabilitarBtnArchivosV < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-bars lg text-primary'></i> Habilitar Todos".
    																				"</button>".
    												                            "</div>".
    											                            "</div>".
    										                            "</form>".

    										                            "<form method='POST'>".
    											                            "<input type='hidden' name='cedula' id='cedula' value='".$cedulaFuncionario."'>".
    											                            "<div class='form-group'>".
    											                                "<label class='col-md-3 control-label'>Archivos Varios a Inhabilitar<br>(Quitarle Vista del Archivo) <i class='fa fa-list fa-lg'></i></label>".
    											                                "<div class='col-md-5'>";
    																			$inhabilitarBtnArchivosV = 0;   
    											                                if( pg_num_rows($recursoArchivosVPosee) > 0 ){
    																				$inhabilitarBtnArchivosV++;
    																	            echo "<select id='archivosQuePosee' name='archivosQuePosee' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-success' data-dropup-auto='true'>";
    																		 		while ($comad2=pg_fetch_array($recursoArchivosVPosee)){
    																					echo "<option value='".$comad2['0']."'>".substr($comad2['1'], 0, 78)."</option>'";
    																				} 
    											                                }else{
    																			     $inhabilitarBtnArchivosV--;
    																	             echo "<select id='archivosQuePosee' name='archivosQuePosee' class='selectpicker' data-live-search='true' data-size='5' data-width='440' data-style='btn-danger' data-dropup-auto='true' disabled>".
    																				      "<option value=''>No posee Formatos para Inhabilitar</option>'";
    											                                }
    																             echo "</select>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='inhabilitarArchivo' class='btn btn-default' ";if($inhabilitarBtnArchivosV < 0) {echo "disabled";} echo ">".
    																				  "<i class='fa fa-times-circle lg text-warning'></i> Inhabilitar Seleccionado".
    																				"</button>".
    												                            "</div>".
    											                                "<div class='col-md-2'>".
    																				"<button type='submit' name='accion' id='accion' value='inhabilitarTodos' class='btn btn-default' "; if($inhabilitarBtnArchivosV < 0){ echo "disabled";}echo ">".
    																				  "<i class='fa fa-bars lg text-danger'></i> Inhabilitar Todos".
    																				"</button>".
    												                            "</div>".
    											                            "</div>".
    											                            "<input type='hidden' name='tipoDoc' id='tipoDoc' value='ARCHIVOS VARIOS'>".
    										                            "</form>".
    								                             "</div>".//FINAL DEL archivosVarios
    								                    "</div>".
    							                    "</div>".
    						                    "</div>";
    											}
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
				}else{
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


<?php
  //footer
  include_once('../footer/footer.php');
?>














