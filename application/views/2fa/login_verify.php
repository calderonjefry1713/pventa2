<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar Identidad - PVENTA2</title>
    <link rel="stylesheet" href="<?php echo base_url('css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('css/login.css'); ?>">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .validate-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .validate-box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .validate-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .validate-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .validate-header p {
            margin: 10px 0 0 0;
            opacity: 0.95;
            font-size: 16px;
        }

        .validate-body {
            padding: 40px 30px;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #1565c0;
            line-height: 1.6;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab {
            padding: 12px 20px;
            border: none;
            background: none;
            color: #666;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tab:hover {
            color: #667eea;
        }

        .tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            font-family: monospace;
            letter-spacing: 2px;
            text-align: center;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.5);
        }

        .input-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
            font-family: Arial, sans-serif;
            text-align: center;
        }

        .timer {
            text-align: center;
            font-size: 12px;
            color: #ffc107;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .timer.warning {
            color: #dc3545;
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-logout {
            background: #dc3545;
            color: white;
            width: 100%;
        }

        .btn-logout:hover {
            background: #c82333;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 576px) {
            .validate-body {
                padding: 20px;
            }

            .validate-header {
                padding: 20px;
            }

            .validate-header h2 {
                font-size: 22px;
            }

            .tabs {
                flex-wrap: wrap;
            }

            .tab {
                padding: 10px 15px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="validate-container">
        <div class="validate-box">
            <div class="validate-header">
                <h2>🔐 Validar Identidad</h2>
                <p>Paso 2 de 2 - Autenticación</p>
            </div>

            <div class="validate-body">
                <div id="alert-container"></div>

                <div class="info-box">
                    <strong>📱 Paso Final:</strong> Ingresa el código de 6 dígitos que ves en Google Authenticator, o usa un código de respaldo.
                </div>

                <div class="timer" id="timer">
                    ⏱️ Código expira en: <span id="time-left">10:00</span>
                </div>

                <!-- TABS -->
                <div class="tabs">
                    <button class="tab active" data-tab="totp">
                        📱 Código TOTP
                    </button>
                    <button class="tab" data-tab="backup">
                        🆘 Código Backup (8 dígitos)
                    </button>
                </div>

                <!-- TAB 1: TOTP -->
                <div id="totp" class="tab-content active">
                    <form id="form-totp" onsubmit="validarCodigoTOTP(event)">
                        <div class="form-group">
                            <label for="codigo-totp">Código de 6 dígitos:</label>
                            <input type="text" 
                                   id="codigo-totp" 
                                   name="codigo" 
                                   placeholder="000000"
                                   maxlength="6" 
                                   required
                                   autocomplete="off"
                                   autofocus>
                            <div class="input-hint">
                                Este código cambia cada 30 segundos
                            </div>
                        </div>
                        <div class="button-group">
                            <button type="submit" class="btn btn-primary" id="btn-totp-verify">
                                ✓ Validar Código
                            </button>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: BACKUP -->
                <div id="backup" class="tab-content">
                    <form id="form-backup" onsubmit="validarCodigoBackup(event)">
                        <div class="form-group">
                            <label for="codigo-backup">Código de Contingencia (8 caracteres):</label>
                            <input type="text" 
                                   id="codigo-backup" 
                                   name="codigo" 
                                   placeholder="XXXXXXXX"
                                   maxlength="8" 
                                   required
                                   autocomplete="off"
                                   style="letter-spacing: 3px; font-size: 18px;">
                            <div class="input-hint">
                                Ej: ABC12345
                            </div>
                        </div>
                        <div class="button-group">
                            <button type="submit" class="btn btn-primary" id="btn-backup-verify">
                                ✓ Validar Backup
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Botón de logout -->
                <button type="button" class="btn btn-logout" style="margin-top: 20px;" onclick="logout();">
                    ← Volver a Login
                </button>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('js/jquery-3.3.1.min.js'); ?>"></script>
    <script>
        // Variables
        let timeLeftSeconds = 600; // 10 minutos
        let tokenTemp = '<?php echo htmlspecialchars($token); ?>';

        // Validar solo números en TOTP
        document.getElementById('codigo-totp').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });

        // Validar solo letras/números en Backup
        document.getElementById('codigo-backup').addEventListener('input', function(e) {
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 8);
        });

        // Cambiar tabs
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                const tabName = this.dataset.tab;
                
                document.querySelectorAll('.tab-content').forEach(el => 
                    el.classList.remove('active'));
                document.querySelectorAll('.tab').forEach(el => 
                    el.classList.remove('active'));

                document.getElementById(tabName).classList.add('active');
                this.classList.add('active');

                if (tabName === 'totp') {
                    document.getElementById('codigo-totp').focus();
                } else {
                    document.getElementById('codigo-backup').focus();
                }
            });
        });

        // Timer
        setInterval(function() {
            timeLeftSeconds--;
            if (timeLeftSeconds <= 0) {
                showAlert('error', 'Sesión expirada. <a href="<?php echo base_url('Login'); ?>">Vuelve a intentar</a>');
                document.getElementById('codigo-totp').disabled = true;
                document.getElementById('codigo-backup').disabled = true;
                document.getElementById('btn-totp-verify').disabled = true;
                document.getElementById('btn-backup-verify').disabled = true;
                return;
            }

            let mins = Math.floor(timeLeftSeconds / 60);
            let secs = timeLeftSeconds % 60;
            let display = mins + ':' + (secs < 10 ? '0' : '') + secs;
            
            document.getElementById('time-left').textContent = display;

            if (timeLeftSeconds < 60) {
                document.getElementById('timer').classList.add('warning');
            }
        }, 1000);

        // Validar código TOTP
        function validarCodigoTOTP(e) {
            e.preventDefault();

            const codigo = document.getElementById('codigo-totp').value;
            const btn = document.getElementById('btn-totp-verify');

            if (codigo.length !== 6) {
                showAlert('error', 'Por favor ingresa un código de 6 dígitos');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>Validando...';

            $.ajax({
                url: '<?php echo base_url('TwoFactorAuth/verify_login'); ?>',
                type: 'POST',
                data: {
                    token: tokenTemp,
                    codigo: codigo
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message + '<br>Redirigiendo...');
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1500);
                    } else {
                        showAlert('error', response.message);
                        btn.disabled = false;
                        btn.innerHTML = '✓ Validar Código';
                        document.getElementById('codigo-totp').value = '';
                        document.getElementById('codigo-totp').focus();
                    }
                },
                error: function() {
                    showAlert('error', 'Error de conexión. Intenta de nuevo.');
                    btn.disabled = false;
                    btn.innerHTML = '✓ Validar Código';
                }
            });
        }

        // Validar código de backup
        function validarCodigoBackup(e) {
            e.preventDefault();

            const codigo = document.getElementById('codigo-backup').value;
            const btn = document.getElementById('btn-backup-verify');

            if (codigo.length !== 8) {
                showAlert('error', 'Por favor ingresa un código de exactamente 8 caracteres');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>Validando...';

            $.ajax({
                url: '<?php echo base_url('TwoFactorAuth/verify_login'); ?>',
                type: 'POST',
                data: {
                    token: tokenTemp,
                    codigo: codigo
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        showAlert('success', response.message + '<br>Redirigiendo...');
                        setTimeout(() => {
                            window.location.href = response.redirect;
                        }, 1500);
                    } else {
                        showAlert('error', response.message);
                        btn.disabled = false;
                        btn.innerHTML = '✓ Validar Backup';
                        document.getElementById('codigo-backup').value = '';
                        document.getElementById('codigo-backup').focus();
                    }
                },
                error: function() {
                    showAlert('error', 'Error de conexión. Intenta de nuevo.');
                    btn.disabled = false;
                    btn.innerHTML = '✓ Validar Backup';
                }
            });
        }

        function showAlert(type, message) {
            const alertContainer = document.getElementById('alert-container');
            const alertClass = type === 'error' ? 'alert-danger' : 'alert-info';
            alertContainer.innerHTML = `<div class="alert ${alertClass}">${message}</div>`;
            alertContainer.scrollIntoView({ behavior: 'smooth' });
        }

        function logout() {
            window.location.href = '<?php echo base_url('Login'); ?>';
        }

        // Enfocar automáticamente
        document.getElementById('codigo-totp').focus();
    </script>
</body>
</html>
