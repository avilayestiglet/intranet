<?php
    session_start();
    include_once("../config/conexionMySql.php");
    $conexionMySql= new Conectar();

    // Procesa formularios antes de cualquier salida
    if( (isset($_POST['id_image_gallery'])) and (isset($_POST['status_image_gallery'])) ){
        if($_POST['status_image_gallery'] == "1"){
            $status = "0";
        }

        if($_POST['status_image_gallery'] == "0"){
            $status = "1";
        }

        $cadenaSQL = "UPDATE actividad_diaria SET activo ='".$status."' WHERE id = '".$_POST['id_image_gallery']."'";
        if ($conexionMySql->modificar($cadenaSQL) == true){
            $mensaje = "EL ESTATUS DE LA IMAGEN SE CAMBIO";
            $uploadOk = 1;
        }else{
            $mensaje = "EL ESTATUS DE LA IMAGEN PRESENTO PROBLEMAS";
            $uploadOk = 0;
        }
    }

    if(isset($_POST['boton'])){
        if($_POST['boton'] == "guardar"){
            // Convierte la fecha al formato MySQL
            $fecha_original = $_POST['fecha_actividad']; // Ejemplo: 11/07/2025
            $fecha_mysql = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $fecha_original)));

            $rand = rand(0,9999999999);
            $target_dir = "../imagenes/images_actividad_diaria/";
            $target_file = $target_dir . $rand . basename($_FILES["archivo"]["name"]);
            $uploadOk = 1;
            $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);

            if (file_exists($target_file)) {
                $mensaje = "EL ARCHIVO YA EXISTE";
                $uploadOk = 0;
            }

            if ($_FILES["archivo"]["size"] > 2000000) {
                $mensaje = "LA IMAGEN ES MUY GRANDE";
                $uploadOk = 0;
            }

            // Check if image file is a actual image or fake image
            if(isset($_POST["submit"])) {
                $check = getimagesize($_FILES["archivo"]["tmp_name"]);
                if($check == false) {
                    $mensaje = "EL ARCHIVO NO ES UNA IMAGEN";
                    $uploadOk = 0;
                }
            }
            
            // Check if $uploadOk is set to 0 by an error
            if ($uploadOk == 1) {
                if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $target_file)) {
                    $mensaje = "La imagen fue cargado con exito";

                    $cadenaSQL="INSERT INTO actividad_diaria".
                                    "(titulo,descripcion,url_image,fecha,activo)".
                                    "values".
                                    "('".$_POST['titulo']."', ".
                                     "'".$_POST['descripcion']."', ".
                                     "'".$rand . basename($_FILES["archivo"]["name"])."', ".
                                     "'".$fecha_mysql."', ".
                                     "'".$_POST['activo']."');";
                    $resultado = $conexionMySql->agregar($cadenaSQL);
                    if (!$resultado) {
                        $mensaje = "Error al guardar en la base de datos: " . $conexionMySql->error;
                        $uploadOk = 0;
                    } else {
                        $_SESSION['mensaje_galeria'] = "La imagen fue cargada con exito";
                        $_SESSION['uploadOk_galeria'] = 1;
                        header("Location: galeria.php");
                        exit();
                    }
                } else {
                    $mensaje = "Hubo un error al mover la imagen";
                    $uploadOk = 0;
                }
            }
        }
    }

    // Lógica para borrar imagen
    if (isset($_POST['id_image_gallery_delete'])) {
        $id = $_POST['id_image_gallery_delete'];
        $sql = "SELECT url_image FROM actividad_diaria WHERE id = '$id'";
        $result = $conexionMySql->select($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $file_path = "../imagenes/images_actividad_diaria/" . $row['url_image'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        $deleteSQL = "DELETE FROM actividad_diaria WHERE id = '$id'";
        if ($conexionMySql->modificar($deleteSQL)) {
            $mensaje = "La imagen fue borrada correctamente";
            $uploadOk = 1;
        } else {
            $mensaje = "Hubo un problema al borrar la imagen";
            $uploadOk = 0;
        }
    }
?>
<?php
    //header
    include_once('../header/header.php');
    if(empty($_SESSION['usuario'])){ 	
        header("location:error.php?mensaje="."Usted No posee permisos para entrar a esta pag."."&tipoError="."UsuarioSinPermiso"."&area="."Funcionarios");
    }
?>

<?php 
    include_once("../lib/validacionEntrada.php"); 
    include_once("../config/conexionMySql.php"); 

    $conexionMySql= new Conectar();

    $resource = $conexionMySql->select("SELECT * FROM actividad_diaria");	
?>

<!-- Mejora visual para galeria.php -->
<style>
    .panel-default {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        border: 1px solid #e3e3e3;
        margin-bottom: 30px;
    }
    .panel-body {
        background: #fafafa;
        padding: 30px;
    }
    .form-group label {
        font-weight: 600;
        color: #333;
    }
    .form-control, textarea.form-control {
        border-radius: 6px;
        border: 1px solid #ccc;
        box-shadow: none;
    }
    .btn-other {
        background: #ffb400;
        color: #fff;
        border-radius: 6px;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        transition: background 0.2s;
    }
    .btn-other:hover {
        background: #ffa000;
    }
    #tabla_galeria th, #tabla_galeria td {
        text-align: center;
        vertical-align: middle;
    }
    #tabla_galeria img.galeria {
        max-width: 120px;
        max-height: 80px;
        border-radius: 6px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.10);
    }
    .alert-success, .alert-danger {
        border-radius: 6px;
        font-size: 15px;
        padding: 8px 12px;
    }
    .activated-image {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .activated-image:hover {
        transform: scale(1.2);
        color: #ff5722 !important;
    }
    .jumbotron {
        padding: 18px 24px;
        border-radius: 8px;
        margin-top: 18px;
        font-size: 18px;
    }
    /* Botón activado */
    .btn-activated {
        background: #4caf50 !important;
        color: #fff !important;
        border: none;
    }
    .btn-deactivated {
        background: #ffb400 !important;
        color: #fff !important;
        border: none;
    }

    #tabla_galeria th {
    background: linear-gradient(90deg, #2d3c61ff 60%, #ffffff 100%);
    color: #fff;
    font-weight: 700;
    padding: 18px 10px;
    font-size: 1.15rem;
    border-bottom: 2px solid #e3e3e3;
    letter-spacing: 0.5px;
    text-shadow: 0 2px 8px rgba(30,40,90,0.08);
    }
    .delete-image {
        color: #ffb400 !important; /* amarillo */
        cursor: pointer;
        transition: transform 0.2s, color 0.2s;
    }
    .delete-image:hover {
        transform: scale(1.15);
        color: #ffa000 !important; /* amarillo más oscuro al pasar el mouse */
    }
    .titulo-galeria {
        text-align: center;
        color: #1a2746;
        font-size: 2rem;
        font-weight: 700;
        margin: 24px 0 18px 0;
        font-style: italic;
        letter-spacing: 1px;
    }

    input[type="file"] {
        background: #4caf50;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }
    input[type="file"]:hover {
        background: #388e3c;
    }

    .main-galeria {
        margin-top: 60px; /* Ajusta el valor según lo que necesites */
    }

    .form-content-box {
        padding: 20px;
    }
    .upload-row {
        margin: 0;
        padding: 0;
        display: flex;
        width: 100%;
        height: 56px;
    }

    .upload-btn-left, .upload-btn-right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 56px;
        padding: 0;
    }

    .upload-btn-left {
        margin-right: 8px;
    }

    .upload-btn-right {
        margin-left: 8px;
    }

    /* Redondeo solo en las esquinas externas */
    .btn-adjuntar {
        border-radius: 12px 0 0 0;
    }

    .btn-subir {
        border-radius: 0 12px 0 0;
    }

    /* Elimina margen inferior para pegar la franja azul */
    .btn-adjuntar, .btn-subir {
        margin-bottom: 0;
        width: 100%;
        height: 56px;
        color: #fff;
        font-size: 2rem;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: linear-gradient(90deg, #444 0%, #888 100%);
        transition: filter 0.2s, box-shadow 0.2s;
        box-shadow: 0 2px 8px rgba(44,62,80,0.10);
    }

    .btn-adjuntar:hover, .btn-subir:hover {
        filter: brightness(1.2);
        box-shadow: 0 4px 16px rgba(44,62,80,0.18);
    }

    /* Franja azul pegada a los botones */
    .mensaje-box {
        background: #1a2746;
        color: #fff;
        padding: 18px 24px;
        font-size: 2.5rem;
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0 0 12px 12px;
        margin-top: 1.1rem; /* Separación de 1.1rem */
    }
    .mensaje-text {
        width: 100%;
        text-align: left;
        font-size: 1.1rem;
        font-weight: 400;
        background: transparent;
        color: #fff;
        margin: 0;
        padding: 0;
    }
    .linea-degradada {
        height: 16px; /* Antes: 4px */
        background: linear-gradient(90deg, #ffd600 0%, #1746a0 50%, #da7f7fff 80%, #ff3d3d 100%);
        margin: -30px -30px 20px -30px;
        border-radius: 0 0 8px 8px;
    }
</style>

    <div class="container-fluid main-galeria">
        <div class="row">
            <div class="col-md-2">
            </div>

            <div class="col-md-8">
               	<div class="panel panel-default">
                       <div class="panel-body" style="background:#f7f8fa;">
        <div class="linea-degradada"></div>
        <h4 class="titulo-galeria"><em>Galeria de Imagenes de actividades diarias</em></h4>
                            <form class="form-horizontal" role="form" method="POST" enctype="multipart/form-data">
                                <div class="form-content-box">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Titulo de la actividad</label>
                                        <div class="col-md-8">
                                            <input type="text" maxlength="49" class="form-control" id="titulo" name="titulo">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Descripcion</label>
                                        <div class="col-md-8">
                                            <textarea class="form-control" rows="2" id="descripcion" name="descripcion" maxlength="89"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Fecha de la Actividad</label>
                                        <div class="col-md-3">
                                            <input type="text" class="form-control" id="fecha_actividad" name="fecha_actividad">
                                        </div>
                                        <label class='col-md-3 control-label'>Se muestra en la galeria actual?</label>
                                        <div class='col-md-1'>
                                            <div class='radio radio-success radio-inline'>
                                                <input type='radio' name='activo' value='1' checked="true">
                                                <label for='radio3'></label>
                                            </div>
                                        </div>
                                        <div class='col-md-1'>
                                            <div class='radio radio-danger radio-inline'>
                                                <input type='radio' name='activo' value='0'>
                                                <label for='radio4'></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row upload-row">
                                    <div class="col-xs-6 upload-btn-left">
                                        <label for="archivo" class="btn-adjuntar">
                                            Adjuntar imagen
                                            <input type="file" id="archivo" name="archivo" style="display:none;">
                                        </label>
                                    </div>
                                    <div class="col-xs-6 upload-btn-right">
                                        <button type="submit" class="btn-subir" id="boton" name="boton" value="guardar">
                                            <i class="fa fa-upload fa-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mensaje-box">
                                    <!-- Solo decoración, no mostrar texto aquí -->
                                </div>
                            </form>
                            <form id="change_form_status" method="POST">
                                <input type="hidden" id="id_image_gallery" name="id_image_gallery" value="">
                                <input type="hidden" id="status_image_gallery" name="status_image_gallery" value="">
                            </form>
                            <form id="delete_form_gallery" method="POST">
                                <input type="hidden" id="id_image_gallery_delete" name="id_image_gallery_delete" value="">
                            </form>

                            <?php 
                                if(!empty($mensaje)){
                                    echo "<div class='col-md-12'>".
                                             "<div class='jumbotron "; if($uploadOk == 0){ echo "alert-danger";}else{echo "alert-success";} echo "'>".
                                                 "<h3>".
                                                 $mensaje.
                                                 "</h3>".
                                             "</div>".
                                         "</div>";
                                }
                            ?>

                    </div>
                <div>
                    
                </div>

                </div><!--Cierre del panel-->
            </div>

            <div class="col-md-2">
            </div>
        </div>

<?php
        if($resource && $resource->num_rows !== 0){
?>
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <div class="form-group">
                           <!-- Donde va el título -->
                             <div class="titulo-galeria">Listado de imagenes en la galeria</div>
                            <?php 
                        echo "<table id='tabla_galeria' class='table table-bordered'>".
                                 "<thead>".
                                     "<tr>".
                                         "<th>Titulo</th>".
                                         "<th>Descripcion</th>".
                                         "<th>Fecha Actividad</th>".
                                         "<th>Activar/Desactivar</th>".
                                         "<th>Activo/Inactivo</th>".
                                         "<th><i class='fa fa-image fa-lg'></i></th>".
                                     "</tr>".
                                 "</thead>".
                                 "<tbody>";
                                    while($row = $resource->fetch_assoc()){
                                        echo "<tr>".
                                             "<td>".$row["titulo"]."</td>".
                                             "<td>".$row["descripcion"]."</td>".
                                             "<td>".$row["fecha"]."</td>".
                                             "<td>
                                                <i class='fa fa-times-circle text-danger fa-3x activated-image' value='".$row['id']."' attr-status='".$row["activo"]."' title='Activar/Desactivar'></i>
                                                <i class='fa fa-trash text-danger fa-3x delete-image' value='".$row['id']."' style='margin-left:10px;cursor:pointer;' title='Borrar'></i>
                                             </td>";
                                                if($row["activo"] == 1){
                                                    echo "<td class='alert alert-success'><i class='fa fa-check fa-3x text-success'></i> Activo</td>";
                                                }else{
                                                    echo "<td class='alert alert-danger'><i class='fa fa-close fa-3x text-danger'></i> Inactivo</td>";        
                                                }
                                            echo "<td> <img src='../imagenes/images_actividad_diaria/".$row["url_image"]."' class='galeria'></td>".
                                               "</tr>";
                                    }
                            echo "</tbody>".
                              "</table>";
?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
        }
?>
    </div>
<?php
  //footer
?>

<script>
// Activar/Desactivar
document.querySelectorAll('.activated-image').forEach(function(el){
    el.onclick = function(){
        document.getElementById('id_image_gallery').value = el.getAttribute('value');
        document.getElementById('status_image_gallery').value = el.getAttribute('attr-status');
        document.getElementById('change_form_status').submit();
    }
});
// Borrar imagen
document.querySelectorAll('.delete-image').forEach(function(el){
    el.onclick = function(){
        if(confirm('¿Seguro que desea borrar esta imagen?')){
            document.getElementById('id_image_gallery_delete').value = el.getAttribute('value');
            document.getElementById('delete_form_gallery').submit();
        }
    }
});
// Mostrar mensaje cuando se adjunta imagen
document.getElementById('archivo').addEventListener('change', function() {
    var mensajeBox = document.querySelector('.mensaje-box');
    if (this.files.length > 0) {
        mensajeBox.innerHTML = "<span class='mensaje-text'>Imagen seleccionada: " + this.files[0].name + "</span>";
    } else {
        mensajeBox.innerHTML = "";
    }
});
</script>