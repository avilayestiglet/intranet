<?php   
//header  
include_once('../header/header.php');  
if (empty($_SESSION['usuario'])) { 	  
    header("location:error.php?mensaje=Usted No posee permisos para entrar a esta pag.&tipoError=UsuarioSinPermiso&area=Funcionarios");  
}  
?>  
<!-- FontAwesome CDN -->  
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">  

<style>  
    body {  
        background: url('../ruta/a/tu/fondo.jpg') no-repeat center center fixed;  
        background-size: cover;  
    }  
    .center-feature {  
        display: flex;  
        justify-content: center;  
        align-items: center;  
        width: 100%;  
        margin: 0 auto 44px auto;  
        max-width: 800px;  
    }  
    .infographic-block {  
        display: flex;  
        align-items: center;  
        background: #fff;  
        border-radius: 22px;  
        box-shadow: 0 4px 22px rgba(0,0,0,0.09);  
        width: 100%;  
        overflow: hidden;  
        transition: transform 0.3s, box-shadow 0.3s;  
    }  
    .infographic-block:hover {  
        transform: translateY(-5px) scale(1.02);  
        box-shadow: 0 10px 36px rgba(0,0,0,0.15);  
    }  
    .color-bar {  
        min-width: 80px;  
        min-height: 110px;  
        display: flex;  
        justify-content: center;  
        align-items: center;  
        font-size: 2.3rem;  
        color: #fff;  
    }  
    .bar1 { background: #ffc107; color:#ba9a0a; }  
    .bar2 { background: #009688;  }  
    .bar3 { background:rgb(189, 31, 225); }  
    .bar4 { background: #2196F3; }  
    .bar5 { background: #4caf50; }  
    .icon-circle {  
        background: #fff;  
        width: 52px; height: 52px;  
        border-radius: 50%;  
        box-shadow: 0 2px 8px rgba(0,0,0,0.10);  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        margin-left: -26px;  
        margin-right: 20px;  
        font-size: 2em;  
        z-index: 2;  
    }  
    .infotext {  
        flex: 1;  
        padding: 19px 14px 19px 10px;  
        color: #222;  
    }  
    .infotext h6 {  
        display: flex;  
        align-items: center;  
        font-size: 1.11rem;  
        font-weight: 600;  
        margin-bottom: 4px;  
    }  
    .infotext h6 .fa {  
        margin-right: 8px;  
        font-size: 1.4em;  
    }  
    .infotext p {  
        margin: 0;  
        line-height: 1.6;  
        font-size: 0.99rem;  
    }  
    /* Grid de dos columnas para los cuadros bajos */  
    .bottom-grid {  
        display: flex;  
        justify-content: center;  
        gap: 48px;  
        margin: 0 auto;  
        max-width: 980px;  
        width: 100%;  
    }  
    .column-cards {  
        display: flex;  
        flex-direction: column;  
        gap: 38px;  
        min-width: 340px;  
        max-width: 440px;  
        width: 100%;  
    }  
    @media (max-width: 1100px){  
        .center-feature { max-width: 97vw; }  
        .bottom-grid { flex-direction: column; gap: 32px; align-items: center;}  
        .column-cards { max-width: 99vw; min-width: 0; width: 98vw;}  
    }  
</style>  

<div class="container py-5">  
    <h1 class="text-center mb-5">Bienvenido a Bibliotecas Miranda</h1>  
    
    <!-- Cuadro principal centrado -->  
    <div class="center-feature">  
        <div class="infographic-block">  
            <div class="color-bar bar1"><i class='fa fa-flag-o'></i></div>  
            <div class="icon-circle" style="color:#ffc107;">  
                <i class='fa fa-flag-o'></i>  
            </div>  
            <div class="infotext">  
                <h6><i class='fa fa-flag-o fa-2x'></i><strong> Biblioteca Pública</strong></h6>  
                <p>La biblioteca pública es una organización apoyada y financiada por la comunidad, asegurando acceso al conocimiento y la información.</p>  
            </div>  
        </div>  
    </div>  
    
    <!-- Dos columnas, dos tarjetas a la izquierda, dos a la derecha -->  
    <div class="bottom-grid">  
        <!-- Columna Izquierda -->  
        <div class="column-cards">  
            <!-- Objetivo General -->  
            <div class="infographic-block">  
                <div class="color-bar bar2"><i class='fa fa-building'></i></div>  
                <div class="icon-circle" style="color:#009688;"><i class='fa fa-building'></i></div>  
                <div class="infotext">  
                    <h6><i class='fa fa-building fa-2x'></i><strong> Objetivo General</strong></h6>  
                    <p>Bibliotecas Miranda (IABIM) es la institución responsable de promover, planificar, coordinar y ejecutar, a nivel estadal, el desarrollo y funcionamiento de los servicios de bibliotecas de información y documentación.</p>  
                </div>  
            </div>  
            <!-- Visión -->  
            <div class="infographic-block">  
                <div class="color-bar bar5"><i class='fa fa-eye'></i></div>  
                <div class="icon-circle" style="color:#4caf50;"><i class='fa fa-eye'></i></div>  
                <div class="infotext">  
                    <h6><i class='fa fa-eye fa-2x'></i><strong> Visión</strong></h6>  
                    <p>Ser la institución estadal líder en el desarrollo de los servicios de biblioteca y de información, extensión cultural y programas que promueven la lectura, la escritura.</p>  
                </div>  
            </div>  
        </div>  
        <!-- Columna Derecha -->  
        <div class="column-cards">  
            <!-- Misión -->  
            <div class="infographic-block">  
                <div class="color-bar bar3"><i class='fa fa-hand-paper-o'></i></div>  
                <div class="icon-circle" style="color:rgb(189, 31, 225);"><i class='fa fa-hand-paper-o'></i></div>  
                <div class="infotext">  
                    <h6><i class='fa fa-hand-paper-o fa-2x'></i><strong> Misión</strong></h6>  
                    <p>Facilitar a toda la población acceso a la lectura y a la información, apoyando la investigación y la generación del conocimiento, contribuyendo así a la formación de mejores ciudadanos.</p>  
                </div>  
            </div>  
            <!-- Bibliotecas Públicas de Miranda -->  
            <div class="infographic-block">  
                <div class="color-bar bar4"><i class='fa fa-square'></i></div>  
                <div class="icon-circle" style="color:#2196F3;"><i class='fa fa-square'></i></div>  
                <div class="infotext">  
                    <h6><i class='fa fa-square fa-2x'></i><strong> Bibliotecas Públicas de Miranda</strong></h6>  
                    <p>La red de Bibliotecas Públicas del Estado Miranda ofrece acceso libre al conocimiento, la cultura y la información a todos los miembros de la comunidad.</p>  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  

<?php  
//footer  
include_once('../footer/footer.php');  
?>  