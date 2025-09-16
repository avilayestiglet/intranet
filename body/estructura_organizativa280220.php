<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Estructura%20Organizativa");
	}
?>

<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <div class="panel panel-default">
	            <div class="panel-body">
					<div class="row">
						<div class="col-md-12">
							<h2 class="text-center">Instituto Autónomo de Bibliotecas e Información de Miranda<br>Estructura Organizativa</h2>
		                    <img src="../imagenes/organigrama.jpg" class="img-responsive" alt="Responsive image">
<!--		                    <img src="../imagenes/organigrama_visual.jpg" class="img-responsive" alt="Responsive image">-->
						</div>
					</div>
				</div>
			</div>
		    <br><br>
		    <br>
		</div>
	</div>
</div>

<?php
  //footer
  include_once('../footer/footer.php');
?>
