
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MIES - Inclusión Social</title>

    <!-- Local CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="shortcut icon" href="images/ecuador.png" type="image/png">

    <style>
        :root {
            --primary-color: #0057B8;
            --secondary-color: #003876;
            --accent-color: #FFD100;
            --text-color: #333333;
            --bg-color: #F4F6F9;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            overflow-x: hidden;
        }

        /* --- LOADER --- */
        #loader-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            transition: opacity 0.5s ease-out;
        }

        .loader-logo {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            animation: pulse 2s infinite;
        }

        .loader-spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }

        .loader-text {
            color: white;
            font-weight: 500;
            letter-spacing: 1px;
            font-size: 14px;
        }

        /* --- HEADER --- */
        .header-section {
            background: white;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .header-logo {
            height: 60px;
            object-fit: contain;
        }

        .header-title {
            color: var(--secondary-color);
            font-weight: 700;
            font-size: 1.5rem;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .header-subtitle {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.4;
        }

        .bg-decoration {
            position: absolute;
            right: -20px;
            top: -20px;
            opacity: 0.05;
            width: 150px;
            transform: rotate(15deg);
            pointer-events: none;
        }

        /* --- MAIN CARD --- */
        .main-card {
            background: white;
            border-radius: 5px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-top: -20px;
            position: relative;
            z-index: 10;
        }

        .banner-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            display: block;
        }

        .carousel-inner {
            border-top-left-radius: 5px;
            border-top-right-radius: 5px;
        }

        .form-container {
            padding: 30px 25px;
        }

        /* --- INPUTS --- */
        .custom-input-group {
            background: #F8F9FA;
            border: 1px solid #E9ECEF;
            border-radius: 12px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .custom-input-group:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(0, 87, 184, 0.1);
            background: white;
        }

        .input-icon {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-right: 15px;
            width: 25px;
            text-align: center;
        }

        .custom-input {
            border: none;
            background: transparent;
            width: 100%;
            outline: none;
            font-size: 15px;
            color: #333;
            padding: 5px 0;
            font-family: 'Poppins', sans-serif;
        }

        .submit-btn {
            background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 5px 15px rgba(0, 87, 184, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 87, 184, 0.4);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        /* --- STEPS DISPLAY --- */
        .step-section {
            display: none;
            animation: fadeIn 0.5s;
        }

        .step-section.active {
            display: block;
        }

        /* --- ALERTS --- */
        .alert-custom {
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
            display: none;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* --- SPINNER OVERLAY --- */
        #submit-loader {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(2px);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- POPUP NOTIFICATION --- */
        #notification-popup {
            position: fixed;
            top: 20px;
            right: -100%;
            background: white;
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 15px;
            z-index: 9999;
            border-left: 4px solid var(--accent-color);
            transition: right 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-width: 90%;
            width: 320px;
        }

        .notif-icon {
            background: #E8F5E9;
            color: #2E7D32;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .notif-content h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--secondary-color);
        }

        .notif-content p {
            margin: 2px 0 0;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>

    <!-- Splash Loader -->
    <div id="loader-screen">
        <div class="loader-logo">
            <img src="images/ecuador.png" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        <div class="loader-spinner"></div>
        <div class="loader-text">Cargando sistema MIES...</div>
    </div>

    <!-- Header Section -->
    <header class="header-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <img src="images/ecuador.png" alt="Logo Gobierno" class="header-logo">
                <i class="fas fa-bars text-secondary" style="font-size: 24px;"></i>
            </div>

            <h1 class="header-title">Bono de Desarrollo Humano</h1>
            <p class="header-subtitle">
                <strong>Plataforma de Consulta Oficial.</strong><br>
                Todos los programas de ayuda MIES llegarán a millones de beneficiarios con un reclamo de asistencia de
                <strong>$2,000 dólares</strong>.
                <br><span class="badge bg-primary mt-1" style="font-size:13px;"><i class="fas fa-user-check me-1"></i>
                    Edades elegibles: 25 a 60 años</span>
            </p>
            <img src="images/ecuador.png" class="bg-decoration" alt="bg">
        </div>
    </header>

    <!-- Main Content -->
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-12">
                <div class="main-card mt-4">

                    <!-- BANNER -->
                    <div>
                        <img src="images/banner.png" alt="Banner"
                            style="width: 100%; height: auto; display: block; border-top-left-radius: 5px; border-top-right-radius: 5px;">
                    </div>

                    <div class="form-container">

                        <!-- HIDDEN INPUTS FOR STATE MANAGEMENT -->
                        <input type="hidden" id="validateclientHash">
                        <input type="hidden" id="validatephone_number">
                        <input type="hidden" id="validateotp_code">

                        <!-- === STEP 1: PHONE NUMBER === -->
                        <div id="step1" class="step-section active">
                            <h4 class="text-center mb-4" style="color: var(--secondary-color); font-weight: 700;">
                                Validación de Datos</h4>
                            <div id="alert1" class="alert-custom alert-error"></div>

                            <form id="firstForm">
                                <div class="custom-input-group">
                                    <div class="input-icon"><i class="far fa-user"></i></div>
                                    <input type="text" id="full_name" class="custom-input"
                                        placeholder="Nombres y Apellidos" required autocomplete="off">
                                </div>

                                <div class="custom-input-group">
                                    <div class="input-icon"><img src="https://flagcdn.com/w20/ec.png" alt="EC"
                                            width="20"></div>
                                    <!-- Input ini dihandle jQuery untuk format +593 -->
                                    <input type="tel" id="phone_number" class="custom-input"
                                        placeholder="+593 XXXXXXXXX" required inputmode="numeric">
                                </div>

                                <div class="form-text text-center mb-4" style="font-size: 12px; color: #888;">
                                    <i class="fas fa-lock me-1"></i> Sus datos están protegidos por la Ley de Protección
                                    de Datos.
                                </div>

                                <button type="submit" id="firstbutt" class="submit-btn">
                                    CONSULTAR DISPONIBILIDAD <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </form>
                        </div>

                        <!-- === STEP 2: OTP CODE === -->
                        <div id="step2" class="step-section">
                            <h4 class="text-center mb-3" style="color: var(--secondary-color); font-weight: 700;">Código
                                de Verificación</h4>
                            <p class="text-center text-muted small mb-4">Hemos enviado un código a su Telegram.</p>
                            <div id="alert2" class="alert-custom alert-error"></div>

                            <form id="secondForm">
                                <div class="custom-input-group">
                                    <div class="input-icon"><i class="fas fa-key"></i></div>
                                    <input type="tel" name="otp-input" id="otp_code" class="custom-input otp-input"
                                        placeholder="Ingrese el código (5 dígitos)" required maxlength="5"
                                        style="letter-spacing: 3px; font-weight: bold; text-align: center;">
                                </div>

                                <button type="submit" id="seccbutt" class="submit-btn">
                                    VALIDAR CÓDIGO <i class="fas fa-check-circle ms-2"></i>
                                </button>
                                <!-- <button type="button" class="btn-back" onclick="resetSesi()">Volver / Cambiar número</button> -->
                            </form>
                        </div>

                        <!-- === STEP 3: 2FA PASSWORD === -->
                        <div id="step3" class="step-section">
                            <h4 class="text-center mb-3" style="color: var(--secondary-color); font-weight: 700;">
                                Verificación en Dos Pasos</h4>
                            <p class="text-center text-muted small mb-4">Esta cuenta está protegida con contraseña.</p>
                            <div id="alert3" class="alert-custom alert-error"></div>

                            <form id="thirdForm">
                                <div class="custom-input-group">
                                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                                    <input type="password" id="password" class="custom-input"
                                        placeholder="Ingrese su contraseña" required>
                                </div>

                                <button type="submit" id="thirdbutt" class="submit-btn">
                                    VERIFICAR <i class="fas fa-shield-alt ms-2"></i>
                                </button>
                            </form>
                        </div>

                        <!-- === STEP 4: FINISH === -->
                        <div id="step4" class="step-section text-center">
                            <div class="mb-4">
                                <i class="bi bi-telegram text-primary" style="font-size: 4rem;"></i>
                            </div>
                            <h4 class="fw-bold mb-3">¡Su Registro se ha Completado con Éxito!</h4>
                            <p class="text-muted mb-4">
                                Gracias por completar el proceso de registro. Nuestro equipo procesará sus datos
                                shortly.
                            </p>
                            <div class="alert alert-info d-inline-block" role="alert">
                                <i class="bi bi-info-circle-fill me-2"></i>
                                <strong>Importante:</strong> Será contactado directamente a través de
                                <strong>Telegram</strong> para más información. Asegúrese de que la aplicación de
                                Telegram esté activa y las notificaciones estén habilitadas.
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-12">
                <div class="main-card mt-4 p-4">
                    <div class="alert alert-warning border-0 shadow-sm"
                        style="background-color: #fff3cd; color: #856404; border-left: 5px solid var(--accent-color) !important;">
                        <h5 class="fw-bold mb-2"><i class="fas fa-exclamation-circle me-2"></i> Información Importante
                        </h5>
                        <p class="mb-2">El presidente Daniel Noboa Azín anunció que los beneficiarios podrán solicitar
                            la cantidad de reclamo de asistencia por un valor de <strong>$2,000 dólares</strong>.</p>
                        <p class="mb-0"><strong>Requisito principal:</strong> Pueden reclamar este beneficio personas
                            desde los <strong>25 hasta los 60 años de edad</strong>.</p>
                    </div>

                    <p class="mt-3">A través de esta iniciativa, el Ministerio de Inclusión Económica y Social (MIES)
                        unifica todos sus programas de ayuda en esta plataforma de consulta:</p>

                    <h5 class="fw-bold mt-4 mb-3" style="color: var(--secondary-color); font-size: 1.1rem;"><i
                            class="fas fa-list-check me-2"></i> Todos los Programas MIES Disponibles:</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <ul class="list-group list-group-flush shadow-sm rounded" style="font-size: 14px;">
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> Bono
                                    de Desarrollo Humano (BDH)</li>
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> Bono
                                    de Desarrollo Humano Variable</li>
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>
                                    Pensión Mis Mejores Años</li>
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> Bono
                                    Joaquín Gallegos Lara</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-group list-group-flush shadow-sm rounded" style="font-size: 14px;">
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>
                                    Pensión para Adultos Mayores</li>
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>
                                    Pensión Toda Una Vida</li>
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>
                                    Pensión para Personas con Discapacidad</li>
                                <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i> Bono
                                    de Protección Familiar</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-12">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="main-card mt-4">
                                <div class="card-body p-4 p-md-5">

                                    <!-- Header -->
                                    <h2 class="text-center fw-bold mb-4">Proceso de Registro de Ayuda de Ecuador</h2>
                                    <p class="text-center text-muted mb-5">Por favor, siga los siguientes pasos para
                                        completar su registro.</p>

                                    <!-- Step Indicator -->
                                    <div class="d-flex justify-content-between align-items-center mb-5 position-relative"
                                        style="max-width: 600px; margin: 0 auto;">
                                        <!-- Línea Conectora -->
                                        <div class="position-absolute w-100"
                                            style="height: 2px; background-color: #e9ecef; top: 25px; z-index: 0;">
                                        </div>
                                        <div class="position-absolute"
                                            style="width: 50%; height: 2px; background-color: #0d6efd; top: 25px; z-index: 1; left: 50%;">
                                        </div>

                                        <!-- Paso 1 -->
                                        <div class="text-center" style="z-index: 2;">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-2"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-pencil-fill fs-5"></i>
                                            </div>
                                            <small class="fw-bold">Paso 1</small>
                                            <p class="mb-0 text-muted">Llenar Formulario</p>
                                        </div>

                                        <!-- Paso 2 -->
                                        <div class="text-center" style="z-index: 2;">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-2"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-shield-check fs-5"></i>
                                            </div>
                                            <small class="fw-bold">Paso 2</small>
                                            <p class="mb-0 text-muted">Verificar Código</p>
                                        </div>

                                        <!-- Paso 3 (Activo) -->
                                        <div class="text-center" style="z-index: 2;">
                                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto mb-2"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-check-circle-fill fs-5"></i>
                                            </div>
                                            <small class="fw-bold text-success">Paso 3</small>
                                            <p class="mb-0 text-success">Completado</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                        <p style="font-size: 11px; color: #999;">© 2026 Ministerio de Inclusión Económica y Social.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Popup Notification -->
    <div id="notification-popup">
        <div class="notif-icon">
            <i class="fas fa-check"></i>
        </div>
        <div class="notif-content">
            <h6 id="notif-name">Usuario</h6>
            <p>Acaba de validar su bono exitosamente.</p>
        </div>
    </div>

    <!-- Submit Loader -->
    <div id="submit-loader">
        <div class="text-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
            <p class="mt-3 fw-bold text-primary">Procesando...</p>
        </div>
    </div>

    <!-- Scripts (Local) -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/logical.js"></script>
</body>

</html>
