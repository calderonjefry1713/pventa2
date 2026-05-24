<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Habilitar Google Authenticator - PVENTA2</title>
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

        .setup-container {
            width: 100%;
            max-width: 600px;
            padding: 20px;
        }

        .setup-box {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .setup-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .setup-header h2 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .setup-header p {
            margin: 10px 0 0 0;
            opacity: 0.95;
            font-size: 14px;
        }

        .setup-body {
            padding: 30px;
        }

        .step {
            margin-bottom: 30px;
        }

        .step-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .step-number {
            background: #667eea;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-weight: bold;
        }

        .qr-code {
            text-align: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px dashed #ddd;
            margin: 15px 0;
        }

        .qr-code img {
            max-width: 250px;
            height: auto;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
            font-size: 14px;
            color: #1565c0;
        }

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
            font-size: 14px;
            color: #856404;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            font-family: monospace;
            letter-spacing: 2px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 5px rgba(102, 126, 234, 0.5);
        }

        .secret-code {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 4px;
            word-break: break-all;
            font-family: monospace;
            font-size: 14px;
            border: 1px solid #ddd;
            user-select: all;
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

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-loading {
            opacity: 0.6;
            cursor: not-allowed;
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

        .alert {
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 8px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            text-align: center;
        }

        .modal h3 {
            color: #28a745;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .backup-codes-display {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
            text-align: left;
            max-height: 300px;
            overflow-y: auto;
        }

        .backup-code {
            font-family: monospace;
            padding: 8px;
            border-bottom: 1px solid #ddd;
            background: white;
            margin: 5px 0;
            border-radius: 3px;
        }

        .backup-code:last-child {
            border-bottom: none;
        }

        @media (max-width: 576px) {
            .setup-body {
                padding: 20px;
            }

            .setup-header {
                padding: 20px;
            }

            .setup-header h2 {
                font-size: 22px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-box">
            <div class="setup-header">
                <h2>🔐 Google Authenticator</h2>
                <p>Asegura tu cuenta con autenticación de dos factores</p>
            </div>

            <div class="setup-body">
                <div id="alert-container"></div>

                <!-- PASO 1: Descarga la App -->
                <div class="step">
                    <div class="step-title">
                        <div class="step-number">1</div>
                        Descarga la aplicación
                    </div>
                    <div class="info-box">
                        <strong>Descarga una de estas aplicaciones en tu teléfono:</strong><br>
                        • <strong>Google Authenticator</strong> (iOS/Android)<br>
                        • <strong>Microsoft Authenticator</strong> (iOS/Android)<br>
                        • <strong>Authy</strong> (iOS/Android)<br>
                        • <strong>FreeOTP</strong> (iOS/Android)
                    </div>
                </div>

                <!-- PASO 2: Escanear QR -->
                <div class="step">
                    <div class="step-title">
                        <div class="step-number">2</div>
                        Escanea este código QR
                    </div>
                    <div class="qr-code">
                        <img src="<?php echo htmlspecialchars($qr_url_alt); ?>" 
                             alt="Código QR - Google Authenticator"
                             title="Escanea este código con tu teléfono">
                    </div>
                    <div class="warning-box">
                        ⚠️ Si no puedes escanear, puedes ingresar el código manual:
                    </div>
                    <div class="secret-code" id="secret-code">
                        <?php echo htmlspecialchars($secret); ?>
                    </div>
                </div>

                <!-- PASO 3: Validar código -->
                <div class="step">
                    <div class="step-title">
                        <div class="step-number">3</div>
                        Ingresa el código de 6 dígitos
                    </div>
                    <form id="form-verify">
                        <div class="form-group">
                            <label for="codigo">Código de 6 dígitos:</label>
                            <input type="text" 
                                   id="codigo" 
                                   name="codigo" 
                                   placeholder="000000"
                                   maxlength="6" 
                                   pattern="[0-9]{6}"
                                   required
                                   autocomplete="off">
                        </div>
                        <input type="hidden" id="secret" name="secret" value="<?php echo htmlspecialchars($secret); ?>">
                        <div class="button-group">
                            <button type="submit" class="btn btn-primary" id="btn-verify">
                                ✓ Validar
                            </button>
                            <button type="button" class="btn btn-secondary" onclick="history.back();">
                                ✕ Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de éxito con códigos de backup -->
    <div id="success-modal" class="modal-overlay">
        <div class="modal">
            <h3>✅ ¡Google Authenticator Habilitado!</h3>
            <p>Tu cuenta está protegida con autenticación de dos factores.</p>
            
            <div style="text-align: left; margin: 20px 0;">
                <strong>📋 Códigos de contingencia (Backup Codes):</strong>
                <p style="font-size: 12px; color: #666; margin: 10px 0;">
                    Guarda estos códigos en un lugar seguro. Puedes usarlos si pierdes acceso a tu autenticador.
                </p>
                <div class="backup-codes-display" id="backup-codes"></div>
            </div>

            <button class="btn btn-primary" onclick="downloadBackupCodes();" style="width: 100%;">
                📥 Descargar Códigos
            </button>
            <button class="btn btn-secondary" onclick="printBackupCodes();" style="width: 100%; margin-top: 10px;">
                🖨️ Imprimir Códigos
            </button>
            <button class="btn btn-primary" onclick="completeSetup();" style="width: 100%; margin-top: 10px;">
                Continuar a PVENTA2
            </button>
        </div>
    </div>

    <script src="<?php echo base_url('js/jquery-3.3.1.min.js'); ?>"></script>
    <script>
        // Validar que solo se ingresen números
        document.getElementById('codigo').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });

        // Enviar validación AJAX
        document.getElementById('form-verify').addEventListener('submit', function(e) {
            e.preventDefault();

            const codigo = document.getElementById('codigo').value;
            const secret = document.getElementById('secret').value;
            const btn = document.getElementById('btn-verify');

            if (codigo.length !== 6) {
                showAlert('error', 'Por favor ingresa un código de 6 dígitos');
                return;
            }

            // Mostrar estado de carga
            btn.classList.add('btn-loading');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>Validando...';

            // Enviar AJAX
            $.ajax({
                url: '<?php echo base_url('TwoFactorAuth/verify_setup'); ?>',
                type: 'POST',
                data: {
                    codigo: codigo,
                    secret: secret
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Mostrar códigos de backup
                        if (response.backup_codes && response.backup_codes.length > 0) {
                            const html = response.backup_codes
                                .map(code => `<div class="backup-code">${code}</div>`)
                                .join('');
                            document.getElementById('backup-codes').innerHTML = html;
                        }
                        document.getElementById('success-modal').classList.add('show');
                    } else {
                        showAlert('error', response.message || 'Error en validación');
                        btn.classList.remove('btn-loading');
                        btn.disabled = false;
                        btn.innerHTML = '✓ Validar';
                    }
                },
                error: function() {
                    showAlert('error', 'Error de conexión. Intenta de nuevo.');
                    btn.classList.remove('btn-loading');
                    btn.disabled = false;
                    btn.innerHTML = '✓ Validar';
                }
            });
        });

        function showAlert(type, message) {
            const alertContainer = document.getElementById('alert-container');
            const alertClass = type === 'error' ? 'alert-danger' : 'alert-success';
            alertContainer.innerHTML = `<div class="alert ${alertClass}">${message}</div>`;
            alertContainer.scrollIntoView({ behavior: 'smooth' });
        }

        function downloadBackupCodes() {
            const codes = Array.from(document.querySelectorAll('.backup-code'))
                .map(el => el.textContent)
                .join('\n');
            
            const element = document.createElement('a');
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(codes));
            element.setAttribute('download', 'pventa2_backup_codes.txt');
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }

        function printBackupCodes() {
            const printWindow = window.open('', '', 'width=600,height=400');
            const codes = Array.from(document.querySelectorAll('.backup-code'))
                .map(el => `<p style="font-family: monospace;">${el.textContent}</p>`)
                .join('');
            
            printWindow.document.write(`
                <html>
                <head>
                    <title>Códigos de Backup - PVENTA2</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { text-align: center; }
                        p { margin: 5px 0; }
                    </style>
                </head>
                <body>
                    <h1>PVENTA2 - Códigos de Contingencia</h1>
                    <p><strong>Guarda estos códigos en un lugar seguro</strong></p>
                    ${codes}
                    <p style="margin-top: 20px; font-size: 12px; color: #666;">
                        Impreso: ${new Date().toLocaleString()}
                    </p>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        }

        function completeSetup() {
            window.location.href = '<?php echo base_url('Principal'); ?>';
        }
    </script>
</body>
</html>
