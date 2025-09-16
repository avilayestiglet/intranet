<?php   
    // Header  
    include_once('../header/header.php');  
    if (empty($_SESSION['usuario'])) {  
        header("Location: error.php?mensaje=" . urlencode("Usted No posee permisos para entrar a esta página.") . "&tipoError=UsuarioSinPermiso&area=Estructura%20Organizativa");  
        exit;  
    }  
?>  
<style>  
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@500;700&display=swap');  
.org-card {  
    max-width: 700px;  
    margin: 3.5rem auto 2rem auto;  
    background: #fff;  
    border-radius: 20px;  
    box-shadow: 0 4px 28px rgba(57,97,170,0.13);  
    padding: 2.3rem 2.2rem 1.7rem 2.2rem;  
    position: relative;  
    opacity: 0;  
    transform: translateY(48px);  
    animation: fade-up .95s cubic-bezier(.26,.84,.44,1) .21s forwards;  
}  
@keyframes fade-up {  
    from { opacity: 0; transform: translateY(48px);}  
    to   { opacity: 1; transform: translateY(0);}  
}  
.org-title {  
    font-family: 'Inter', Arial, Helvetica, sans-serif;  
    font-size: 2rem;  
    font-weight: 700;  
    color:rgba(33, 36, 87, 1);  
    letter-spacing: 1px;  
    margin-bottom: 10px;  
    text-align: center;  
}  
.org-sub {  
    font-size: 1rem;  
    color:rgba(194, 9, 9, 1);  
    text-align: center;  
    margin-bottom: 23px;  
    letter-spacing: 0.5px;  
}  
.org-img {  
    display: block;  
    margin: 0 auto 14px auto;  
    max-width: 97%;  
    max-height: 410px;  
    border-radius: 15px;  
    box-shadow: 0 3px 20px rgba(103,170,240,.08);  
    border: 1.37px solid #e5e8ef;  
    background: #fcfdff;  
    cursor: zoom-in;  
    transition: box-shadow .22s, transform .18s;  
}  
.org-img:hover {  
    box-shadow: 0 6px 30px rgba(30,60,110,0.13);  
    transform: scale(1.027);  
}  
#img-modal {  
    display: none;  
    position: fixed;  
    z-index: 2001;  
    left: 0;  
    top: 0;  
    width: 100vw;  
    height: 100vh;  
    overflow: auto;  
    background: rgba(15,32,60,0.80);  
    align-items: center;  
    justify-content: center;  
    transition: background .23s;  
}  
#img-modal.active {  
    display: flex;  
}  
#img-modal .modal-img-content {  
    max-width: 100vw;  
    max-height: 134vh;  
    border-radius: 10px;  
    box-shadow: 0 8px 56px rgba(57,97,170,0.35);  
    animation: zoomIn .5s;  
    background: #fff;  
    border: none;  
    padding: 0;  
    margin: 0;  
    object-fit: contain;  
    display: block;  
	margin-top:18%;
}  
@keyframes zoomIn {  
    from { transform: scale(.85); opacity: 0;}  
    to   { transform: scale(1); opacity: 1;}  
}  
#img-modal .close-modal {  
    position: absolute;  
    top: 20px;  
    right: 28px;  
    color: #fff;  
    font-size: 2.2rem;  
    font-weight: bold;  
    cursor: pointer;  
    z-index: 2010;  
    text-shadow: 0 2px 12px #001b;  
    line-height: 1;  
    transition: color .15s;  
}  
#img-modal .close-modal:hover {  
    color: #d8e9ff;  
}  
@media (max-width:600px) {  
    .org-card { padding: 1.15rem 0.4rem 1.2rem 0.4rem; }  
    .org-title { font-size:1.11rem; }  
    .org-img { max-height: 178px;}  
    #img-modal .modal-img-content { max-height: 85vh;}  
}  
</style>  
<div>  
    <div class="org-card">  
        <div class="org-title">  
            Instituto Autónomo de Bibliotecas e Información de Miranda  
        </div>  
        <div class="org-sub">  
            Estructura Organizativa  
        </div>  
        <img src="../imagenes/organigrama.jpg" class="org-img" alt="Organigrama de la institución" id="zoomOrganigrama">  
    </div>  
</div>  

<!-- Imagen Modal (se muestra al hacer click en la imagen) -->  
<div id="img-modal">  
    <span class="close-modal" id="closeImgModal" title="Cerrar">&times;</span>  
    <img class="modal-img-content" id="modalImage" src="../imagenes/organigrama.jpg" alt="Organigrama ampliado">  
</div>  

<script>  
document.getElementById('zoomOrganigrama').onclick = function(){  
    document.getElementById('img-modal').classList.add('active');  
};  
document.getElementById('closeImgModal').onclick = function(){  
    document.getElementById('img-modal').classList.remove('active');  
};  
document.getElementById('img-modal').onclick = function(e){  
    if(e.target === this){  
        this.classList.remove('active');  
    }  
};  
document.addEventListener('keydown', function(event) {  
    if(event.key === "Escape"){  
        document.getElementById('img-modal').classList.remove('active');  
    }  
});  
</script>  

<?php  
  // Footer  
  include_once('../footer/footer.php');  
?>  