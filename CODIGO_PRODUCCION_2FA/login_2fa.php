<?php
/**
 * ARCHIVO: application/views/login_2fa.php
 * FECHA: 4 de Febrero de 2026
 * 
 * Vista para validación de 2FA
 * Mostrar formulario donde usuario ingresa código
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar 2FA - PVENTA2</title>
    <link rel="stylesheet" href="<?php echo base_url('css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('css/login.css'); ?>">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .login-box {
            width: 400px;
        }
        
        .login-box-body {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h2 {
            color: #333;
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        
        .logo p {
            color: #666;
            margin: 5px 0 0 0;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            border: 2px solid #e0e0e0;
            padding: 12px 15px;
            width: 100%;
            border-radius: 4px;
            font-size: 16px;
            transition: all 0.3s ease;
            letter-spacing: 2px;
            text-align: center;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 15px;
            width: 100%;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .error {
            color: #d9534f;
            padding: 12px 15px;
            background: #f2dede;
            border: 1px solid #ebccd1;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        
        .info {
            color: #31708f;
            padding: 12px 15px;
            background: #d9edf7;
            border: 1px solid #bce8f1;
            border-radius: 4px;
            margin-bottom: 15px;
            font-size: 14px;
            line-height: 1.5;
        }
        
        .info strong {
            display: block;
            margin-bottom: 5px;
        }
        
        .info p {
            margin: 0;
        }
        
        .form-text {
            color: #999;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .divider {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #e0e0e0;
        }
        
        .footer-links {
            text-align: center;
            margin-top: 15px;
            font-size: 13px;
        }
        
        .footer-links a {
            color: #667eea;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .loading-spinner {
            display: none;
            text-align: center;
            padding: 10px;
        }
        
        .loading-spinner.active {
            display: block;
        }
        
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <div class="login-box">
        <div class="login-box-body">
            <!-- Logo -->
            <div class="logo">
                <h2>🔐 PVENTA2</h2>
                <p>Validación en dos pasos</p>
            </div>

            <!-- Errores -->
            <?php if (isset($error) && !empty($error)): ?>
                <div class="error">
                    <strong>⚠️ Error:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Mensajes de éxito -->
            <?php if (isset($mensaje_exito)): ?>
                <div class="info">
                    <strong>✓ Éxito</strong>
                    <p><?php echo htmlspecialchars($mensaje_exito); ?></p>
                </div>
            <?php endif; ?>

            <!-- Información -->
            <div class="info">
                <strong>📱 Paso 2 de 2</strong>
                <p>Ingresa el código de 6 dígitos que recibiste por SMS o Email. 
                El código expira en 5 minutos.</p>
            </div>

            <!-- Formulario -->
            <form method="POST" action="<?php echo base_url('Login/validar2fa'); ?>" id="form2fa">
                <div class="form-group">
                    <label for="token">Código de 6 dígitos:</label>
                    <input 
                        type="text" 
                        id="token"
                        name="token" 
                        class="form-control"
                        placeholder="000000"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        inputmode="numeric"
                        required
                        autofocus>
                    <small class="form-text">Solo números (0-9)</small>
                </div>

                <button type="submit" class="btn-login" id="btnSubmit">
                    ✓ Validar código
                </button>

                <div class="loading-spinner" id="loading">
                    <div class="spinner"></div>
                </div>
            </form>

            <hr class="divider">

            <!-- Enlaces -->
            <div class="footer-links">
                <a href="<?php echo base_url('Login'); ?>" style="margin-right: 15px;">
                    ← Volver a login
                </a>
                <br><br>
                <small style="color: #999;">
                    ¿No recibiste el código? 
                    <a href="<?php echo base_url('Login/reenviar2fa'); ?>">
                        Reenviarlo
                    </a>
                </small>
            </div>
        </div>
    </div>

    <script src="<?php echo base_url('js/jquery-2.1.3.min.js'); ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('token');
            const form = document.getElementById('form2fa');
            const btnSubmit = document.getElementById('btnSubmit');
            const loading = document.getElementById('loading');

            // Auto-enfocar campo
            input.focus();

            // Permitir solo números
            input.addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // Mostrar loading al hacer submit
            form.addEventListener('submit', function(e) {
                loading.classList.add('active');
                btnSubmit.disabled = true;
            });

            // Auto-submit si tiene 6 dígitos (opcional)
            input.addEventListener('input', function(e) {
                if (this.value.length === 6) {
                    // Descomentar la siguiente línea para auto-submit
                    // form.submit();
                }
            });
        });
    </script>

</body>
</html>
