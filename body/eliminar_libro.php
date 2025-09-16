<?php
include_once('../header/header.php');

$redireccion = null;
$mensaje = null;
$tipo_mensaje = null;
$libro = null;

// Seguridad: Verifica sesión
if (empty($_SESSION['usuario'])) {
    $redireccion = "error.php?mensaje=" .
        urlencode("Usted No posee permisos para entrar a esta página.") .
        "&tipoError=UsuarioSinPermiso&area=Libros";
}

if (!$redireccion) {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        $redireccion = "libros.php?cedula=" . urlencode($_SESSION['cedula']) . "&error=" . urlencode("No se especificó un libro válido para eliminar.");
    } else {
        require_once("../config/conexionMySql.php");
        $MySql = new Conectar();

        $id = intval($_GET['id']);
        $consulta = "SELECT * FROM libros WHERE id = '$id' LIMIT 1";
        $resultado = $MySql->select($consulta);

        if (!$resultado || $resultado->num_rows == 0) {
            $redireccion = "libros.php?cedula=" . urlencode($_SESSION['cedula']) . "&error=" . urlencode("El libro no existe.");
        } else {
            $libro = $resultado->fetch_assoc();
            // Procesar borrado si se confirma
            if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['confirmar']) && $_POST['confirmar'] == 'si') {
                $consulta = "DELETE FROM libros WHERE id = '$id'";
                $eliminado = $MySql->select($consulta);

                if ($eliminado) {
                    $redireccion = "libros.php?cedula=" . urlencode($_SESSION['cedula']) . "&mensaje=" . urlencode("Libro eliminado correctamente.");
                } else {
                    $mensaje = "Error al eliminar el libro de la base de datos.";
                    $tipo_mensaje = "danger";
                }
            }
        }
    }
}
?>

<style>
    .barra-eliminar-libro {
        background: rgb(52,52,52) !important;
        color: #fff !important;
        font-size: 2.2rem !important;
        font-weight: bold;
        padding: 8px 12px;
        margin-bottom: 18px; /* <-- Separación visible */
        border-radius: 2px 2px 0 0;
    }
    .alerta-peligro {
        background: #fff5f6;
        border-left: 5px solid rgb(199,42,63);
        color: #8e242a;
        padding: 15px 20px;
        border-radius: 5px;
        font-weight: 500;
        margin-bottom: 20px;
    }
    .btn-eliminar {
        background: rgb(199,42,63) !important;
        color: #fff !important;
        border: none !important;
        font-weight: 500;
    }
    .btn-eliminar:hover {
        background: #b6162a !important;
        color: #fff !important;
    }
    .btn-cancelar {
        background: #2274A5 !important;
        color: #fff !important;
        border: none !important;
        font-weight: 500;
    }
    .btn-cancelar:hover {
        background: #195676 !important;
        color: #fff !important;
    }
    .tarjeta-info-libro {
        background: #f7fafc;
        border: 1.5px solid #e3e3e3;
        border-radius: 8px;
        padding: 18px 25px;
        margin-bottom: 25px;
        box-shadow: 0 1px 4px rgba(52,52,52,0.04);
        display: flex;
        flex-direction: column;
        gap: 13px;
    }
    .tarjeta-info-libro .linea-info {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 1.09rem;
        font-weight: 500;
        color: #283241;
    }
    .tarjeta-info-libro .linea-info .icono {
        font-size: 1.8rem;
        color: #2274A5;
        min-width: 30px;
        text-align: center;
    }
    .zona-botones {
        border-top: 1px solid #ededed;
        padding-top: 22px;
        margin-top: 13px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
</style>

<?php if ($redireccion): ?>
<script>window.location.href = "<?php echo $redireccion; ?>";</script>
<?php else: ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-lg border-0">
                <!-- Barra de título grande, separada -->
                <div class="barra-eliminar-libro">
                    Eliminar libro
                </div>
                <!-- Caja de advertencia, separada visualmente -->
                <div class="alerta-peligro">
                    Atención: esta acción eliminará el libro de manera permanente.
                </div>

                <div class="card-body">
                <?php if ($mensaje): ?>
                    <div class="alert alert-<?php echo $tipo_mensaje; ?> mb-3">
                        <?php echo htmlspecialchars($mensaje); ?>
                    </div>
                <?php endif; ?>

                <div class="tarjeta-info-libro">
                    <div class="linea-info">
                        <span class="icono"><i class="bi bi-book"></i></span>
                        <span><strong>Título:</strong> <?php echo htmlspecialchars($libro['titulo']); ?></span>
                    </div>
                    <div class="linea-info">
                        <span class="icono"><i class="bi bi-geo-alt"></i></span>
                        <span><strong>Sala:</strong> <?php echo htmlspecialchars($libro['sala']); ?></span>
                    </div>
                </div>

                <form method="POST" autocomplete="off">
                    <input type="hidden" name="confirmar" value="si">
                    <div class="zona-botones">
                        <a href="libros.php?cedula=<?php echo urlencode($_SESSION['cedula']); ?>"
                           class="btn btn-cancelar">
                            <i class="bi bi-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-eliminar">
                            <i class="bi bi-x-octagon-fill"></i> Eliminar Libro
                        </button>
                    </div>
                </form>

                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include_once('../footer/footer.php'); ?>