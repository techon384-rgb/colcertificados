<?php
// solicitud.php

// Recibimos los datos desde el index.php vía GET
$oficina_raw = isset($_GET['oficina']) ? $_GET['oficina'] : '';
$matricula = isset($_GET['matricula']) ? htmlspecialchars($_GET['matricula']) : '';

// Mapeamos el código de la oficina a un nombre legible
$oficina_mostrar = str_replace('-', ' ', $oficina_raw);
$oficina_mostrar = str_replace('_', ' ', $oficina_mostrar);

// Datos de ejemplo para el círculo y estado
$circulo = 'BOGOTA ZONA NORTE';
if (stripos($oficina_raw, 'BOGOTA') !== false) {
    $circulo = 'BOGOTA';
} elseif (stripos($oficina_raw, 'MEDELLIN') !== false) {
    $circulo = 'MEDELLIN';
} elseif (stripos($oficina_raw, 'CALI') !== false) {
    $circulo = 'CALI';
} elseif (stripos($oficina_raw, 'BARRANQUILLA') !== false) {
    $circulo = 'BARRANQUILLA';
} elseif (stripos($oficina_raw, 'CARTAGENA') !== false) {
    $circulo = 'CARTAGENA';
} else {
    $partes = explode('-', $oficina_raw);
    $circulo = isset($partes[1]) ? str_replace('-', ' ', $partes[1]) : 'OFICINA PRINCIPAL';
}

$estado = 'Disponible';

$redirect_url = 'https://certificados.supernotariado.gov.co/certificado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Información Matrícula - Certificado de Tradición y Libertad</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            font-family: 'Montserrat', -apple-system, system-ui, sans-serif;
            color: #111827;
            background: white;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden;
        }

        /* TOP BAR - AZUL EXACTO #36c */
        .top-bar {
            background-color: #36c;
            padding: 10px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            height: 60px;
        }

        .top-bar-logo {
            height: 30px;
            width: auto;
            object-fit: contain;
            margin-left: 10%;
        }

        .top-bar-buttons {
            display: flex;
            gap: 12px;
            margin-right: 10%;
        }

        .btn-top {
            padding: 8px 24px;
            border: 1px solid rgba(255, 255, 255, 0.8);
            background: transparent;
            color: white;
            border-radius: 24px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            white-space: nowrap;
        }

        .btn-top:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
        }

        /* HEADER - WHITE BACKGROUND */
        header {
            background: white;
            padding: 10px 40px;
            text-align: left;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
            min-height: 80px;
        }

        .logo-shield {
            max-height: 65px;
            width: auto;
            max-width: 100%;
            object-fit: contain;
            margin-left: 10%;
        }

        /* ALERT BAR - RED */
        .alert-bar {
            background: #ef4444;
            color: white;
            padding: 12px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }

        .alert-icon {
            width: 18px;
            height: 18px;
            fill: white;
            flex-shrink: 0;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, rgba(44, 86, 151, 0.65) 0%, rgba(28, 50, 90, 0.65) 100%), 
                        url('boh.png') center/cover no-repeat;
            color: white;
            padding: 40px 40px;
            text-align: center;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            align-items: center;
            position: relative;
            flex: 1;
        }

        .hero-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
            margin-top: 20px;
        }

        .hero-text {
            font-size: 14px;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto 15px;
            opacity: 0.95;
        }

        .hero-text strong {
            font-weight: 700;
        }

        /* STEPS */
        .steps {
            display: flex;
            justify-content: center;
            gap: 70px;
            margin: 35px 0 45px 0;
            flex-wrap: wrap;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .step-circle {
            width: 55px;
            height: 55px;
            border: 2px solid rgba(255, 255, 255, 0.8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 400;
            color: white;
        }

        .step-label {
            font-size: 14px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.9);
            letter-spacing: 0.5px;
        }

        /* FORM CONTAINER */
        .form-wrapper {
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .form-card {
            background: white;
            border-radius: 8px;
            padding: 15px 30px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            margin-top: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 110px;
            gap: 20px;
            align-items: flex-end;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #111827;
        }

        .form-hint {
            font-size: 11px;
            color: #9ca3af;
        }

        .form-input,
        .form-select {
            border: none;
            border-bottom: 2px solid #d1d5db;
            background: transparent;
            padding: 6px 0;
            font-size: 14px;
            font-family: 'Montserrat', sans-serif;
            color: #111827;
            transition: border-color 0.2s;
            height: 35px;
        }

        .form-input::placeholder {
            color: #d1d5db;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-bottom-color: #36c;
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-position: right 0 center;
            background-repeat: no-repeat;
            padding-right: 24px;
            cursor: pointer;
        }

        .btn-search {
            background: #36c;
            color: white;
            border: none;
            padding: 8px 24px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            height: 35px;
            transition: background 0.3s;
        }

        .btn-search:hover {
            background: #2a5298;
        }

        .form-footer {
            text-align: right;
            margin-top: 12px;
            font-size: 11px;
            color: #9ca3af;
        }

        .form-footer a {
            color: #36c;
            font-weight: 600;
            text-decoration: none;
        }

        /* FOOTER */
        .footer-section {
            background: white;
            padding: 40px;
        }

        .footer-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 32px;
            margin-bottom: 40px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .footer-title {
            font-size: 16px;
            font-weight: 700;
            color: #36c;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            gap: 24px;
            margin-bottom: 12px;
            font-size: 13px;
            color: #6b7280;
        }

        .info-label {
            font-weight: 600;
            color: #374151;
            min-width: 200px;
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }

        .social-links {
            display: flex;
            gap: 16px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            background: #1f2937;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
        }

        .gov-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: #36c;
        }

        .gov-badge-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .footer-yellow {
            background: linear-gradient(90deg, #f6c915 0%, #ffa500 100%);
            padding: 20px;
            text-align: center;
            color: white;
            font-weight: 700;
        }

        /* ========================================= */
        /* MODAL OVERLAY Y BLUR */
        /* ========================================= */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 550px;
            overflow: hidden;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            background-color: #36c;
            color: white;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
        }

        .modal-close {
            background: transparent;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
            padding: 0 5px;
        }

        .modal-body {
            padding: 20px;
            font-size: 14px;
            color: #374151;
        }

        .modal-body p {
            margin-bottom: 15px;
            font-size: 13px;
            color: #4b5563;
        }

        .modal-info-row {
            display: flex;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .modal-info-label {
            font-weight: 600;
            color: #111827;
            min-width: 70px;
        }

        .modal-info-value {
            color: #374151;
        }

        .modal-footer {
            padding: 15px 20px 25px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn-modal {
            padding: 10px 30px;
            border-radius: 24px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-primary {
            background-color: #36c;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2a5298;
        }

        .btn-secondary {
            background-color: #36c;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #2a5298;
        }

        /* --- ESTILOS DE PANTALLA DE CARGA --- */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 10000;
            display: none;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-content {
            background: transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 500px;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(44, 86, 151, 0.2);
            border-top: 4px solid #36c;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 8px;
        }

        .loading-subtext {
            font-size: 14px;
            color: #4b5563;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .hero {
                min-height: auto;
                padding: 30px 24px;
            }

            .hero-title {
                font-size: 26px;
            }

            .steps {
                gap: 50px;
            }

            .form-card {
                padding: 15px 20px;
            }

            .top-bar {
                padding: 12px 24px;
            }

            header {
                padding: 15px 24px;
            }
            
            .top-bar-logo, .top-bar-buttons, .logo-shield {
                margin-left: 5%;
                margin-right: 5%;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                padding: 8px 16px;
                height: 50px;
            }

            .top-bar-logo {
                height: 24px;
                margin-left: 0;
            }
            
            .top-bar-buttons {
                margin-right: 0;
            }

            .btn-top {
                padding: 6px 14px;
                font-size: 11px;
            }

            header {
                padding: 10px 15px;
                min-height: 60px;
                justify-content: flex-start;
            }
            
            .logo-shield {
                max-height: 50px;
                margin-left: 0;
            }

            .steps {
                display: none;
            }

            .hero {
                min-height: auto;
                padding: 20px 16px;
            }

            .hero-title {
                font-size: 20px;
                margin-bottom: 10px;
            }

            .hero-text {
                font-size: 12px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .btn-search {
                width: 100%;
                height: 40px;
            }

            .form-card {
                padding: 15px 12px;
                border-radius: 8px;
                margin-top: 5px;
            }

            .alert-bar {
                padding: 10px 16px;
                font-size: 12px;
                text-align: left;
                justify-content: flex-start;
            }

            .footer-card {
                padding: 20px 16px;
            }

            .info-row {
                flex-direction: column;
                gap: 4px;
            }

            .info-label {
                min-width: auto;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 12px;
            }

            .footer-yellow {
                padding: 16px;
                font-size: 14px;
            }

            .modal-content {
                max-width: 95%;
            }

            .modal-footer {
                flex-direction: column;
                align-items: center;
            }

            .btn-modal {
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .top-bar {
                padding: 8px 12px;
            }

            .top-bar-logo {
                height: 20px;
            }

            .btn-top {
                font-size: 10px;
                padding: 5px 10px;
            }

            .hero {
                min-height: auto;
                padding: 15px 12px;
            }

            .hero-title {
                font-size: 18px;
                margin-bottom: 10px;
            }

            .hero-text {
                font-size: 12px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 12px 10px;
                border-radius: 6px;
                margin-bottom: 15px;
            }

            header {
                padding: 10px 8px;
            }

            .logo-shield {
                max-height: 45px;
            }

            .form-label {
                font-size: 11px;
            }

            .form-hint {
                font-size: 10px;
            }

            .btn-search {
                font-size: 12px;
                padding: 8px 16px;
            }

            .form-footer {
                font-size: 10px;
            }

            .footer-section {
                padding: 20px 12px;
            }

            .footer-card {
                padding: 16px 12px;
                border-radius: 6px;
            }

            .footer-title {
                font-size: 14px;
            }

            .info-row {
                font-size: 12px;
            }

            .social-icon {
                width: 36px;
                height: 36px;
                font-size: 12px;
            }

            .gov-badge-logo {
                width: 30px;
                height: 30px;
            }

            .gov-badge {
                font-size: 11px;
            }

            .footer-yellow {
                padding: 12px;
                font-size: 12px;
            }

            .modal-header {
                font-size: 12px;
                padding: 10px 15px;
            }

            .modal-body {
                padding: 15px;
                font-size: 12px;
            }

            .modal-info-row {
                font-size: 12px;
            }

            .modal-footer {
                padding: 10px 15px 20px;
                gap: 10px;
            }

            .btn-modal {
                padding: 8px 20px;
                font-size: 12px;
            }

            .loading-text { font-size: 14px; }
            .loading-subtext { font-size: 12px; }
            .spinner { width: 45px; height: 45px; }
        }
    </style>
</head>
<body>
    <!-- TOP BAR WITH GOV.CO LOGO -->
    <div class="top-bar">
        <img src="gov.png" alt="GOV.CO" class="top-bar-logo">
        <div class="top-bar-buttons">
            <a href="<?php echo $redirect_url; ?>" class="btn-top">Inicia sesión</a>
            <a href="<?php echo $redirect_url; ?>" class="btn-top">Regístrate</a>
        </div>
    </div>

    <!-- HEADER WITH SUPERINTENDENCIA LOGO -->
    <header>
        <img src="logo.png" alt="Superintendencia" class="logo-shield">
    </header>

    <!-- ALERT BAR CON SVG -->
    <div class="alert-bar">
        <svg class="alert-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.63-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.64 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
        </svg>
        <span>En este momento todas las oficinas de registro se encuentran operando correctamente para expedición de certificados de tradición</span>
    </div>

    <!-- HERO SECTION -->
    <div class="hero">
        <h1 class="hero-title">¡ Hemos Mejorado Por Ti !</h1>
        
        <p class="hero-text">
            En solo 3 pasos <strong>Consulta, Paga y Descarga</strong> tu certificado de tradición y libertad, si ya tienes usuario puedes seguir utilizando los servicios de la forma anterior
        </p>

        <div class="steps">
            <div class="step">
                <div class="step-circle">1</div>
                <div class="step-label">Consultar</div>
            </div>
            <div class="step">
                <div class="step-circle">2</div>
                <div class="step-label">Pagar</div>
            </div>
            <div class="step">
                <div class="step-circle">3</div>
                <div class="step-label">Descargar</div>
            </div>
        </div>

        <!-- FORM (Muestra los datos recibidos) -->
        <div class="form-wrapper">
            <div class="form-card">
                <form onsubmit="event.preventDefault();">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Oficina de Registro</label>
                            <div class="form-hint">Ingresa al menos 3 caracteres</div>
                            <input type="text" class="form-input" value="<?php echo htmlspecialchars($oficina_mostrar); ?>" readonly>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Matrícula Inmobiliaria</label>
                            <div class="form-hint">Digita el número de matrícula</div>
                            <input type="text" class="form-input" value="<?php echo $matricula; ?>" readonly>
                        </div>

                        <button type="button" class="btn-search" disabled style="opacity: 0.6; cursor: default;">Buscar</button>
                    </div>
                </form>

                <div class="form-footer">
                    ¿ No conoces tu oficina? <a href="#">Buscar Oficina</a>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer-section">
        <div class="footer-card">
            <div class="footer-title">Superintendencia de Notariado y Registro</div>
            
            <div class="info-row">
                <span class="info-label">Sede Principal y Atención al Ciudadano</span>
                <span>Dirección: Calle 26 No. 13-49 Interior 201, Bogotá D.C. Colombia.</span>
            </div>

            <div class="info-row">
                <span class="info-label">Código postal</span>
                <span># 110311 – 110311000</span>
            </div>

            <div class="info-row">
                <span class="info-label">Nit</span>
                <span>899.999.007-0</span>
            </div>

            <div class="info-row">
                <span class="info-label">Horario de Atención</span>
                <span>08:00 a m a 05:00 p m</span>
            </div>

            <div class="info-row">
                <span class="info-label">Teléfono – Conmutador</span>
                <span>+57 (601) 390 55 05</span>
            </div>

            <div class="info-row">
                <span class="info-label">Correo Institucional</span>
                <span>cit@supernotariado.gov.co</span>
            </div>

            <div class="info-row">
                <span class="info-label">Versión</span>
                <span>1.60.24</span>
            </div>

            <div class="footer-bottom">
                <div class="social-links">
                    <a href="#" class="social-icon">𝕏</a>
                    <a href="#" class="social-icon">f</a>
                </div>
                <div class="gov-badge">
                    <img src="gov.png" alt="GOV.CO" class="gov-badge-logo">
                    <span>GOV.CO</span>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM YELLOW BAR -->
    <div class="footer-yellow">
        Colombia
    </div>

    <!-- ========================================= -->
    <!-- MODAL CON OVERLAY BLUR -->
    <!-- ========================================= -->
    <div class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <span>Información Matricula Seleccionada</span>
                <button class="modal-close" onclick="window.location.href='index.php'">✕</button>
            </div>
            <div class="modal-body">
                <p>A continuación se muestra la información encontrada para la matricula <?php echo $matricula; ?></p>
                
                <div class="modal-info-row">
                    <span class="modal-info-label">Circulo</span>
                    <span class="modal-info-value"><?php echo htmlspecialchars($circulo); ?></span>
                </div>
                <div class="modal-info-row">
                    <span class="modal-info-label">Estado</span>
                    <span class="modal-info-value"><?php echo htmlspecialchars($estado); ?></span>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-modal btn-primary" onclick="agregarAlCarrito()">Agregar al Carrito</button>
                <button class="btn-modal btn-secondary" onclick="window.location.href='index.php'">Cancelar</button>
            </div>
        </div>
    </div>

    <!-- PANTALLA DE CARGA (LOADING) -->
    <div id="loading-overlay" class="loading-overlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <p class="loading-text">Estamos procesando tu Petición, esto podría tomar algunos segundos</p>
            <p class="loading-subtext">¡Te Recomendamos no cerrar la ventana del navegador!</p>
        </div>
    </div>

    <script>
        function agregarAlCarrito() {
            const matricula = '<?php echo $matricula; ?>';
            const oficina = '<?php echo htmlspecialchars($oficina_raw); ?>';

            // 1. Mostrar la pantalla de carga
            const overlay = document.getElementById('loading-overlay');
            overlay.classList.add('active');

            // 2. Esperar 1 segundo (1000 ms) y redirigir
            setTimeout(function() {
                window.location.href = 'paso1.php?matricula=' + encodeURIComponent(matricula) + 
                                       '&oficina=' + encodeURIComponent(oficina);
            }, 1000);
        }
    </script>
</body>
</html>