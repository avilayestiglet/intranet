<?php 
    include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){  
        header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Constancia%20de%20Trabajo");
    }
    //si la cedula existe en url, es nivel 1 y la cedula que esta buscando es diferente a la de su usuario
    //es un administrador buscando recibos de pagos
    if(isset($_GET['cedula']) and ($_SESSION['nivel'] == 1) and ($_GET['cedula'] != $_SESSION['cedula']) ){
      $cedula = $_GET['cedula'];
    //Si la variable permiso   existe y la cedula url es igual a la de session
    //es un el mismo usuario consultando su recibo de pago
    }elseif($_GET['cedula'] == $_SESSION['cedula']){  
      $cedula = $_GET['cedula'];
    //Si existe una cedula en url y no existe ni el permiso y la cedula es diferente a la que se busca
    //no tiene permiso para ver eso
    }elseif(($_SESSION['nivel'] == 2) and ($_GET['cedula'] != $_SESSION['cedula']) ){
      header("location:error.php?mensaje="."Esta Intentado Acceder a los datos de otro usuario."."&tipoError="."AccesoRestringido"."&area="."Recibo-De-Pago");
    }
?>

<div class="container-fluid">
  <div class="row">
    <div class="col-md-12">
            <div class="panel panel-default">
                  <div class="panel-body">
          <div class="row">
            <div class="col-md-12">
              <form id="constanciaTrabajoF" name="constanciaTrabajoF" class='form-horizontal' method='GET' target="constanciaTrabajo" action="">
                    <p>&nbsp;                    </p>
                    <p>&nbsp;</p>
                    <p>
                      <input name="cedula" type="hidden" id="cedula" value="<?php echo $cedula; ?>" />
                        </p>
              <div class="col-md-4 bar-progresss">
                    <div class="progress progress-striped active">
                        <div class="bar progress-bar progress-bar-warning" style="width: 0%;"></div>
                    </div>
                </div>
                <div class="col-md-5">
                  <label class='col-md-5 control-label'>Tipo de Constancia</label>
                  <select id="tipoSueldo" name="tipoSueldo" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="auto">
                    <option value=''>Seleccione</option>
                    <option value='SB'>Sueldo Basico</option>
                    <option value='SI'>Sueldo Integral</option>
                  </select>
                </div>

                <?php $codigo = (date("Ymd")).(date("His"));
                echo "<input type='hidden' value='".$codigo."' name='codigo' id='codigo'>";?>

                <div class="col-md-3">
                  <button id="boton-busqueda" name="boton-fecha" value="BuscarRecibo" type="submit" class="btn btn-other">Buscar</button>
                </div>
              </form>
            </div>
          </div>
          <br>
          <div class="row">
            <div class="col-md-12">
              <iframe src="" name="constanciaTrabajo" id="constanciaTrabajo" width="100%" height="660px" align="justify" scrolling=yes class="error_list"></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<?php
  include_once('../footer/footer.php');
?>






