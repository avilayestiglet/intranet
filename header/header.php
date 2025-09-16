<?php
include_once("../config/class_funciones.php");
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario'])) {
    header("location:../index.php");
    exit();
}

if (isset($_POST['boton'])) {
    if ($_POST['boton'] == "salirSesion") {
        session_unset();
        session_destroy();
        header("location:../index.php");
        exit();
    }
    if ($_POST['boton'] == "iniciarSesion") {
        $Conexion = new conexion();
        $usuario = $Conexion->validarUsuario($_POST['usuario'], $_POST['clave']);
        if ($usuario['usuario'] == true) {
            $Conexion->validarTipoUsuario($_SESSION['cedula']);
            header("location:../index.php");
            exit();
        }
        unset($Conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <title>Intranet IABIM</title>
    <meta charset="utf-8" />
    <meta name="description" content="Intranet del cecilio acosta gobierno de miranda, venezuela" />
    <meta name="keywords" content="Intranet, Intranet Miranda, Gobierno de Miranda" />
    <meta name="author" content="Unidad Tecnologica Iabim" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <link rel="stylesheet" href="../css/bootstrap.css" />
    <link href="../imagenes/favicon.png" rel="shortcut icon" type="image/png" />
    <link rel="stylesheet" href="../font-awesome-4.4.0/css/font-awesome.css" />

    <script src="../js/jquery-1.11.1.js"></script>
    <script src="../js/bootstrap.min.js"></script>

    <style>
        :root {
            --color-navbar-bg: #18223a;
            --color-navbar-border: #172138;
            --color-texto: #f9f9f9ff;
            --color-hover: #9f0101ff;
            --color-dropdown-bg: #ffffffdb;
            --color-btn-danger-bg: #ac0000;
            --color-btn-danger-hover-bg: #cd0a0aff;
            --font-family-base: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

                    body {
                background: url('../css/images/fondo.jpg') no-repeat center top;
                background-size: cover;
                padding-top: 40px; /* bajar contenido para navbar fija */
                /* margin: 20px; */
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

        /* Navbar principal */
        .navbar-inverse {
            background-color: var(--color-navbar-bg);
            border-color: var(--color-navbar-border);
            border-radius: 0;
            -webkit-box-shadow: 0 2px 8px rgba(255, 255, 255, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 1);
        }

        .navbar-inverse .navbar-nav > li > a,
        .navbar-inverse .navbar-brand {
            color: var(--color-texto);
            font-weight: 600;
            font-size: 16px;
            font-family: var(--font-family-base);
            transition: color 0.3s ease;
        }

        .navbar-inverse .navbar-nav > li > a:hover,
        .navbar-inverse .navbar-nav > li > a:focus,
        .navbar-inverse .navbar-brand:hover {
            color: var(--color-hover);
            background-color: transparent;
            text-decoration: none;
        }

        .navbar-toggle {
            border-color: var(--color-hover);
        }

        .navbar-toggle .icon-bar {
            background-color: var(--color-texto);
        }

        /* Centrado sólo para menú principal */
        .navbar-collapse {
            text-align: center;
        }

        .nav-center {
            float: none !important;
            display: inline-block;
            margin: 0 auto;
        }

        .nav-center > li {
            float: none;
            display: inline-block;
        }

        /* Dropdown menu */
        .dropdown-menu {
            min-width: 200px;
            border-radius: 6px;
            box-shadow: 0 6px 12px rgba(254, 254, 254, 0.41);
            background-color: var(--color-dropdown-bg);
        }

        /* Dropdown se abre al pasar mouse o al foco con teclado */
        .navbar-nav > li.dropdown:hover > .dropdown-menu,
        .navbar-nav > li.dropdown:focus-within > .dropdown-menu {
            display: block !important;
        }

        /* Dropdown-submenu para submenús anidados */
        .dropdown-submenu {
            position: relative;
        }

        .dropdown-submenu > .dropdown-menu {
            top: 0;
            left: 100%;
            margin-top: -6px;
            margin-left: 0;
            border-radius: 0 6px 6px 6px;
        }

        .dropdown-submenu:hover > .dropdown-menu {
            display: block;
        }

        /* En móviles hover no funciona, dropdown se abre con clic */
        @media (hover: none) {
            .navbar-nav > li.dropdown:hover > .dropdown-menu {
                display: none !important;
            }

            .navbar-nav > li.dropdown.open > .dropdown-menu {
                display: block !important;
            }
        }

        /* Usuario dropdown (derecha) */
        .navbar-nav > li.user-menu > ul.dropdown-menu {
            background-color: var(--color-dropdown-bg);
            border-radius: 8px;
            box-shadow: 0 6px 12px rgba(232, 231, 231, 1);
            border: none;
            padding: 15px 25px;
            min-width: 260px;
            text-align: center;
            color: #000;
            font-size: 14px;
        }

        .btn-danger {
            background-color: var(--color-btn-danger-bg);
            border-color: #811212ff;
            font-weight: 700;
            transition: background-color 0.3s ease;
        }

        .btn-danger:hover,
        .btn-danger:focus {
            background-color: var(--color-btn-danger-hover-bg);
            border-color: transparent;
            outline: none;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
        <div class="container-fluid">

            <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbarMain"
                    aria-expanded="false">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">INTRANET IABIM</a>
            </div>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="nav navbar-nav nav-center">

                    <!-- Institución -->
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                            aria-expanded="false">
                            <span class="glyphicon glyphicon-home"></span> Institución <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu">
                            <?php if (isset($_SESSION['nivel']) && ($_SESSION['nivel'] == '1' || $_SESSION['nivel'] == '2')): ?>
                            <li><a href="estructura_organizativa.php">Estructura Organizativa</a></li>
                            <li><a href="funcionarios.php">Funcionarios</a></li>
                            <li><a href="documentos.php">Documentos Internos</a></li>
                            <li><a href="contactos_externos.php"> Contactos Externos</a></li>
                            <?php endif; ?>
                        </ul>
                    </li>

                    <!-- Tramites -->
                    <?php if (isset($_SESSION['nivel']) && ($_SESSION['nivel'] == '1' || $_SESSION['nivel'] == '2')): ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="fa fa-money fa-lg"></i> Tramites <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a
                                    href="datos_personales.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Datos Personales</a></li>
                            <li><a
                                    href="recibo_de_pago.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Recibo de pago</a></li>
                            <li><a
                                    href="solicitud_constancia_trabajo.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Constancia de Trabajo</a></li>
                            <li><a target="_blank"
                                    href="../lib/MPDF57/examples/arc.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">ARC 2024</a></li>
                            <?php if ((isset($_SESSION['recibo']) && $_SESSION['recibo'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a
                                    href="verificar_recibo_pago.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Validar Constancia/Recibo</a></li>
                            <?php endif; ?>

                            <?php if ((isset($_SESSION['prima_ant']) && $_SESSION['prima_ant'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a href="calculo_antiguedad.php">Calculo Antiguedad</a></li>
                            <li><a href="calculo_antiguedad2019.php">Calculo Antiguedad 2018</a></li>
                            <?php /* 
                            <li><a href="../lib/MPDF57/examples/prima_antgen.php">Reporte Total 2018</a></li>
                            */ ?>
                            <?php endif; ?>

                            <!-- Dropdown anidado para catálogo digital Miranda -->
                            <li class="dropdown dropdown-submenu">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">Catálogo digital Miranda <b
                                        class="caret"></b></a>
                                <ul class="dropdown-menu">
                                    <li><a href="libros.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Libros</a></li>
                                    <li><a href="biblioteca.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Biblioteca</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <!-- Sistemas Internos -->
                    <?php if ((isset($_SESSION['biometrico']) && $_SESSION['biometrico'] == true) 
                    || (isset($_SESSION['sigebip']) && $_SESSION['sigebip'] == 'S') 
                    || (isset($_SESSION['sigestec']) && $_SESSION['sigestec'] == 'S') 
                    || (isset($_SESSION['sigeseg']) && $_SESSION['sigeseg'] == 'S') 
                    || (isset($_SESSION['sigecop']) && $_SESSION['sigecop'] == 'S') 
                    || (isset($_SESSION['sigi']) && $_SESSION['sigi'] == 'S') 
                    || (isset($_SESSION['centinela']) && $_SESSION['centinela'] == 'S') 
                    || (isset($_SESSION['oac']) && $_SESSION['oac'] == 'S')): ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                            aria-expanded="false">
                            <span class="glyphicon glyphicon-folder-close"></span> Sistemas Internos <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu">
                        <?php if ((isset($_SESSION['biometrico']) && $_SESSION['biometrico'] == true) || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a target="_blank" href="biometrico.php?cedula=<?php echo htmlspecialchars($_SESSION['cedula']); ?>">Record de Asistencia</a></li>
                        <?php endif; ?>
                        <?php if ((isset($_SESSION['sigebip']) && $_SESSION['sigebip'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a target="_blank" href="http://www.iabim.gob.ve/pmb/">Catalogo Miranda "Pmb"</a></li>
                        <?php endif; ?>
                        <?php if ((isset($_SESSION['sigestec']) && $_SESSION['sigestec'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a target="_blank" href="../../sigestec/principal.php">Sigestec</a></li>
                        <?php endif; ?>
                        <?php if ((isset($_SESSION['sigeseg']) && $_SESSION['sigeseg'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a target="_blank" href="../../sigeseg/principal.php">Sigeseg</a></li>
                        <?php endif; ?>
                        <?php if ((isset($_SESSION['sigecop']) && $_SESSION['sigecop'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a target="_blank" href="../../sigecop/principal.php">Sigecop</a></li>
                        <?php endif; ?>
                        <?php if ((isset($_SESSION['centinela']) && $_SESSION['centinela'] == 'S') || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                            <li><a target="_blank" href="../../centinela/principal.php">Centinela</a></li>
                        <?php endif; ?>
                        </ul>
                    </li>
                    <?php endif; ?>

                    <!-- Panel de Control -->
                    <?php if ((isset($_SESSION['nivel']) && $_SESSION['nivel'] == 1) || (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'administrador')): ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                            aria-expanded="false">
                            <span class="glyphicon glyphicon-cog"></span> Panel de Ctrl <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="ingreso_usuario.php">Ingreso Usuarios</a></li>
                            <li><a href="uniDepend.php">Unidad / Dependencia</a></li>
                            <li><a href="galeria.php">Galeria de Imagenes</a></li>
                            <li><a href="informacion.php">Galeria de Información</a></li>
                            <li><a href="calculo_antiguedad.php">Calculo Antiguedad</a></li>
                        </ul>
                    </li>
                    <?php endif; ?>

                </ul>

                <!-- Menú usuario dropdown a la derecha -->
                <ul class="nav navbar-nav navbar-right" style="margin-right: 20px;">
                    <?php if (!empty($_SESSION['usuario'])): ?>
                    <li class="dropdown user-menu">
                        <a href="#" class="dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <span class="glyphicon glyphicon-user" style="font-size:18px;"></span>
                            <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>
                            <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown"
                            style="padding: 15px; min-width: 250px;">
                            <li class="user-info" style="text-align:center; margin-bottom:10px;">
                                    <span class="glyphicon glyphicon-user"
                                         style="font-size:40px; color:#5579a1; margin-bottom:8px;"></span><br>
                                    <strong>Usuario:</strong> <?php echo htmlspecialchars($_SESSION['usuario']); ?><br>
                                    <small><strong>C.I:</strong> <?php echo htmlspecialchars($_SESSION['cedula']); ?></small><br>
                                    <small><strong>Hora:</strong> <span id="horaUsuario"><?php echo date("g:i:s A"); ?></span></small>
                            </li>
                            <li>
                                <form method="POST" id="salir">
                                    <input type="hidden" name="boton" value="salirSesion" />
                                    <button type="submit" class="btn btn-danger btn-block">Cerrar Sesión</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>

            </div>
        </div>
    </nav>

    <script>
        // Actualiza la hora en el usuario dropdown
        setInterval(function () {
            const now = new Date();
            const opciones = { hour: 'numeric', minute: 'numeric', second: 'numeric', hour12: true };
            const timeString = now.toLocaleTimeString('es-VE', opciones);
            const horaElemento = document.getElementById('horaUsuario');
            if (horaElemento) horaElemento.textContent = timeString;
        }, 1000);

        // Dropdown hover / click toggle
        $(function () {
            // Hover en desktop
            $('.navbar-nav li.dropdown').hover(function () {
                if (window.matchMedia('(hover: hover)').matches) {
                    $(this).addClass('open');
                }
            }, function () {
                if (window.matchMedia('(hover: hover)').matches) {
                    $(this).removeClass('open');
                }
            });

            // Click en móviles
            $('.navbar-nav li.dropdown > a').click(function (e) {
                if (!window.matchMedia('(hover: hover)').matches) {
                    e.preventDefault();
                    var parentLi = $(this).parent();
                    parentLi.toggleClass('open');
                    parentLi.siblings('.open').removeClass('open');
                }
            });

            // Dropdown submenu toggle
            $('.dropdown-submenu a.dropdown-toggle').on("click", function(e){
                e.preventDefault();
                e.stopPropagation();
                var submenu = $(this).next('.dropdown-menu');
                submenu.toggle();
                $('.dropdown-menu').not(submenu).hide();
            });
        });
    </script>
</body>

</html>