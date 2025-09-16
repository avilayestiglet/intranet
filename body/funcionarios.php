<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){    
        header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
    }
	include_once('../config/conexionMySql.php');
	include_once("../lib/validacionEntrada.php"); 
?>
 
<style>
@import url("./funcionario.css");
</style>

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

