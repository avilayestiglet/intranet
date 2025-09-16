<?php
include_once("config/class_funciones.php");
session_start();

$error_message = ''; // Variable para almacenar el mensaje de error

if (isset($_POST['boton'])) {
    $Conexion = new Conexion();
    $usuario = $Conexion->validarUsuario($_POST['usuario'], $_POST['clave']);
    if ($usuario['usuario'] == TRUE) {
        $Conexion->validarTipoUsuario($_SESSION['cedula']);
        header('Location: body/index.php');
        exit;
    } else {
        $error_message = isset($usuario['error']) ? $usuario['error'] : "Error desconocido en el login";
    }
    unset($Conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Intranet IABIM</title>
<link href="imagenes/favicon.png" rel="shortcut icon" type="image/png">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="font-awesome-4.4.0/css/font-awesome.min.css">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">

<style>
@import url("./styles.css");
</style>

</head>
<body
    class="container-body-image"
>
  
        <div class="header-intranet-iabim">
    <img src="imagenes/logo.png" alt="Logo IABIM" style="height: 80px;">
    <div>
        <h1 class="iabim-titulo">
            INSTITUTO AUTÓNOMO DE BIBLIOTECAS<br>
            E INFORMACIÓN DE MIRANDA
        </h1>
    </div>
</div>

<div class="layout-intranet">
    <!-- COLUMNA LOGIN -->
    <div class="glass-card">
        <div class="titulo-intranet">Intranet</div>
        <p class="login-subtitle">Acceso para funcionarios</p>
        
        <form method="POST" autocomplete="off">
            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <i class="fa fa-exclamation-triangle"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <div class="form-group">
                <label class="form-label" for="usuario">Usuario</label>
                <input type="text" class="form-control" id="usuario" name="usuario" 
                       placeholder="Ej: tu.correo@iabim.gob.ve" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="clave">Clave</label>
                <div class="password-wrapper">
                    <input type="password" class="form-control" id="clave" name="clave" placeholder="••••••••" required>
                    <button type="button" class="toggle-password">
                        <i class="fa fa-eye"></i>
                    </button>
                </div>
                
            </div>
            
            <button type="submit" name="boton" value="iniciarSesion" class="btn-rojo">
                <i class="fa fa-sign-in"></i> Ingresar
            </button>
        </form>
    </div>
    
    <!-- COLUMNA IMAGEN INTEGRADA -->
    <!-- <div class="col-imagen-mensaje">
        <img class="img-integrada" src="imagenes/bandera.png" alt="Funcionaria IABIM en biblioteca">
    </div> -->
</div>

<!-- BOTÓN DE AYUDA -->
<button class="floating-help-btn" id="helpBtn">
    <i class="fa fa-question"></i>
</button>

<div class="floating-help-modal" id="helpModal">
    <button class="close-help-modal" id="closeHelpModal">&times;</button>
    <h3 style="margin-top: 0; color: var(--rojo-primario);">Ayuda de acceso</h3>
    <p>Solo los funcionarios de IABIM pueden ingresar. Si no dispones de tus credenciales, contacta al departamento de TI.</p>
</div>

<!-- FOOTER -->
<footer class="iabim-footer">
    <div class="iabim-footer-container">
        <img src="imagenes/logo-piepagina.png" alt="Gobernación de Miranda" style="height: 150px;">
        
        <div>
            <div class="iabim-footer-title">
                INSTITUTO AUTÓNOMO DE BIBLIOTECAS E INFORMACIÓN DE MIRANDA
                <span style="color: var(--rojo-primario);">IABIM</span>
            </div>
            <div class="iabim-footer-dir">
                AV. la hoyada cruce con calle Luis Correa, complejo cultural Cecilio Acosta
            </div>
            <div style="margin-top: 10px;">
                <a href="http://www.miranda.gob.ve/" class="iabim-footer-link" target="_blank">www.miranda.gob.ve</a> 
                
            </div>
        </div>
    </div>
</footer>

<script>
// Mostrar/ocultar contraseña
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('input');
        const icon = this.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});

// Ayuda flotante
const helpBtn = document.getElementById('helpBtn');
const helpModal = document.getElementById('helpModal');
const closeHelpModal = document.getElementById('closeHelpModal');

helpBtn.addEventListener('click', () => {
    helpModal.classList.toggle('visible');
});

closeHelpModal.addEventListener('click', () => {
    helpModal.classList.remove('visible');
});

// Cerrar al hacer clic fuera
document.addEventListener('click', (e) => {
    if (!helpBtn.contains(e.target) && !helpModal.contains(e.target)) {
        helpModal.classList.remove('visible');
    }
});

// FOOTER MEJORADO (sin parpadeos)
let footerVisible = false;
let scrollTimeout = null;
const footer = document.querySelector('.iabim-footer');

function checkFooterVisibility() {
    const scrollPosition = window.scrollY + window.innerHeight;
    const documentHeight = document.body.offsetHeight;
    const threshold = 100;

    if (scrollPosition >= documentHeight - threshold) {
        if (!footerVisible) {
            footerVisible = true;
            footer.style.display = 'flex';
            setTimeout(() => footer.classList.add('visible'), 10);
        }
    } else {
        if (footerVisible) {
            footerVisible = false;
            footer.classList.remove('visible');
            setTimeout(() => {
                if (!footerVisible) footer.style.display = 'none';
            }, 500);
        }
    }
}

// Usamos debounce para mejorar rendimiento
window.addEventListener('scroll', () => {
    clearTimeout(scrollTimeout);
    scrollTimeout = setTimeout(checkFooterVisibility, 50);
});

// Mostrar footer si la página es corta
document.addEventListener('DOMContentLoaded', () => {
    if (document.body.offsetHeight <= window.innerHeight) {
        footer.style.display = 'flex';
        setTimeout(() => footer.classList.add('visible'), 10);
    }
});
</script>
</body>
</html>