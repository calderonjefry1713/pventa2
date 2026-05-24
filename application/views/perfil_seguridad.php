<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Seguridad - PVENTA2</title>
    <link rel="stylesheet" href="<?php echo base_url('css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('css/font-awesome/css/font-awesome.min.css'); ?>">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }

        .profile-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .profile-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .profile-header h2 {
            margin: 0;
            font-size: 28px;
        }

        .profile-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }

        .profile-body {
            padding: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }

        .section-title i {
            color: #667eea;
            font-size: 24px;
        }

        .security-item {
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .security-item-content h4 {
            margin: 0 0 5px 0;
            color: #333;
        }

        .security-item-content p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .status-enabled {
            background: #d4edda;
            color: #155724;
        }

        .status-disabled {
            background: #f8d7da;
            color: #721c24;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #1565c0;
            font-size: 14px;
            line-height: 1.6;
        }

        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            color: #856404;
            font-size: 14px;
            line-height: 1.6;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .profile-body {
                padding: 20px;
            }

            .security-item {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn {
                width: 100%;
                text-align: center;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <a href="javascript:history.back();" class="back-link">
            ← Volver
        </a>

        <div class="profile-card">
            <div class="profile-header">
                <h2>🔒 Seguridad</h2>
                <p>Administra la seguridad de tu cuenta PVENTA2</p>
            </div>

            <div class="profile-body">
                <!-- INFO -->
                <div class="info-box">
                    <strong>ℹ️ Protege tu cuenta:</strong> La autenticación de dos factores (2FA) añade una capa adicional de seguridad requiriendo un código además de tu contraseña.
                </div>

                <!-- SECCIÓN: Google Authenticator -->
                <div class="section-title">
                    <i class="fa fa-shield"></i>
                    Google Authenticator
                </div>

                <?php if (isset($tiene_2fa) && $tiene_2fa): ?>
                    <!-- 2FA HABILITADO -->
                    <div class="security-item">
                        <div class="security-item-content">
                            <h4>🔐 Google Authenticator</h4>
                            <p>Tu cuenta está protegida con autenticación de dos factores</p>
                            <span class="status-badge status-enabled">✓ HABILITADO</span>
                        </div>
                        <div>
                            <button class="btn btn-secondary" onclick="verCodigosBackup();">
                                📋 Ver Códigos Backup
                            </button>
                            <button class="btn btn-danger" onclick="deshabilitarDue2FA();" style="margin-left: 10px;">
                                🔓 Deshabilitar
                            </button>
                        </div>
                    </div>

                    <div class="warning-box">
                        ⚠️ <strong>Importante:</strong> Si cambias de teléfono, tendrás que regenerar 2FA. Los códigos de backup son tu forma de acceder si pierdes el autenticador.
                    </div>

                <?php else: ?>
                    <!-- 2FA DESHABILITADO -->
                    <div class="security-item">
                        <div class="security-item-content">
                            <h4>📱 Google Authenticator</h4>
                            <p>Protege tu cuenta escaneando un código QR con tu teléfono</p>
                            <span class="status-badge status-disabled">✗ DESHABILITADO</span>
                        </div>
                        <div>
                            <button class="btn btn-primary" onclick="habilitarDue2FA();">
                                🔐 Habilitar 2FA
                            </button>
                        </div>
                    </div>

                    <div class="info-box">
                        <strong>✓ Pasos:</strong><br>
                        1. Descarga Google Authenticator en tu teléfono<br>
                        2. Haz clic en "Habilitar 2FA"<br>
                        3. Escanea el código QR con tu teléfono<br>
                        4. Ingresa el código de 6 dígitos<br>
                        5. Guarda los códigos de backup
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('js/jquery-3.3.1.min.js'); ?>"></script>
    <script>
        function habilitarDue2FA() {
            window.location.href = '<?php echo base_url('TwoFactorAuth/setup'); ?>';
        }

        function verCodigosBackup() {
            window.location.href = '<?php echo base_url('TwoFactorAuth/view_backup_codes'); ?>';
        }

        function deshabilitarDue2FA() {
            const password = prompt('Ingresa tu contraseña para confirmar:');
            
            if (!password) {
                alert('Operación cancelada');
                return;
            }

            $.ajax({
                url: '<?php echo base_url('TwoFactorAuth/disable'); ?>',
                type: 'POST',
                data: { password: password },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert('2FA deshabilitado correctamente');
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error de conexión');
                }
            });
        }
    </script>
</body>
</html>
