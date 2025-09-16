<?php 
  set_time_limit(0);
  //header
  include_once('../header/header.php');
  if(empty($_SESSION['usuario'])){  
    header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Datos_Personales");
  }

  require("../config/conexionMySql.php");
  $in= new Conectar();

  $cadenaSql  ="select * from personal_iabim order by cedemp asc"; 
  $resultado_1=$in->select($cadenaSql);

  $cadenaSql  ="select * from personal_iabim order by cedemp asc"; 
  $resultado_2=$in->select($cadenaSql);

  $cadenaSql  ="select nomcar from personal_iabim group by nomcar";
  $resultado_3=$in->select($cadenaSql);

  $cadenaSql  ="select desniv from personal_iabim group by desniv";
  $resultado_4=$in->select($cadenaSql);
?>

<div class="container-fluid">
  <div class="panel panel-default">
    <div class="row">
        <div class="col-md-12">
          <h3 class="text-center">
            <strong>Seleccione el tipo de busqueda</strong>
          </h3>
          <br>
        </div>
    </div>
      <div class="row">
        <div class="col-md-12">
          <form class='form-horizontal' method='GET' target="incrementoSalarial" action="../lib/MPDF57/examples/constanciaincremento.php">

            <div class="form-group">
              <label class='col-md-2 control-label'>Desde la Cédula</label>
              <div class='col-md-3'>
                <fieldset name="cedulaBuscar">
                  <select id="cedulaDesde" name="cedulaDesde" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="278" data-style="btn-success">
                    <option value="Seleccione">Seleccione</option>
                      <?php               
                        while ($option=mysql_fetch_array($resultado_1))
                        {
                          print '<option value="'.$option['cedemp'].'">'.$option['cedemp'].','.$option['nomemp'].' </option>';
                        }             
                      ?>
                  </select>
                </fieldset>
              </div>
              <label class='col-md-2 control-label'>Hasta la Cédula</label>
              <div class="col-md-3">
                <fieldset name="cedulaBuscar">
                  <select id="cedulaHasta" name="cedulaHasta" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="278" data-style="btn-success">
                    <option value="Seleccione">Seleccione</option>
                      <?php               
                        while ($option=mysql_fetch_array($resultado_2))
                        {
                          print '<option value="'.$option['cedemp'].'">'.$option['cedemp'].','.$option['nomemp'].' </option>';
                        }             
                      ?>
                  </select>           
                </fieldset>
              </div>
              <div class="col-md-1">
                <button id="boton" name="boton" value="Buscar" type="submit" class="btn btn-other">Buscar</button>
              </div>
            </div>

            <div class="form-group">
              <label class='col-md-2 control-label'>Cargo</label>
              <div class='col-md-3'>
                <fieldset id="cargoBuscar">
                  <select id="cargo" name="cargo" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="278" data-style="btn-danger">
                    <option value="Seleccione">Seleccione</option>
                    <?php
                      while ($option=mysql_fetch_array($resultado_3))
                      {     
                        print '<option value="'.$option['0'].'">'.$option['0'].' </option>';                    
                      }             
                    ?>
                  </select>           
                </fieldset>
              </div>
              <label class='col-md-2 control-label'>Nivel Organizacional</label>
              <div class="col-md-3">
                <fieldset id="organBuscar">
                  <select id="nivelOrg" name="nivelOrg" class="selectpicker" data-live-search="true" data-size="8" data-dropup-auto="false" data-width="278" data-style="btn-danger">
                    <option value="Seleccione">Seleccione</option>
                    <?php
                      while ($option=mysql_fetch_array($resultado_4))
                      {     
                        print '<option value="'.$option['0'].'">'.$option['0'].' </option>';                    
                      }             
                    ?>        
                  </select>           
                </fieldset>
              </div>
            </div>

            <div class="form-group">
              <label class='col-md-2 control-label'>Fecha de Ingreso al Cargo</label>
              <div class='col-md-3'>
                <div class="input-group">
                  <input type="text" class="form-control" id="fechaInc" name="fechaInc">
                  <div class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></div>
                </div>
              </div>
              <div class="col-md-1">
              </div>
              <div class="col-md-6">
                <label class="radio-inline">
                  <input type="radio" name="opcionBusqueda" id="opcion1" value="cedula" checked>Buscar por Cedula
                </label>
                <label class="radio-inline">
                  <input type="radio" name="opcionBusqueda" id="opcion2" value="cargo">Buscar por Cargo.
                </label>
                <label class="radio-inline">
                  <input type="radio" name="opcionBusqueda" id="opcion3" value="organ">Buscar por Organ.
                </label>                
              </div>

          </div>
          </form>
            <div class="col-md-12">
              <iframe name="incrementoSalarial" id="incrementoSalarial" width="100%" height="487px" align="justify" scrolling=yes class="error_list"></iframe>
            </div>
        </div>
      </div>    
    </div>
  </div>
</div>


<?php 
  //Modal Modificar Acceso al sistema de los usuarios
//  include_once('modalModificar.php'); 
?>

<?php
  //footer
  include_once('../footer/footer.php');
?>





