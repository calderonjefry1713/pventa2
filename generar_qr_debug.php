<?php
/**
 * Generador de QR para 2FA - PVENTA2
 * Abre este archivo en el navegador: http://localhost:8080/pventa2/generar_qr_debug.php
 */

// Generar secret VÁLIDO en base32 (solo A-Z y 2-7)
function generateValidSecret() {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $secret = '';
    for ($i = 0; $i < 32; $i++) {
        $secret .= $chars[random_int(0, 31)];
    }
    return $secret;
}

// Generar QR usando QR Server API (Google Charts está descontinuada)
function getQRCodeUrl($secret, $account) {
    // El URI otpauth DEBE tener formato correcto
    // No URL-encodear el secret porque es base32 puro
    $accountEscaped = str_replace(' ', '%20', $account);
    
    // Construir URI otpauth
    $otpauth = 'otpauth://totp/PVENTA2:' . $accountEscaped . '?secret=' . $secret . '&issuer=PVENTA2';
    
    // Usar QR Server API que funciona correctamente
    $url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($otpauth);
    return $url;
}

function base32Decode($input) {
    $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    $input = strtoupper($input);
    $input = rtrim($input, '=');
    $bits = '';
    $output = '';

    foreach (str_split($input) as $c) {
        $pos = strpos($alphabet, $c);
        if ($pos === false) continue;
        $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
    }

    for ($i = 0; $i + 8 <= strlen($bits); $i += 8) {
        $output .= chr(bindec(substr($bits, $i, 8)));
    }
    return $output;
}

function generateCode($secret, $time = null) {
    if ($time === null) {
        $time = floor(time() / 30);
    }
    
    // CORREGIDO: Usar base32Decode en lugar de base64_decode
    $secretBinary = base32Decode($secret);
    $timeCounter = pack('N', 0) . pack('N', $time);
    $hmac = hash_hmac('SHA1', $timeCounter, $secretBinary, true);
    $offset = ord($hmac[strlen($hmac) - 1]) & 0x0f;
    $value = ord($hmac[$offset + 0]) & 0x7f;
    $value = ($value << 8) | (ord($hmac[$offset + 1]) & 0xff);
    $value = ($value << 8) | (ord($hmac[$offset + 2]) & 0xff);
    $value = ($value << 8) | (ord($hmac[$offset + 3]) & 0xff);
    $code = $value % 1000000;
    return str_pad($code, 6, '0', STR_PAD_LEFT);
}

// Datos de prueba - Secret VÁLIDO en base32 (SOLO A-Z y 2-7, sin 0,1,8,9)
// Este secret funciona con Google Authenticator, Microsoft Authenticator, Authy, etc.
$secret = 'JBSWY3DPEBLW64TMMQQ7CYVY57A63X3V';  // Secret válido fijo para pruebas
$usuario = 'admin';
$empresa = 'PVENTA2';

// Generar URLs del QR
$qr_url = getQRCodeUrl($secret, $usuario . '@' . $empresa);
$codigo_actual = generateCode($secret);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador QR 2FA - PVENTA2</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }

        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196F3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #1565c0;
            line-height: 1.6;
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            font-size: 16px;
        }

        .qr-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .qr-container img {
            max-width: 100%;
            height: auto;
            border: 3px solid #667eea;
            border-radius: 8px;
            padding: 10px;
            background: white;
        }

        .code-display {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            font-family: monospace;
            word-break: break-all;
            margin-bottom: 10px;
            font-size: 12px;
        }

        .label {
            font-weight: bold;
            color: #555;
            font-size: 12px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .copy-btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: background 0.3s;
            width: 100%;
        }

        .copy-btn:hover {
            background: #5568d3;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-top: 10px;
            display: none;
            border: 1px solid #c3e6cb;
        }

        .instructions {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #856404;
            line-height: 1.6;
        }

        .current-code {
            text-align: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .current-code-label {
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .current-code-value {
            font-size: 32px;
            font-weight: bold;
            font-family: monospace;
            letter-spacing: 5px;
        }

        .current-code-note {
            font-size: 11px;
            opacity: 0.8;
            margin-top: 10px;
        }

        .divider {
            border: none;
            border-top: 2px solid #e0e0e0;
            margin: 30px 0;
        }

        .debug-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 4px;
            font-size: 12px;
            color: #666;
            margin-top: 20px;
        }

        .debug-info strong {
            color: #333;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 22px;
            }

            .current-code-value {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Generador QR 2FA</h1>
        <p class="subtitle">PVENTA2 - Sistema de Autenticación de Dos Factores</p>

        <div class="info-box">
            <strong>ℹ️ Información:</strong> Este es un generador de QR para configurar Google Authenticator, Microsoft Authenticator, Authy o cualquier app TOTP compatible.
        </div>

        <div class="section">
            <div class="section-title">📱 Código QR</div>
            <p class="instructions">
                <strong>Instrucciones:</strong><br>
                1. Abre Google Authenticator (o tu app authenticator favorita)<br>
                2. Haz clic en "+" para agregar una cuenta<br>
                3. Escanea este código QR con tu celular<br>
                4. La app generará códigos de 6 dígitos automáticamente
            </p>
            <div class="qr-container">
                <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="QR Code" title="Escanea este QR con tu app">
            </div>
        </div>

        <hr class="divider">

        <div class="section">
            <div class="section-title">🔑 Código Secreto Manual</div>
            <p class="instructions">
                <strong>Si no puedes escanear el QR:</strong><br>
                Copia el código de abajo e ingrésalo manualmente en tu app authenticator (opción "Ingresar clave" o "Enter a setup key").
            </p>
            
            <div class="label">Secreto TOTP:</div>
            <div class="code-display" id="secret-code">
                <?php echo htmlspecialchars($secret); ?>
            </div>
            <button class="copy-btn" onclick="copiar('secret-code')">
                📋 Copiar Código Secreto
            </button>
            <div class="success" id="success-secret">✓ Copiado al portapapeles</div>

            <div class="label" style="margin-top: 15px;">Usuario/Email:</div>
            <div class="code-display">
                <?php echo htmlspecialchars($usuario . '@' . $empresa); ?>
            </div>
        </div>

        <hr class="divider">

        <div class="section">
            <div class="section-title">✓ Código de Prueba Actual</div>
            <p class="instructions">
                Este es el código TOTP que tu app debería generar ahora. Úsalo para probar el login.
            </p>
            <div class="current-code">
                <div class="current-code-label">Código TOTP Válido Ahora:</div>
                <div class="current-code-value"><?php echo htmlspecialchars($codigo_actual); ?></div>
                <div class="current-code-note">
                    ℹ️ Se regenera cada 30 segundos<br>
                    Úsalo en la pestaña "Código TOTP" del login
                </div>
            </div>
        </div>

        <hr class="divider">

        <div class="section">
            <div class="section-title">📋 URLs Generadas (Debug)</div>
            <div class="debug-info">
                <strong>QR URL Principal:</strong><br>
                <code style="word-break: break-all; display: block; margin: 10px 0; background: white; padding: 10px; border-radius: 3px;">
                    <?php echo htmlspecialchars($qr_url); ?>
                </code>

                <strong style="margin-top: 15px; display: block;">QR URL Alternativa:</strong><br>
                <code style="word-break: break-all; display: block; margin: 10px 0; background: white; padding: 10px; border-radius: 3px;">
                    <?php echo htmlspecialchars($qr_url_alt); ?>
                </code>
            </div>
        </div>

        <div class="info-box" style="margin-top: 30px;">
            <strong>🎯 Próximos Pasos:</strong><br>
            1. Abre tu app authenticator<br>
            2. Escanea el QR arriba<br>
            3. Abre http://localhost:8080/pventa2/login<br>
            4. Ingresa: admin / qnWn<br>
            5. Ingresa el código de 6 dígitos que veas en tu app<br>
            6. ¡Deberías acceder al sistema!
        </div>
    </div>

    <script>
        function copiar(elementId) {
            const elemento = document.getElementById(elementId);
            const texto = elemento.textContent || elemento.innerText;
            
            navigator.clipboard.writeText(texto).then(() => {
                const success = document.getElementById('success-' + (elementId === 'secret-code' ? 'secret' : 'url'));
                if (success) {
                    success.style.display = 'block';
                    setTimeout(() => {
                        success.style.display = 'none';
                    }, 2000);
                }
            }).catch(() => {
                alert('Error al copiar. Cópialo manualmente.');
            });
        }
    </script>
</body>
</html>
