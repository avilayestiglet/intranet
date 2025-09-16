<?php 
	//header
	include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){ 	
		header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Directorios");
	}
?>

<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <div class="panel panel-default">
	            <div class="panel-body">
					<div class="row">
						<div class="col-md-12">
	                        <iframe src="../pdf/Directorio2014.pdf" width="100%" height="730px" frameborder="0" scrolling=AUTO marginwidth=1 marginheight=1 align=left>Tu navegador no soporta frames!!</iframe>                                  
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
