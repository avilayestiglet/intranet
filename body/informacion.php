<?php
// No pongas session_start() aquí si ya está en header.php
include_once("../config/conexionMySql.php");
$conexionMySql = new Conectar();
  include_once('../header/header.php'); 

$mensaje = "";
$uploadOk = 1;

// Consulta cuántas noticias hay actualmente
$totalNoticias = 0;
$resTotal = $conexionMySql->select("SELECT COUNT(*) as total FROM noticias");
if ($resTotal && $rowTotal = $resTotal->fetch_assoc()) {
    $totalNoticias = intval($rowTotal['total']);
}

// Procesar activar/desactivar/eliminar
if (isset($_POST['boton']) && in_array($_POST['boton'], ['activar', 'desactivar', 'eliminar'])) {
    $id = intval($_POST['id_noticia']);
    if ($_POST['boton'] == 'eliminar') {
        $res = $conexionMySql->select("SELECT url_imagen FROM noticias WHERE id = $id");
        if ($res && $row = $res->fetch_assoc()) {
            $img = "../imagenes/noticias/" . $row['url_imagen'];
            if (file_exists($img)) unlink($img);
        }
        $conexionMySql->conexiondb()->query("DELETE FROM noticias WHERE id = $id");
        $mensaje = "Noticia eliminada.";
    } else {
        $nuevo_estado = $_POST['boton'] == 'activar' ? 1 : 0;
        $conexionMySql->conexiondb()->query("UPDATE noticias SET activo = $nuevo_estado WHERE id = $id");
        $mensaje = "Noticia actualizada.";
    }
}

// Procesar formulario de agregar noticia SOLO si hay menos de 4
if (isset($_POST['boton']) && $_POST['boton'] == "guardar" && $totalNoticias < 4) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $activo = isset($_POST['activo']) ? intval($_POST['activo']) : 1;

    $target_dir = "../imagenes/noticias/";
    $nombre_archivo = basename($_FILES["archivo"]["name"]);
    $rand = rand(0,9999999999);
    $extension = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
    $nombre_base = pathinfo($nombre_archivo, PATHINFO_FILENAME);
    $nombre_final = $rand . $nombre_base . '.' . $extension;
    $target_file = $target_dir . $nombre_final;
    $imageFileType = strtolower($extension);

    if (empty($titulo) || empty($descripcion) || empty($nombre_archivo)) {
        $mensaje = "Todos los campos son obligatorios.";
        $uploadOk = 0;
    } elseif ($_FILES["archivo"]["size"] > 2000000) {
        $mensaje = "La imagen es muy grande (máx 2MB).";
        $uploadOk = 0;
    } elseif (!in_array($imageFileType, ['jpg','jpeg','png','gif'])) {
        $mensaje = "Solo se permiten imágenes JPG, JPEG, PNG o GIF.";
        $uploadOk = 0;
    } else {
        $check = getimagesize($_FILES["archivo"]["tmp_name"]);
        if($check === false) {
            $mensaje = "El archivo no es una imagen válida.";
            $uploadOk = 0;
        }
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO noticias (titulo, descripcion, url_imagen, activo) VALUES (?, ?, ?, ?)";
            $stmt = $conexionMySql->conexiondb()->prepare($sql);
            $stmt->bind_param("sssi", $titulo, $descripcion, $nombre_final, $activo);
            if ($stmt->execute()) {
                $mensaje = "Noticia agregada exitosamente.";
            } else {
                $mensaje = "Error al guardar la noticia.";
            }
            $stmt->close();
        } else {
            $mensaje = "Error al subir la imagen.";
        }
    }
} elseif (isset($_POST['boton']) && $_POST['boton'] == "guardar" && $totalNoticias >= 4) {
    $mensaje = "Solo puedes agregar hasta 4 noticias. Elimina una para agregar otra.";
}

$noticias = $conexionMySql->select("SELECT * FROM noticias ORDER BY fecha DESC");
?>

<style>
/* Tarjetas estilo galeria */
.contenedor-noticias {
    display: flex;
    gap: 32px;
    justify-content: center;
    flex-wrap: wrap;
    margin: 40px auto 60px auto;
    max-width: 1400px;
}
.tarjeta {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 12px;
    width: 320px;
    box-shadow: 0 2px 12px rgba(44,62,80,0.13);
    display: flex;
    flex-direction: column;
    margin-bottom: 24px;
    overflow: hidden;
    position: relative;
    transition: box-shadow 0.2s;
}
.tarjeta:hover {
    box-shadow: 0 8px 32px rgba(44,62,80,0.18);
}
.tarjeta img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    display: block;
}
.tarjeta .contenido {
    padding: 18px 16px 16px 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}
.tarjeta h3 {
    font-size: 1.3rem;
    margin: 0 0 10px 0;
    font-weight: bold;
    color: #1a2747;
}
.tarjeta p {
    font-size: 15px;
    color: #333;
    margin: 0 0 12px 0;
    line-height: 1.5;
    word-break: break-word;
    overflow-wrap: anywhere;
}
.tarjeta .acciones {
    display: flex;
    gap: 8px;
    margin-top: auto;
}
.tarjeta .btn {
    background: #ffb400;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 7px 16px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    margin: 0;
}
.tarjeta .btn:hover {
    background: #ffa000;
}
.tarjeta .btn-eliminar {
    background: #e74c3c;
}
.tarjeta .btn-eliminar:hover {
    background: #c0392b;
}
.form-noticia {
    max-width: 600px;
    margin: 40px auto 30px auto;
    background: #f7f7f7;
    border-radius: 8px;
    padding: 28px 32px 18px 32px;
    box-shadow: 0 2px 12px #0001;
}
.form-noticia h2 {
    text-align: center;
    margin-bottom: 18px;
    color: #1a2746;
    font-weight: 700;
}
.form-noticia label {
    font-weight: 600;
    margin-top: 10px;
}
.form-noticia input[type="text"],
.form-noticia textarea {
    width: 100%;
    border-radius: 6px;
    border: 1px solid #ccc;
    padding: 8px 10px;
    margin-bottom: 12px;
    font-size: 1rem;
}
.form-noticia input[type="file"] {
    margin-bottom: 12px;
}
.form-noticia .radio-group {
    margin-bottom: 12px;
}
.form-noticia .btn {
    background: #ffb400;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 10px 24px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.form-noticia .btn:hover {
    background: #ffa000;
}
.mensaje-noticia {
    text-align: center;
    margin-bottom: 18px;
    color: #1a2746;
    font-weight: 600;
}

/* Estilos para el formulario tipo galería */
.contenedor-formulario-noticia {
    display: flex;
    justify-content: center;
    margin: 40px auto;
}
.formulario-noticia {
    background: #fff;
    border-radius: 12px;
    padding: 28px 32px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    width: 100%;
    max-width: 700px;
}
.formulario-noticia h2 {
    font-size: 1.8rem;
    margin-bottom: 24px;
    color: #1a2747;
    text-align: center;
}
.fila-form {
    margin-bottom: 18px;
}
.fila-form label {
    font-weight: 600;
    margin-bottom: 8px;
    display: block;
}
.fila-form input[type="text"],
.fila-form textarea,
.fila-form input[type="file"] {
    width: 100%;
    border-radius: 6px;
    border: 1px solid #ccc;
    padding: 10px;
    font-size: 1rem;
}
.radio-group {
    display: flex;
    gap: 12px;
}
.radio-group label {
    font-weight: 500;
    margin: 0;
}
.botones-form {
    text-align: center;
    margin-top: 20px;
}
.btn-subir {
    background: #ffb400;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 10px 20px;
    font-size: 1.2rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.btn-subir:hover {
    background: #ffa000;
}

/* Estilos para el formulario de noticias en galería */
.galeria-formulario-noticia {
    background: #fff;
    border-radius: 12px;
    padding: 0 0 28px 0;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    max-width: 1000px;
    margin: 40px auto;
}
.galeria-form-header {
    height: 16px;
    background: linear-gradient(90deg, #ffd600 0%, #1746a0 50%, #da7f7fff 80%, #ff3d3d 100%);
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    margin-bottom: 0;
}
.galeria-form-titulo {
    font-size: 2rem;
    margin: 24px 0 18px 0;
    color: #1a2747;
    text-align: center;
    font-weight: 700;
    font-style: italic;
    letter-spacing: 1px;
}
.galeria-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding: 28px 32px 0 32px;
}
.galeria-form-row {
    display: flex;
    flex-direction: column;
}
.galeria-form-row label {
    font-weight: 600;
    margin-bottom: 8px;
}
.galeria-form-row input[type="text"],
.galeria-form-row textarea {
    width: 100%;
    border-radius: 6px;
    border: 1px solid #ccc;
    padding: 10px;
    font-size: 1rem;
}
.galeria-form-row input[type="file"] {
    display: none;
}
.upload-row {
    display: flex;
    width: 100%;
    height: 56px;
    margin-top: 10px;
}
.upload-btn-left, .upload-btn-right {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 56px;
    padding: 0;
}
.upload-btn-left { margin-right: 8px; }
.upload-btn-right { margin-left: 8px; }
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
.btn-adjuntar { border-radius: 12px 0 0 0; }
.btn-subir { border-radius: 0 12px 0 0; }
.btn-adjuntar:hover, .btn-subir:hover {
    filter: brightness(1.2);
    box-shadow: 0 4px 16px rgba(44,62,80,0.18);
}
.mensaje-box {
    background: #1a2746;
    color: #fff;
    padding: 18px 24px;
    font-size: 1.1rem;
    min-height: 40px;
    display: flex;
    align-items: center;
    justify-content: left;
    border-radius: 0 0 12px 12px;
    margin-top: 1.1rem;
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
.radio-group {
    display: flex;
    gap: 18px;
    align-items: center;
    margin-top: 8px;
}
.radio-group label {
    font-weight: 400;
    margin: 0;
}
</style>

<!-- Formulario de noticias con diseño tipo galería.php -->
<div class="galeria-formulario-noticia">
    <div class="galeria-form-header"></div>
    <h2 class="galeria-form-titulo">Agregar Información</h2>
    <?php if($totalNoticias >= 4): ?>
        <div class="mensaje-noticia" style="color:#e74c3c; font-size:1.2rem;">
            Solo puedes agregar hasta 4 informaciones.<br>
            Si deseas agregar otra, primero elimina una existente.
        </div>
    <?php elseif(!empty($mensaje)): ?>
        <div class="mensaje-noticia">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>
    <?php if($totalNoticias < 4): ?>
    <form method="POST" enctype="multipart/form-data" class="galeria-form">
        <div class="galeria-form-row">
            <label for="titulo">Título de la información</label>
            <input type="text" name="titulo" id="titulo" maxlength="100" required>
        </div>
        <div class="galeria-form-row">
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" id="descripcion" rows="3" maxlength="500" required></textarea>
        </div>
        <div class="galeria-form-row">
            <label>¿Se muestra en la sección de información?</label>
            <div class="radio-group">
                <label><input type="radio" name="activo" value="1" checked> Sí</label>
                <label><input type="radio" name="activo" value="0"> No</label>
            </div>
        </div>
        <div class="galeria-form-row">
            <label>Imagen (JPG, PNG, GIF, máx 2MB)</label>
            <div class="upload-row">
                <div class="upload-btn-left">
                    <label for="archivo" class="btn-adjuntar">
                        Adjuntar imagen
                        <input type="file" id="archivo" name="archivo" accept="image/*" required>
                    </label>
                </div>
                <div class="upload-btn-right">
                    <button type="submit" class="btn-subir" name="boton" value="guardar">
                        <i class="fa fa-upload fa-lg"></i>
                    </button>
                </div>
            </div>
            <div class="mensaje-box">
                <span class="mensaje-text"></span>
            </div>
        </div>
    </form>
    <?php endif; ?>
</div>

<script>
document.getElementById('archivo').addEventListener('change', function() {
    var mensajeBox = document.querySelector('.mensaje-box .mensaje-text');
    if (this.files.length > 0) {
        mensajeBox.textContent = "Imagen seleccionada: " + this.files[0].name;
    } else {
        mensajeBox.textContent = "";
    }
});
</script>

<!-- Noticias como tarjetas -->
<div class="contenedor-noticias">
<?php if($noticias && $noticias->num_rows > 0): ?>
    <?php while($row = $noticias->fetch_assoc()): ?>
        <div class="tarjeta">
            <img src="../imagenes/noticias/<?php echo htmlspecialchars($row['url_imagen']); ?>" alt="Imagen Noticia">
            <div class="contenido">
                <h3><?php echo htmlspecialchars($row['titulo']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></p>
                <div><small style="color:#888;">Fecha: <?php echo htmlspecialchars($row['fecha']); ?></small></div>
                <div><small style="color:#888;">Activo: <?php echo $row['activo'] ? 'Sí' : 'No'; ?></small></div>
                <div class="acciones">
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id_noticia" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="boton" value="<?php echo $row['activo'] ? 'desactivar' : 'activar'; ?>" class="btn">
                            <?php echo $row['activo'] ? 'Desactivar' : 'Activar'; ?>
                        </button>
                    </form>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar esta información?');">
                        <input type="hidden" name="id_noticia" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="boton" value="eliminar" class="btn btn-eliminar">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="text-align:center; width:100%;">No hay información disponibles.</p>
<?php endif; ?>
</div>

