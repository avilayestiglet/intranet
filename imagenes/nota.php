<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<title>nota</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }
    body {
        background: url('colores.png') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Arial, sans-serif;
        width: 100vw;
        height: 100vh;
    }
    .main-container {
        width: 900px;
        height: 600px;
        background: rgba(255, 255, 255, 0.98);
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        align-items: center;
        box-sizing: border-box;
        margin: 0 auto;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        box-shadow: 0 8px 32px rgba(153, 153, 153, 0.18);
        padding: 0;
        border-radius: 28px;
    }
    .header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        background: rgba(255, 255, 255, 0.96);
        color: #070707ff;
        padding: 10px 36px;
        border-radius: 28px 28px 0 0;
        box-shadow: 0 2px 12px rgba(26,39,70,0.08);
        margin-bottom: 0;
    }
    .header-container-logo {
        width: 50%;
        display: flex;
        align-items: center;
    }
    .header-content {
        margin-right: 20px;
    }
    .header-content p {
        font-size: 18px;
        font-weight: 500;

    }
    .header-logo {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background:rgba(255, 255, 255, 0.96);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(255, 255, 255, 0.1);
    }
    .header-logo img {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }
    .header-title {
        font-size: 2rem;
        font-family: 'Georgia', serif;
        font-weight: bold;
        letter-spacing: 1px;
    }
    .balcon-content {
        width: 100%;
        padding: 0px 30px 0px 30px;
        background: transparent;
        box-sizing: border-box;
        flex: 1;
        flex-wrap: wrap;
        display: flex;
        flex-direction: row;
        align-items: center;
        justify-content: center;
        gap: 30px;
        margin-top: -100px; /* <--- Agrega esta línea para subir el bloque */
    }
    .balcon-footer {
        width: 100%;
        position: absolute;
        left: 0;
        bottom: 0px; /* Ajusta este valor para subir o bajar la imagen */
        margin: 0;
        padding: 0;
        border-radius: 0;
        overflow: hidden;
        background: transparent; /* Asegura que no tenga fondo */
        z-index: 10;
    }
    .balcon-footer img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 0;
        margin: 0;
        padding: 0;
        background: transparent;
        pointer-events: none; /* <-- Agrega esta línea */
    }
    .balcon-img {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 180px;
        margin-right: 20px;
    }
    .balcon-img img {
        width: 340px;
        max-width: 100%;
        height: 280px;
       
    }
    .balcon-center {
        flex: 2;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        gap: 5px;
    }
    .balcon-title {
        font-size: 2.2rem;
        font-family: 'Georgia', serif;
        margin-bottom: 5px;
        color: #000000ff;
        text-align: left;
        text-shadow: 0 2px 8px rgba(44,62,80,0.08);
    }
    .balcon-list {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .balcon-list li {
        display: flex;
        align-items: center;
        font-size: 1.3rem;
        color: #040404ff;
        gap: 10px;
        transition: background 0.2s;
        border-radius: 12px;
        padding: 6px 0;
    }
    .balcon-list li:hover {
        background: #f3f6fa;
    }
    .balcon-label {
        min-width: 180px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .balcon-btn {
        background: #fff;
        border: 2px solid #1a2746;
        border-radius: 24px;
        padding: 6px 22px 6px 16px;
        font-size: 1rem;
        color: #1a2746;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: background 0.2s, color 0.2s, box-shadow 0.2s;
        text-decoration: none;
        min-width: 100px;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(44,62,80,0.07);
    }
    .balcon-btn:hover {
        background: #1a2746;
        color: #fff;
        box-shadow: 0 4px 16px rgba(44,62,80,0.13);
    }
    .balcon-btn img {
        width: 22px;
        height: 22px;
    }
    .footer {
        width: 100%;
        text-align: center;
        padding: 12px 0 8px 0;
        font-size: 0.95rem;
        color: #7a8ca3;
        background: transparent;
        border-radius: 0 0 28px 28px;
        letter-spacing: 0.5px;
        margin-top: auto;
        box-shadow: 0 -2px 8px rgba(44,62,80,0.04);
    }
    @media (max-width: 950px) {
        .main-container {
            width: 100vw;
            height: 100vh;
            border-radius: 0;
        }
        .header, .footer {
            border-radius: 0;
        }
    }
    @media (max-width: 600px) {
        .balcon-content {
            flex-direction: column;
            gap: 10px;
        }
        .balcon-img img {
            width: 100px;
        }
        .balcon-title {
            font-size: 1.3rem;
        }
        .balcon-list li {
            font-size: 1rem;
        }
        .header-title {
            font-size: 1.1rem;
        }
    }
</style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <div class="header-container-logo">
                <div class="header-logo">
                <img src="logo.png" alt="Logo">
                </div>
                <div class="header-title">IABIM</div>
            </div>

            <div class="header-content">
                <p>¡Ahora los libros más cerca de ti!</p>
            </div>
        </div>
         
        <div class="balcon-content">
            <div class="balcon-img">
                <img src="computadora.png" alt="News">
            </div>
            <div class="balcon-center">
                <div class="balcon-title">Acceso directo</div>
                <ul class="balcon-list">
                    <li>
                        <span class="balcon-label">- Circulares</span>
                        <a class="balcon-btn" href="http://localhost/intranet/body/documentos.php" target="_top">
                            CLICK <img src="click.png" alt="Click">
                        </a>
                    </li>
                    <li>
                        <span class="balcon-label">- Descarga ARI 2025</span>
                        <a class="balcon-btn" href="http://localhost/intranet/lib/MPDF57/examples/arc.php?cedula=13483504" target="_top">
                            CLICK <img src="click.png" alt="Click">
                        </a>
                    </li>
                    <li>
                        <span class="balcon-label">- Prima Antiguedad</span>
                        <a class="balcon-btn" href="http://localhost/intranet/body/calculo_antiguedad.php" target="_top">
                            CLICK <img src="click.png" alt="Click">
                        </a>
                    </li>
                </ul>
                
            </div>
            
        </div>
        <div class="balcon-footer">
            <img src="../imagenes/pie.png" alt="">
        </div>
        
    </div>
</body>
</html>