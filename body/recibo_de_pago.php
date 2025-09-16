<?php 
	//header
	include_once('../header/header.php');
	if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
	}
	//si la cedula existe en url, es nivel 1 y la cedula que esta buscando es diferente a la de su usuario
	//es un administrador buscando recibos de pagos
	if(isset($_GET['cedula']) and ($_SESSION['nivel'] == 1) and ($_GET['cedula'] != $_SESSION['cedula']) ){

		$cedula = $_GET['cedula'];

	//Si la variable permiso no existe y la cedula url es igual a la de session
	//es un el mismo usuario consultando su recibo de pago
	}elseif($_GET['cedula'] == $_SESSION['cedula']){

		$cedula = $_GET['cedula'];

	//Si existe una cedula en url y no existe ni el permiso y la cedula es diferente a la que se busca
	//no tiene permiso para ver eso
	}elseif(($_SESSION['nivel'] == 2) and ($_GET['cedula'] != $_SESSION['cedula']) ){

		header("location:error.php?mensaje="."Esta Intentado Acceder a los datos de otro usuario."."&tipoError="."AccesoRestringido"."&area="."Recibo-De-Pago");

	}
	include_once('../config/conexionMySql.php');

	$conecionMySql = New Conectar();
	$cadenaSql="select distinct fecnom from recibo_pago ORDER BY fecnom DESC;"; 
	$fecha=$conecionMySql->select($cadenaSql);
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <div class="panel panel-default">
                  <div class="panel-body">
					<div class="row">
							<form class='form-horizontal' method='GET' target="reciboPago" action="../lib/MPDF57/examples/recibo_pago.php">
						        <p>&nbsp;					          </p>
						        <p>&nbsp;</p>
						        <p>
						          <input name="cedula" type="hidden" id="cedula" value="<?php echo $cedula; ?>" />
						          <input name="otroFormato" type="hidden" id="otroFormato" value="si" />
					                </p>
				          <div class="col-md-4 bar-progresss">
								    <div class="progress progress-striped active">
								        <div class="bar progress-bar progress-bar-warning" style="width: 0%;"></div>
								    </div>
								</div>
								<div class="col-md-4">
							    <label class='control-label'>Recibo de Pago</label>
									<select id="bus" name="bus" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="auto">
										<?php 
											while($fechasParaConsulta=mysql_fetch_array($fecha) ){
												echo "<option value='".$fechasParaConsulta['fecnom']."'>".$fechasParaConsulta['fecnom']."</option>";
											}
										?>
									</select>
								</div>
								<?php $codigo = (date("Ymd")).(date("His"));
								echo "<input type='hidden' value='".$codigo."' name='codigo' id='codigo'>";?>

								<div class="col-md-4">
									<button id="boton-fecha" name="boton-fecha" value="BuscarRecibo" type="submit" class="btn btn-other">Buscar</button>
								</div>
							</form>
					</div>
					<br>
					<div class="row">
						<div class="col-md-12">
							<iframe src="" name="reciboPago" id="reciboPago" width="100%" height="590px" align="justify" scrolling=yes class="error_list"></iframe>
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

