<?php
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Datos_Personales");
	}
	if($_GET['cedula'] != $_SESSION['cedula']){
		header("location:error.php?mensaje="."Esta Intentado Acceder a los datos de otro usuario."."&tipoError="."AccesoRestringido"."&area="."Recibo-De-Pago");
	}
?>
<?php 
//session_start(); // Asegúrate de iniciar la sesión si usas $_SESSION['cedula']
require("../config/conexionMySql.php");

$MySql = new Conectar();
$cadenaSql = "SELECT * FROM nphojint WHERE cedula='" . $_SESSION['cedula'] . "'";
$recurso = $MySql->select($cadenaSql);

$datos = mysqli_fetch_array($recurso, MYSQLI_ASSOC); // Usamos MySQLi

$j = 0;
$formatoNuevo = [];

for ($i = 0; $i <= 12; $i++) { 
    if (empty($datos[$i]) || $datos[$i] == "null") {
        $datos[$i] = "No fue suministrado/No posee";
    }

    if ($i == 5 || $i == 12) {
        $date = explode('-', $datos[$i]);
        if (count($date) == 3) {
            $formatoNuevo[$j] = $date[2] . "-" . $date[1] . "-" . $date[0];
        } else {
            $formatoNuevo[$j] = "Fecha inválida";
        }
        $j++;
    }
}
?>


<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-body">
			<div class="col-md-2 column">
				<div class="panel panel-sp">
					<div class="panel-body">
						<?php if (file_exists("../imagenes/fotos/".$_SESSION['cedula'].".jpg") ) { ?>
							<img src='../imagenes/fotos/<?php echo $_SESSION['cedula'];?>.jpg' width='150' height='150' class='img-circle'/>
						<?php }else{ ?>
							<img src='../imagenes/fotos/general.jpg' width='150' height='150' class='img-circle'/>
						<?php } ?>
					</div>
				</div>
			</div>
			<div class="col-md-10 column">
				<div class="panel panel-sp">
					<div class="panel-heading"><i class="fa fa-street-view fa-lg faa-pulse animated"></i> Datos Personales</div>
					<div class="panel-body">

						<form class="form-horizontal" role="form">
								<!--col-md-3 para dar celdas de izquierda a derecha-->
								<!--col-md-offset-6 para dar celdas de derecha a isquierda-->
							<fieldset disabled>
								<div class="form-group">
									<label class="col-md-3 control-label">Nombre y Apellido</label>
									<div class="col-md-8">
										<input type="text" class="form-control" id="nombres" <?php echo "value='".$datos[1]."'";?>>
									</div>
								</div>

								<div class="form-group">
									<label class="col-md-3 control-label">Cedula</label>
									<div class="col-md-3">
										<input type="text" class="form-control" id="cedula" <?php echo "value='".$datos[0]."'";?>>
									</div>

									<label class="col-md-2 control-label">Sexo</label>
									<div class="col-md-3">
										<input type="text" class="form-control" id="telefono_local" <?php if($datos[4] == "M") echo "value='Masculino'"; else echo "value='Femenino'";?>>
									</div>
								</div>

								<div class="form-group">
									<label class="col-md-3 control-label">Telefono Movil</label>
									<div class="col-md-3">
										<input type="text" class="form-control" id="telefono_movil" value='<?php if($datos[9] != NULL) echo $datos[9]; else echo "No fue suministrado/No posee"; ?>'>
									</div>

									<label class="col-md-2 control-label">Telefono Local</label>
									<div class="col-md-3">
										<input type="text" class="form-control" id="telefono_local" value='<?php if($datos[8] != NULL) echo $datos[8]; else echo "No fue suministrado/No posee"; ?>'>
									</div>
								</div>

								<div class="form-group">
									<label class="col-md-3 control-label">Direccion</label>
									<div class="col-md-8">
										<textarea class="form-control" rows="2" id="direccion"><?php if($datos[7] != NULL) echo $datos[7]; else echo "No fue suministrado/No posee"; ?></textarea>
									</div>
								</div>


								<div class="form-group">
									<label class="col-md-3 control-label">Fecha de Nacimiento</label>
									<div class="col-md-3">
									  <input type="text" class="form-control" id="fecha_nac2" value="<?php if( ($formatoNuevo[0] != NULL ) or (!empty($formatoNuevo[0])) ) echo $formatoNuevo[0]; else echo "No fue suministrado/No posee"; ?>" />
									</div>

						      <label class="col-md-2 control-label">Fecha de Ingreso</label>
					  <div class="col-md-3">
									   <input type="text" class="form-control" id="fecha_ing" value="<?php if( ($formatoNuevo[1] != NULL) or (!empty($formatoNuevo[1])) ) echo $formatoNuevo[1]; else echo "No fue suministrado/No posee"; ?>" />
									</div>
								</div>

								<div class="form-group">
									<label class="col-md-3 control-label">Ciudad De Nacimiento</label>
									<div class="col-md-3">
										<input type="text" class="form-control" id="fecha_nac" value="<?php if($datos[6] != NULL) echo $datos[6]; else echo "No fue suministrado/No posee"; ?>">
									</div>

									<label class="col-md-2 control-label">Estado Civ.</label>
									<div class="col-md-3">
									  <input type="text" class="form-control" id="fecha_ing2" value="<?php if($datos[2] != NULL){ if($datos[2] == "S"){echo "Soltero";} }else{ echo "No fue suministrado/No posee"; } ?>" />
									</div>
							</div>
							</fieldset>
						</form>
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
